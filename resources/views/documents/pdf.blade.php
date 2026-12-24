<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>{{ $document->doc_number }} v{{ $document->version }}</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 12px; color: #1f2937; margin: 24px; }
        .header { border-bottom: 2px solid #4f46e5; padding-bottom: 12px; margin-bottom: 20px; }
        .header table { width: 100%; border-collapse: collapse; }
        .brand { font-size: 20px; font-weight: bold; color: #4f46e5; }
        .doc-title { font-size: 16px; font-weight: bold; text-align: right; text-transform: uppercase; }
        .muted { color: #6b7280; font-size: 11px; }
        .info-grid { width: 100%; margin-bottom: 20px; border-collapse: collapse; }
        .info-grid td { width: 50%; vertical-align: top; }
        table.items { width: 100%; border-collapse: collapse; margin-top: 10px; }
        table.items th { background: #f3f4f6; text-align: left; padding: 8px; border: 1px solid #d1d5db; font-size: 11px; text-transform: uppercase; }
        table.items td { padding: 8px; border: 1px solid #d1d5db; vertical-align: top; }
        .text-right { text-align: right; }
        .text-center { text-align: center; }
        .serials { margin-top: 4px; font-size: 10px; color: #374151; font-family: monospace; }
        .totals { width: 260px; margin-left: auto; margin-top: 16px; border-collapse: collapse; }
        .totals td { padding: 4px 6px; }
        .grand-total { font-weight: bold; font-size: 14px; border-top: 2px solid #111827; color: #4f46e5; }
        .terms { margin-top: 24px; padding-top: 10px; border-top: 1px solid #e5e7eb; font-size: 11px; color: #4b5563; }
        .signatures { width: 100%; margin-top: 60px; border-collapse: collapse; }
        .signatures td { width: 50%; text-align: center; padding-top: 30px; font-size: 11px; }
        .sig-line { display: inline-block; width: 180px; border-top: 1px solid #374151; padding-top: 4px; }
    </style>
</head>
<body>
    <div class="header">
        <table>
            <tr>
                <td>
                    <div class="brand">TenderFlow ERP</div>
                    <div class="muted">Tender-Based Supply & Inventory Management</div>
                </td>
                <td class="doc-title">
                    {{ $document->type }}<br>
                    <span class="muted">{{ $document->doc_number }} (v{{ $document->version }})</span>
                </td>
            </tr>
        </table>
    </div>

    <table class="info-grid">
        <tr>
            <td>
                <strong>Client:</strong><br>
                {{ $document->project->client->name ?? '—' }}<br>
                @if($document->project->client->organization)
                    {{ $document->project->client->organization }}<br>
                @endif
                @if($document->project->client->address)
                    <span class="muted">{{ $document->project->client->address }}</span><br>
                @endif
                <span class="muted">{{ $document->project->client->phone ?? '' }}</span>
            </td>
            <td class="text-right">
                <strong>Project Code:</strong> {{ $document->project->code }}<br>
                <strong>Project:</strong> {{ $document->project->title }}<br>
                <strong>Date:</strong> {{ $document->created_at->format('Y-m-d') }}<br>
                <strong>Status:</strong> {{ $document->status }}
            </td>
        </tr>
    </table>

    <table class="items">
        <thead>
            <tr>
                <th style="width: 45%;">Item & Serial Manifest</th>
                <th class="text-center" style="width: 10%;">Qty</th>
                <th class="text-right" style="width: 15%;">Unit Price</th>
                <th class="text-right" style="width: 15%;">Discount</th>
                <th class="text-right" style="width: 15%;">Line Total</th>
            </tr>
        </thead>
        <tbody>
            @foreach($document->items as $item)
                <tr>
                    <td>
                        <strong>{{ $item->product->name }}</strong>
                        <span class="muted">({{ $item->product->sku }})</span>
                        @if($item->serials->isNotEmpty())
                            <div class="serials">
                                <strong>S/N:</strong> {{ $item->serials->map(fn($s) => $s->unit->serial_number)->implode(', ') }}
                            </div>
                        @endif
                    </td>
                    <td class="text-center">{{ $item->quantity }}</td>
                    <td class="text-right">BDT {{ number_format($item->unit_price, 2) }}</td>
                    <td class="text-right">BDT {{ number_format($item->discount, 2) }}</td>
                    <td class="text-right">BDT {{ number_format($item->line_total, 2) }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <table class="totals">
        <tr>
            <td>Subtotal</td>
            <td class="text-right">BDT {{ number_format($document->subtotal, 2) }}</td>
        </tr>
        <tr>
            <td>Discount</td>
            <td class="text-right">-BDT {{ number_format($document->discount_total, 2) }}</td>
        </tr>
        <tr>
            <td>Tax ({{ $document->tax_rate }}%)</td>
            <td class="text-right">BDT {{ number_format($document->tax_total, 2) }}</td>
        </tr>
        <tr class="grand-total">
            <td>Grand Total</td>
            <td class="text-right">BDT {{ number_format($document->grand_total, 2) }}</td>
        </tr>
    </table>

    @if($document->terms)
        <div class="terms">
            <strong>Terms & Conditions:</strong><br>
            {{ $document->terms }}
        </div>
    @endif

    <table class="signatures">
        <tr>
            <td><span class="sig-line">Authorized Signature</span></td>
            <td><span class="sig-line">Received By (Client)</span></td>
        </tr>
    </table>
</body>
</html>