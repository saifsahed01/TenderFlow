<?php

namespace App\Http\Controllers;

use App\Models\Client;
use Illuminate\Http\Request;
use App\Models\ClientLedgerEntry;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class ClientController extends Controller
{
    public function index()
    {
        $clients = Client::withCount('projects')->latest()->get();
        return view('clients.index', compact('clients'));
    }

    public function create()
    {
        return view('clients.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'            => 'required|string|max:255',
            'organization'    => 'nullable|string|max:255',
            'phone'           => 'nullable|string|max:50',
            'email'           => 'nullable|email|max:255',
            'address'         => 'nullable|string',
            'opening_balance' => 'nullable|numeric',
        ]);

        $opening = (float) ($validated['opening_balance'] ?? 0);

        Client::create([
            'name'            => $validated['name'],
            'organization'    => $validated['organization'] ?? null,
            'phone'           => $validated['phone'] ?? null,
            'email'           => $validated['email'] ?? null,
            'address'         => $validated['address'] ?? null,
            'opening_balance' => $opening,
            'current_balance' => $opening,
        ]);

        return redirect()->route('clients.index')
            ->with('success', 'Client created successfully.');
    }

    public function show(Client $client)
    {
        $client->load([
            'projects'      => fn ($q) => $q->withCount('documents')->latest(),
            'ledgerEntries' => fn ($q) => $q->with('project')->latest('created_at'),
        ]);

        return view('clients.show', compact('client'));
    }

    public function recordPayment(Request $request, Client $client)
    {
        $validated = $request->validate([
            'amount'       => 'required|numeric|min:0.01',
            'project_id'   => 'nullable|exists:projects,id',
            'reference_no' => 'nullable|string|max:100',
            'note'         => 'nullable|string|max:255',
        ]);

        DB::transaction(function () use ($validated, $client) {
            ClientLedgerEntry::create([
                'client_id'    => $client->id,
                'project_id'   => $validated['project_id'] ?? null,
                'type'         => 'PAYMENT',
                'amount'       => -$validated['amount'],
                'reference_no' => $validated['reference_no'] ?? ('CPAY-' . now()->format('YmdHis')),
                'note'         => $validated['note'] ?? 'Client payment received',
                'created_by'   => Auth::id(),
            ]);

            $client->decrement('current_balance', $validated['amount']);
        });

        return back()->with('success', 'Payment of ৳' . number_format($validated['amount'], 2) . ' received and logged to client ledger.');
    }
}