<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <div>
                <h2 class="font-semibold text-xl text-gray-800 leading-tight">{{ $client->name }}</h2>
                <p class="text-sm text-gray-500">
                    {{ $client->organization ?? 'Client Account' }} •
                    @if($client->current_balance > 0)
                        Receivable: <strong class="text-red-600">৳{{ number_format($client->current_balance, 2) }}</strong>
                    @elseif($client->current_balance < 0)
                        Advance / Credit: <strong class="text-green-600">৳{{ number_format(abs($client->current_balance), 2) }}</strong>
                        <span class="text-xs text-gray-400">(Receivable: ৳0.00)</span>
                    @else
                        <strong class="text-gray-700">Settled (৳0.00)</strong>
                    @endif
                </p>
            </div>
            <a href="{{ route('projects.create', ['client_id' => $client->id]) }}"
               class="px-4 py-2 bg-indigo-600 text-white text-sm font-medium rounded-md hover:bg-indigo-700">
                + New Tender Project
            </a>
        </div>
    </x-slot>

    <div class="py-8 max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
        @if(session('success'))
            <div class="p-4 bg-green-50 text-green-800 rounded-md text-sm">{{ session('success') }}</div>
        @endif

        @php
            $totalBilled = $client->ledgerEntries->where('amount', '>', 0)->sum('amount');
            $totalPaid   = abs($client->ledgerEntries->where('amount', '<', 0)->sum('amount'));
        @endphp
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <div class="bg-white p-4 shadow-sm rounded-lg">
                <p class="text-xs uppercase text-gray-500">Total Billed</p>
                <p class="text-xl font-bold text-gray-900">৳{{ number_format($totalBilled, 2) }}</p>
            </div>
            <div class="bg-white p-4 shadow-sm rounded-lg">
                <p class="text-xs uppercase text-gray-500">Total Received</p>
                <p class="text-xl font-bold text-green-600">৳{{ number_format($totalPaid, 2) }}</p>
            </div>
            <div class="bg-white p-4 shadow-sm rounded-lg">
                <p class="text-xs uppercase text-gray-500">{{ $client->current_balance >= 0 ? 'Receivable Balance' : 'Credit / Overpaid' }}</p>
                <p class="text-xl font-bold {{ $client->current_balance > 0 ? 'text-red-600' : 'text-green-600' }}">
                    ৳{{ number_format(abs($client->current_balance), 2) }}
                </p>
            </div>
        </div>

        <div class="bg-white p-6 shadow-sm rounded-lg">
            <h3 class="text-md font-semibold text-gray-800 mb-4">Tender Projects ({{ $client->projects->count() }})</h3>
            <div class="divide-y divide-gray-200 text-sm">
                @forelse($client->projects as $project)
                    <div class="py-3 flex justify-between items-center">
                        <div>
                            <span class="font-mono text-xs font-semibold text-indigo-600">{{ $project->code }}</span>
                            <p class="font-medium text-gray-900">{{ $project->title }}</p>
                        </div>
                        <div class="flex items-center gap-4">
                            <span class="px-2 py-0.5 text-xs font-semibold rounded-full bg-gray-100 text-gray-700">{{ $project->status }}</span>
                            <a href="{{ route('projects.show', $project) }}" class="text-indigo-600 hover:underline font-medium">Open Hub</a>
                        </div>
                    </div>
                @empty
                    <p class="text-gray-500 py-4">No projects for this client yet.</p>
                @endforelse
            </div>
        </div>

        {{-- Receive Client Payment --}}
        <div class="bg-white p-6 shadow-sm rounded-lg">
            <h3 class="text-md font-semibold text-gray-800 mb-3">Record Payment Received</h3>
            <form action="{{ route('clients.payments.store', $client) }}" method="POST" class="grid grid-cols-1 md:grid-cols-5 gap-3 items-end">
                @csrf
                <div>
                    <label class="block text-xs font-medium text-gray-600">Amount (৳)</label>
                    <input type="number" step="0.01" min="0.01" name="amount" required
                           class="mt-1 block w-full rounded-md border-gray-300 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-medium text-gray-600">Project (Optional)</label>
                    <select name="project_id" class="mt-1 block w-full rounded-md border-gray-300 text-sm">
                        <option value="">-- General --</option>
                        @foreach($client->projects as $project)
                            <option value="{{ $project->id }}">{{ $project->code }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-medium text-gray-600">Reference / Receipt No.</label>
                    <input type="text" name="reference_no" placeholder="e.g. REC-1024"
                           class="mt-1 block w-full rounded-md border-gray-300 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-medium text-gray-600">Note</label>
                    <input type="text" name="note" placeholder="Cheque / Bank deposit"
                           class="mt-1 block w-full rounded-md border-gray-300 text-sm">
                </div>
                <button type="submit" class="px-4 py-2 bg-green-600 text-white text-sm font-medium rounded-md hover:bg-green-700">
                    Record Payment
                </button>
            </form>
        </div>

        {{-- Immutable Client Ledger --}}
        <div class="bg-white shadow-sm rounded-lg overflow-hidden">
            <div class="px-6 py-4 border-b border-gray-100">
                <h3 class="text-md font-semibold text-gray-800">Client Ledger History</h3>
            </div>
            <table class="min-w-full divide-y divide-gray-200 text-sm">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs uppercase text-gray-500">Date</th>
                        <th class="px-6 py-3 text-left text-xs uppercase text-gray-500">Type</th>
                        <th class="px-6 py-3 text-left text-xs uppercase text-gray-500">Project</th>
                        <th class="px-6 py-3 text-left text-xs uppercase text-gray-500">Reference</th>
                        <th class="px-6 py-3 text-left text-xs uppercase text-gray-500">Note</th>
                        <th class="px-6 py-3 text-right text-xs uppercase text-gray-500">Amount</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @forelse($client->ledgerEntries as $entry)
                        <tr>
                            <td class="px-6 py-3 text-gray-500">{{ $entry->created_at?->format('Y-m-d H:i') }}</td>
                            <td class="px-6 py-3">
                                <span class="px-2 py-0.5 text-xs font-semibold rounded {{ $entry->type === 'PAYMENT' ? 'bg-green-100 text-green-700' : 'bg-indigo-100 text-indigo-700' }}">
                                    {{ $entry->type }}
                                </span>
                            </td>
                            <td class="px-6 py-3 font-mono text-xs text-gray-600">{{ $entry->project->code ?? '—' }}</td>
                            <td class="px-6 py-3 font-mono text-gray-700">{{ $entry->reference_no }}</td>
                            <td class="px-6 py-3 text-gray-600">{{ $entry->note }}</td>
                            <td class="px-6 py-3 text-right font-semibold {{ $entry->amount < 0 ? 'text-green-600' : 'text-red-600' }}">
                                {{ $entry->amount > 0 ? '+' : '' }}৳{{ number_format($entry->amount, 2) }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-6 text-center text-gray-500">No ledger entries yet.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</x-app-layout>