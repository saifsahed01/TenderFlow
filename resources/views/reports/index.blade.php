<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row justify-between sm:items-center gap-3">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Financial & Profitability Report</h2>
            <form method="GET" action="{{ route('reports.index') }}" class="flex flex-wrap items-center gap-2">
                <input type="date" name="from" value="{{ $from }}" class="rounded-md border-gray-300 text-xs">
                <span class="text-xs text-gray-400">to</span>
                <input type="date" name="to" value="{{ $to }}" class="rounded-md border-gray-300 text-xs">
                <button type="submit" class="px-3 py-1.5 bg-indigo-600 text-white text-xs font-medium rounded-md hover:bg-indigo-700">
                    Apply
                </button>
                @if($from || $to)
                    <a href="{{ route('reports.index') }}" class="px-3 py-1.5 bg-gray-200 text-gray-700 text-xs font-medium rounded-md hover:bg-gray-300">
                        Reset
                    </a>
                @endif
            </form>
        </div>
    </x-slot>

    <div class="py-8 max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
        {{-- Revenue vs Cost Summary --}}
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
            <div class="bg-white p-5 shadow-sm rounded-lg">
                <p class="text-xs uppercase text-gray-500">Total Billed (Revenue)</p>
                <p class="mt-1 text-2xl font-bold text-gray-900">৳{{ number_format($totalBilled, 2) }}</p>
                <p class="mt-1 text-xs text-green-600">Collected: ৳{{ number_format($totalCollected, 2) }}</p>
            </div>

            <div class="bg-white p-5 shadow-sm rounded-lg">
                <p class="text-xs uppercase text-gray-500">Total Procured (Cost)</p>
                <p class="mt-1 text-2xl font-bold text-gray-900">৳{{ number_format($totalPurchased, 2) }}</p>
                <p class="mt-1 text-xs text-red-600">Paid Out: ৳{{ number_format($totalPaidOut, 2) }}</p>
            </div>

            <div class="bg-white p-5 shadow-sm rounded-lg border-l-4 {{ $grossMargin >= 0 ? 'border-green-500' : 'border-red-500' }}">
                <p class="text-xs uppercase text-gray-500">Gross Margin (Billed - Cost)</p>
                <p class="mt-1 text-2xl font-bold {{ $grossMargin >= 0 ? 'text-green-700' : 'text-red-600' }}">
                    {{ $grossMargin < 0 ? '-' : '' }}৳{{ number_format(abs($grossMargin), 2) }}
                </p>
                <p class="mt-1 text-xs text-gray-500">Accrual basis</p>
            </div>

            <div class="bg-white p-5 shadow-sm rounded-lg border-l-4 {{ $netCashFlow >= 0 ? 'border-indigo-500' : 'border-amber-500' }}">
                <p class="text-xs uppercase text-gray-500">Net Cash Flow</p>
                <p class="mt-1 text-2xl font-bold {{ $netCashFlow >= 0 ? 'text-indigo-700' : 'text-amber-600' }}">
                    {{ $netCashFlow < 0 ? '-' : '' }}৳{{ number_format(abs($netCashFlow), 2) }}
                </p>
                <p class="mt-1 text-xs text-gray-500">Collected - Paid out</p>
            </div>
        </div>

        {{-- Current Position --}}
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <div class="bg-white p-5 shadow-sm rounded-lg">
                <p class="text-xs uppercase text-gray-500">Inventory Valuation (Landed Cost)</p>
                <p class="mt-1 text-xl font-bold text-gray-900">৳{{ number_format($inventoryValuation, 2) }}</p>
            </div>
            <div class="bg-white p-5 shadow-sm rounded-lg">
                <p class="text-xs uppercase text-gray-500">Outstanding Receivables</p>
                <p class="mt-1 text-xl font-bold text-green-600">৳{{ number_format($totalReceivables, 2) }}</p>
            </div>
            <div class="bg-white p-5 shadow-sm rounded-lg">
                <p class="text-xs uppercase text-gray-500">Outstanding Payables</p>
                <p class="mt-1 text-xl font-bold text-red-600">৳{{ number_format($totalPayables, 2) }}</p>
            </div>
        </div>

        {{-- Recent Procurements Table --}}
        <div class="bg-white shadow-sm rounded-lg overflow-hidden">
            <div class="px-6 py-4 border-b border-gray-100">
                <h3 class="text-md font-semibold text-gray-800">Procurement Spend Breakdown</h3>
            </div>
            <table class="min-w-full divide-y divide-gray-200 text-sm">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs uppercase text-gray-500">Ref No.</th>
                        <th class="px-6 py-3 text-left text-xs uppercase text-gray-500">Vendor</th>
                        <th class="px-6 py-3 text-right text-xs uppercase text-gray-500">Subtotal</th>
                        <th class="px-6 py-3 text-right text-xs uppercase text-gray-500">Extra Landed</th>
                        <th class="px-6 py-3 text-right text-xs uppercase text-gray-500">Grand Total</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @forelse($recentProcurements as $proc)
                        @php $extra = $proc->shipping_cost + $proc->customs_cost + $proc->other_cost; @endphp
                        <tr>
                            <td class="px-6 py-3 font-mono text-indigo-600">{{ $proc->reference_no }}</td>
                            <td class="px-6 py-3 text-gray-800">{{ $proc->vendor->name ?? '—' }}</td>
                            <td class="px-6 py-3 text-right text-gray-600">৳{{ number_format($proc->subtotal, 2) }}</td>
                            <td class="px-6 py-3 text-right text-amber-600">৳{{ number_format($extra, 2) }}</td>
                            <td class="px-6 py-3 text-right font-semibold text-gray-900">৳{{ number_format($proc->grand_total, 2) }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-6 py-6 text-center text-gray-500">No procurements in this range.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</x-app-layout>