<?php

namespace App\Http\Controllers;

use App\Models\ClientLedgerEntry;
use App\Models\Document;
use App\Models\DocumentItem;
use App\Models\DocumentItemSerial;
use App\Models\Product;
use App\Models\ProductUnit;
use App\Models\Project;
use App\Services\StockService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Barryvdh\DomPDF\Facade\Pdf;

class DocumentController extends Controller
{
    public function __construct(
        protected StockService $stockService
    ) {}

    /**
     * Show the dynamic Alpine.js POS form to create a new Quotation for a Project.
     */
    public function create(Project $project)
    {
        $products = Product::withCount([
            'units as available_count' => fn ($q) => $q->where('status', 'AVAILABLE'),
        ])->orderBy('name')->get();

        return view('documents.create', compact('project', 'products'));
    }

    /**
     * Store a new DRAFT Quotation.
     */
    public function store(Request $request, Project $project)
    {
        $validated = $request->validate([
            'tax_rate'              => 'nullable|numeric|min:0|max:100',
            'terms'                 => 'nullable|string',
            'items'                 => 'required|array|min:1',
            'items.*.product_id'    => 'required|exists:products,id',
            'items.*.quantity'      => 'required|integer|min:1',
            'items.*.unit_price'    => 'required|numeric|min:0',
            'items.*.discount'      => 'nullable|numeric|min:0',
        ]);

        $document = DB::transaction(function () use ($validated, $project) {
            $subtotal = 0;
            $discountTotal = 0;

            foreach ($validated['items'] as $row) {
                $subtotal += $row['quantity'] * $row['unit_price'];
                $discountTotal += (float) ($row['discount'] ?? 0);
            }

            $taxRate = (float) ($validated['tax_rate'] ?? 0);
            $taxable = max(0, $subtotal - $discountTotal);
            $taxTotal = round($taxable * ($taxRate / 100), 2);
            $grandTotal = round($taxable + $taxTotal, 2);

            $nextSeq = Document::where('type', 'QUOTATION')->count() + 1;
            $docNumber = 'QT-2026-' . str_pad((string) $nextSeq, 3, '0', STR_PAD_LEFT);

            $doc = Document::create([
                'project_id'     => $project->id,
                'type'           => 'QUOTATION',
                'doc_number'     => $docNumber,
                'version'        => 1,
                'is_latest'      => true,
                'status'         => 'DRAFT',
                'subtotal'       => $subtotal,
                'discount_total' => $discountTotal,
                'tax_rate'       => $taxRate,
                'tax_total'      => $taxTotal,
                'grand_total'    => $grandTotal,
                'terms'          => $validated['terms'] ?? null,
                'created_by'     => Auth::id(),
            ]);

            foreach ($validated['items'] as $row) {
                $product = Product::findOrFail($row['product_id']);
                $discount = (float) ($row['discount'] ?? 0);
                $lineTotal = ($row['quantity'] * $row['unit_price']) - $discount;

                DocumentItem::create([
                    'document_id'        => $doc->id,
                    'product_id'         => $product->id,
                    'quantity'           => $row['quantity'],
                    'unit_price'         => $row['unit_price'],
                    'unit_cost_snapshot' => $product->current_wac,
                    'discount'           => $discount,
                    'line_total'         => max(0, $lineTotal),
                ]);
            }

            return $doc;
        });

        return redirect()->route('documents.show', $document)
            ->with('success', "Quotation {$document->doc_number} (v1) created.");
    }

    /**
     * Show a single Document (Quotation, Challan, or Bill) with stage actions.
     */
    public function show(Document $document)
    {
        $document->load([
            'project.client',
            'creator',
            'parent',
            'items.product',
            'items.serials.unit',
        ]);

        return view('documents.show', compact('document'));
    }

