<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <div>
                <h2 class="font-semibold text-xl text-gray-800 leading-tight">{{ $vendor->name }}</h2>
                <p class="text-sm text-gray-500">
                    Payable Balance: <strong class="{{ $vendor->current_balance > 0 ? 'text-red-600' : 'text-green-600' }}">৳{{ number_format($vendor->current_balance, 2) }}</strong>
                </p>
            </div>
            <a href="{{ route('vendors.index') }}" class="text-sm text-indigo-600 hover:underline">← Back to Vendors</a>
        </div>
    </x-slot>

    <div class="py-8 max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
        @if(session('success'))
            <div class="p-4 bg-green-50 text-green-800 rounded-md text-sm">{{ session('success') }}</div>
        @endif

        {{-- Record Vendor Payment --}}
        <div class="bg-white p-6 shadow-sm rounded-lg">
            <h3 class="text-md font-semibold text-gray-800 mb-3">Record Payment to Vendor</h3>
            <form action="{{ route('vendors.payments.store', $vendor) }}" method="POST" class="grid grid-cols-1 md:grid-cols-4 gap-3 items-end">
                @csrf
                <div>
                    <label class="block text-xs font-medium text-gray-600">Amount (৳)</label>
                    <input type="number" step="0.01" min="0.01" name="amount" required
                           class="mt-1 block w-full rounded-md border-gray-300 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-medium text-gray-600">Reference / Check No.</label>
                    <input type="text" name="reference_no" placeholder="e.g. CHQ-4091"
                           class="mt-1 block w-full rounded-md border-gray-300 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-medium text-gray-600">Note</label>
                    <input type="text" name="note" placeholder="Bank transfer"
                           class="mt-1 block w-full rounded-md border-gray-300 text-sm">
                </div>
                <button type="submit" class="px-4 py-2 bg-green-600 text-white text-sm font-medium rounded-md hover:bg-green-700">
                    Record Payment
                </button>
            </form>
        </div>

        {{-- Immutable Vendor Ledger --}}
        <div class="bg-white shadow-sm rounded-lg overflow-hidden">
            <div class="px-6 py-4 border-b border-gray-100">
                <h3 class="text-md font-semibold text-gray-800">Vendor Ledger History</h3>
            </div>
            <table class="min-w-full divide-y divide-gray-200 text-sm">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs uppercase text-gray-500">Date</th>
                        <th class="px-6 py-3 text-left text-xs uppercase text-gray-500">Type</th>
                        <th class="px-6 py-3 text-left text-xs uppercase text-gray-500">Reference</th>
                        <th class="px-6 py-3 text-left text-xs uppercase text-gray-500">Note</th>
                        <th class="px-6 py-3 text-right text-xs uppercase text-gray-500">Amount</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @forelse($vendor->ledgerEntries as $entry)
                        <tr>
                            <td class="px-6 py-3 text-gray-500">{{ $entry->created_at?->format('Y-m-d H:i') }}</td>
                            <td class="px-6 py-3">
                                <span class="px-2 py-0.5 text-xs font-semibold rounded {{ $entry->type === 'PAYMENT' ? 'bg-green-100 text-green-700' : 'bg-amber-100 text-amber-700' }}">
                                    {{ $entry->type }}
                                </span>
                            </td>
                            <td class="px-6 py-3 font-mono text-gray-700">{{ $entry->reference_no }}</td>
                            <td class="px-6 py-3 text-gray-600">{{ $entry->note }}</td>
                            <td class="px-6 py-3 text-right font-semibold {{ $entry->amount < 0 ? 'text-green-600' : 'text-red-600' }}">
                                {{ $entry->amount > 0 ? '+' : '' }}৳{{ number_format($entry->amount, 2) }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-6 py-6 text-center text-gray-500">No ledger entries yet.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</x-app-layout>