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
        {{-- FR-17: Project Profitability Chart --}}
        <div class="bg-white shadow-sm rounded-lg p-6">
            <h3 class="text-md font-semibold text-gray-800 mb-4">Project Profitability (Revenue vs. Cost)</h3>
            <div class="h-72">
                <canvas id="profitabilityChart"></canvas>
            </div>
        </div>

        {{-- FR-18: Product Velocity Reporting --}}
        <div class="bg-white shadow-sm rounded-lg overflow-hidden">
            <div class="px-6 py-4 border-b border-gray-100 flex justify-between items-center">
                <h3 class="text-md font-semibold text-gray-800">Product Velocity (Last {{ $days }} Days)</h3>
                <form method="GET" action="{{ route('reports.index') }}" class="flex items-center gap-2">
                    <input type="hidden" name="from" value="{{ $from }}">
                    <input type="hidden" name="to" value="{{ $to }}">
                    <select name="days" onchange="this.form.submit()" class="rounded-md border-gray-300 text-xs">
                        @foreach([30, 60, 90, 365] as $option)
                            <option value="{{ $option }}" @selected($days === $option)>Last {{ $option }} days</option>
                        @endforeach
                    </select>
                </form>
            </div>
            <table class="min-w-full divide-y divide-gray-200 text-sm">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs uppercase text-gray-500">Product</th>
                        <th class="px-6 py-3 text-right text-xs uppercase text-gray-500">Units Sold</th>
                        <th class="px-6 py-3 text-right text-xs uppercase text-gray-500">Available</th>
                        <th class="px-6 py-3 text-center text-xs uppercase text-gray-500">Classification</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @forelse($productVelocity as $item)
                        <tr>
                            <td class="px-6 py-3 font-medium text-gray-900">
                                {{ $item['name'] }}
                                <span class="block text-xs font-mono text-gray-400">{{ $item['sku'] }}</span>
                            </td>
                            <td class="px-6 py-3 text-right text-gray-700">{{ $item['sold'] }}</td>
                            <td class="px-6 py-3 text-right text-gray-700">{{ $item['available'] }}</td>
                            <td class="px-6 py-3 text-center">
                                <span class="px-2 py-0.5 text-xs font-semibold rounded
                                    {{ $item['category'] === 'Fast-Moving' ? 'bg-green-100 text-green-700' : '' }}
                                    {{ $item['category'] === 'Moderate' ? 'bg-amber-100 text-amber-700' : '' }}
                                    {{ $item['category'] === 'Dead Stock' ? 'bg-gray-100 text-gray-600' : '' }}">
                                    {{ $item['category'] }}
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="px-6 py-6 text-center text-gray-500">No products found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
        <script>
            document.addEventListener('DOMContentLoaded', () => {
                const projects = @json($projectProfitability);
                const ctx = document.getElementById('profitabilityChart');
                if (!ctx || !projects.length) return;

                new Chart(ctx, {
                    type: 'bar',
                    data: {
                        labels: projects.map(p => p.code),
                        datasets: [
                            {
                                label: 'Revenue (৳)',
                                data: projects.map(p => p.revenue),
                                backgroundColor: 'rgba(79, 70, 229, 0.85)',
                            },
                            {
                                label: 'Cost (৳)',
                                data: projects.map(p => p.cost),
                                backgroundColor: 'rgba(239, 68, 68, 0.75)',
                            },
                            {
                                label: 'Gross Profit (৳)',
                                data: projects.map(p => p.profit),
                                backgroundColor: 'rgba(16, 185, 129, 0.85)',
                            }
                        ]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        scales: { y: { beginAtZero: true } }
                    }
                });
            });
        </script>
    </div>
</x-app-layout>