    /**
     * FR-03: Create a new version (v1 -> v2) of a Quotation without deleting the old one.
     */
    public function createRevision(Document $document)
    {
        if ($document->type !== 'QUOTATION') {
            return back()->withErrors(['error' => 'Only Quotations can be versioned.']);
        }

        $newDoc = DB::transaction(function () use ($document) {
            $document->update(['is_latest' => false]);

            $clone = $document->replicate();
            $clone->version = $document->version + 1;
            $clone->parent_document_id = $document->id;
            $clone->is_latest = true;
            $clone->status = 'DRAFT';
            $clone->created_by = Auth::id();
            $clone->save();

            foreach ($document->items as $item) {
                $itemClone = $item->replicate();
                $itemClone->document_id = $clone->id;
                $itemClone->save();
            }

            return $clone;
        });

        return redirect()->route('documents.show', $newDoc)
            ->with('success', "Created revision {$newDoc->doc_number} (v{$newDoc->version}). Previous version preserved.");
    }

    /**
     * FR-06: Approve a Quotation and SOFT_RESERVE available serial units.
     */
    public function approveQuotation(Document $document)
    {
        if ($document->type !== 'QUOTATION' || $document->status !== 'DRAFT') {
            return back()->withErrors(['error' => 'Only DRAFT Quotations can be approved.']);
        }

        DB::transaction(function () use ($document) {
            foreach ($document->items as $item) {
                $availableUnitIds = ProductUnit::where('product_id', $item->product_id)
                    ->where('status', 'AVAILABLE')
                    ->limit($item->quantity)
                    ->pluck('id')
                    ->toArray();

                if (count($availableUnitIds) < $item->quantity) {
                    throw new \RuntimeException(
                        "Insufficient AVAILABLE stock for {$item->product->name}. Needed {$item->quantity}, found " . count($availableUnitIds) . '.'
                    );
                }

                $this->stockService->softReserve(
                    $item->product_id,
                    $document->project_id,
                    $availableUnitIds,
                    "Soft-reserved for {$document->doc_number} v{$document->version}"
                );

                foreach ($availableUnitIds as $unitId) {
                    DocumentItemSerial::create([
                        'document_item_id' => $item->id,
                        'product_unit_id'  => $unitId,
                    ]);
                }
            }

            $document->update(['status' => 'APPROVED']);
        });

        return back()->with('success', 'Quotation approved and serial units SOFT_RESERVED.');
    }

    /**
     * FR-02 & FR-06: Convert an Approved Quotation to a Delivery Challan (DISPATCHED).
     */
    public function createChallan(Document $document)
    {
        if ($document->type !== 'QUOTATION' || $document->status !== 'APPROVED') {
            return back()->withErrors(['error' => 'Approve the Quotation first before issuing a Challan.']);
        }

        $challan = DB::transaction(function () use ($document) {
            $nextSeq = Document::where('type', 'CHALLAN')->count() + 1;
            $docNumber = 'CH-2026-' . str_pad((string) $nextSeq, 3, '0', STR_PAD_LEFT);

            $challan = Document::create([
                'project_id'         => $document->project_id,
                'type'               => 'CHALLAN',
                'doc_number'         => $docNumber,
                'version'            => 1,
                'parent_document_id' => $document->id,
                'is_latest'          => true,
                'status'             => 'FINALIZED',
                'subtotal'           => $document->subtotal,
                'discount_total'     => $document->discount_total,
                'tax_rate'           => $document->tax_rate,
                'tax_total'          => $document->tax_total,
                'grand_total'        => $document->grand_total,
                'terms'              => $document->terms,
                'created_by'         => Auth::id(),
            ]);

            foreach ($document->items()->with('serials')->get() as $item) {
                $newItem = DocumentItem::create([
                    'document_id'        => $challan->id,
                    'product_id'         => $item->product_id,
                    'quantity'           => $item->quantity,
                    'unit_price'         => $item->unit_price,
                    'unit_cost_snapshot' => $item->unit_cost_snapshot,
                    'discount'           => $item->discount,
                    'line_total'         => $item->line_total,
                ]);

                $unitIds = $item->serials->pluck('product_unit_id')->toArray();

                $this->stockService->dispatch(
                    $item->product_id,
                    $document->project_id,
                    $unitIds,
                    "Dispatched on Challan {$docNumber}"
                );

                foreach ($unitIds as $unitId) {
                    DocumentItemSerial::create([
                        'document_item_id' => $newItem->id,
                        'product_unit_id'  => $unitId,
                    ]);
                }
            }

            return $challan;
        });

        return redirect()->route('documents.show', $challan)
            ->with('success', "Delivery Challan {$challan->doc_number} issued. Units marked DISPATCHED.");
    }

