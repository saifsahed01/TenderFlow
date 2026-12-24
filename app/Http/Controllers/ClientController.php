<?php

namespace App\Http\Controllers;

use App\Models\Client;
use Illuminate\Http\Request;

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
        $client->load(['projects' => fn ($q) => $q->withCount('documents')->latest()]);
        return view('clients.show', compact('client'));
    }
}