    /**
     * FR-02 & FR-06: Convert a Challan to a Final Bill/Invoice (SOLD + Client Ledger).
     */
    public function createBill(Document $document)
    {
        if ($document->type !== 'CHALLAN' || $document->status !== 'FINALIZED') {
            return back()->withErrors(['error' => 'Only a finalized Challan can be billed.']);
        }

        $bill = DB::transaction(function () use ($document) {
            $nextSeq = Document::where('type', 'BILL')->count() + 1;
            $docNumber = 'INV-2026-' . str_pad((string) $nextSeq, 3, '0', STR_PAD_LEFT);

            $bill = Document::create([
                'project_id'         => $document->project_id,
                'type'               => 'BILL',
                'doc_number'         => $docNumber,
                'version'            => 1,
                'parent_document_id' => $document->id,
                'is_latest'          => true,
                'status'             => 'FINALIZED',
                'subtotal'           => $document->subtotal,
                'discount_total'     => $document->discount_total,
                'tax_rate'           => $document->tax_rate,
                'tax_total'          => $document->tax_total,
                'grand_total'        => $document->grand_total,
                'terms'              => $document->terms,
                'created_by'         => Auth::id(),
            ]);

            $warrantyExpiry = now()->addYear()->toDateString();

            foreach ($document->items()->with('serials')->get() as $item) {
                $newItem = DocumentItem::create([
                    'document_id'        => $bill->id,
                    'product_id'         => $item->product_id,
                    'quantity'           => $item->quantity,
                    'unit_price'         => $item->unit_price,
                    'unit_cost_snapshot' => $item->unit_cost_snapshot,
                    'discount'           => $item->discount,
                    'line_total'         => $item->line_total,
                ]);

                $unitIds = $item->serials->pluck('product_unit_id')->toArray();

                $this->stockService->markSold(
                    $item->product_id,
                    $document->project_id,
                    $unitIds,
                    $warrantyExpiry,
                    "Finalized Bill {$docNumber}"
                );

                foreach ($unitIds as $unitId) {
                    DocumentItemSerial::create([
                        'document_item_id' => $newItem->id,
                        'product_unit_id'  => $unitId,
                    ]);
                }
            }

            // Record Client Ledger entry (FR-14 foundation)
            $client = $document->project->client;
            ClientLedgerEntry::create([
                'client_id'    => $client->id,
                'project_id'   => $document->project_id,
                'type'         => 'BILL',
                'amount'       => $bill->grand_total,
                'reference_no' => $docNumber,
                'note'         => "Final Bill generated for {$document->project->code}",
                'created_by'   => Auth::id(),
            ]);

            $client->increment('current_balance', $bill->grand_total);

            return $bill;
        });

        return redirect()->route('documents.show', $bill)
            ->with('success', "Final Bill {$bill->doc_number} issued. Units marked SOLD (1-yr warranty) and Client Ledger updated.");
    }

    /**
     * FR-09: Cancel a document and immutably reverse all linked serial units.
     */
    public function cancel(Document $document)
    {
        if ($document->status === 'CANCELLED') {
            return back()->withErrors(['error' => 'Document is already cancelled.']);
        }

        DB::transaction(function () use ($document) {
            foreach ($document->items()->with('serials')->get() as $item) {
                foreach ($item->serials as $serial) {
                    $this->stockService->reverseUnit(
                        $serial->product_unit_id,
                        "Cancelled {$document->type} {$document->doc_number}"
                    );
                }
            }

            $document->update(['status' => 'CANCELLED']);
        });

        return back()->with('success', "{$document->doc_number} cancelled and all linked serial units reversed to AVAILABLE.");
    }




    /**
     * FR-04: Export a print-ready PDF with embedded Serial Manifest.
     */
    public function exportPdf(Document $document)
    {
        $document->load([
            'project.client',
            'creator',
            'items.product',
            'items.serials.unit',
        ]);

        $pdf = Pdf::loadView('documents.pdf', compact('document'))
            ->setPaper('a4', 'portrait');

        $filename = "{$document->doc_number}-v{$document->version}.pdf";

        return $pdf->stream($filename);
    }
}