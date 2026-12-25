<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                TenderFlow Executive Dashboard
            </h2>
            <div class="flex gap-2">
                <a href="{{ route('procurements.create') }}"
                   class="px-3 py-1.5 bg-indigo-600 text-white text-xs font-medium rounded-md hover:bg-indigo-700">
                    + New Procurement
                </a>
                <a href="{{ route('projects.create') }}"
                   class="px-3 py-1.5 bg-gray-800 text-white text-xs font-medium rounded-md hover:bg-gray-900">
                    + New Project
                </a>
            </div>
        </div>
    </x-slot>

    <div class="py-8 max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
        {{-- Top KPI Cards --}}
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
            <div class="bg-white p-5 shadow-sm rounded-lg border-l-4 border-indigo-500">
                <p class="text-xs font-medium uppercase text-gray-500">Inventory Valuation</p>
                <p class="mt-1 text-2xl font-bold text-gray-900">৳{{ number_format($stockValuation, 2) }}</p>
                <p class="mt-1 text-xs text-gray-500">{{ $availableUnitsCount }} serialized units available</p>
            </div>

            <div class="bg-white p-5 shadow-sm rounded-lg border-l-4 border-green-500">
                <p class="text-xs font-medium uppercase text-gray-500">Client Receivables</p>
                <p class="mt-1 text-2xl font-bold text-green-700">৳{{ number_format($totalReceivables, 2) }}</p>
                <p class="mt-1 text-xs text-gray-500">Outstanding due from clients</p>
            </div>

            <div class="bg-white p-5 shadow-sm rounded-lg border-l-4 border-red-500">
                <p class="text-xs font-medium uppercase text-gray-500">Vendor Payables</p>
                <p class="mt-1 text-2xl font-bold text-red-600">৳{{ number_format($totalPayables, 2) }}</p>
                <p class="mt-1 text-xs text-gray-500">Outstanding owed to vendors</p>
            </div>

            <div class="bg-white p-5 shadow-sm rounded-lg border-l-4 border-amber-500">
                <p class="text-xs font-medium uppercase text-gray-500">Active Tender Projects</p>
                <p class="mt-1 text-2xl font-bold text-gray-900">{{ $activeProjectsCount }}</p>
                <p class="mt-1 text-xs text-gray-500">Currently in progress</p>
            </div>
        </div>

        {{-- Charts Row --}}
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            {{-- Inventory Status Doughnut --}}
            <div class="bg-white p-6 rounded-lg shadow-sm">
                <h3 class="text-sm font-semibold text-gray-800 mb-4">Inventory Unit Status</h3>
                <div class="relative h-64 flex items-center justify-center">
                    <canvas id="inventoryPieChart"></canvas>
                </div>
            </div>

            {{-- Project Status Pie --}}
            <div class="bg-white p-6 rounded-lg shadow-sm">
                <h3 class="text-sm font-semibold text-gray-800 mb-4">Projects by Status</h3>
                <div class="relative h-64 flex items-center justify-center">
                    <canvas id="projectPieChart"></canvas>
                </div>
            </div>

            {{-- Monthly Revenue vs Procurement Bar --}}
            <div class="bg-white p-6 rounded-lg shadow-sm">
                <h3 class="text-sm font-semibold text-gray-800 mb-4">Revenue vs. Procurement (6 Mo)</h3>
                <div class="relative h-64">
                    <canvas id="cashflowBarChart"></canvas>
                </div>
            </div>
        </div>

        <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
        <script>
            document.addEventListener('DOMContentLoaded', () => {
                // 1. Inventory Status Doughnut Chart
                const unitData = @json($unitStatusCounts);
                const unitLabels = Object.keys(unitData);
                const unitValues = Object.values(unitData);

                if (unitLabels.length) {
                    new Chart(document.getElementById('inventoryPieChart'), {
                        type: 'doughnut',
                        data: {
                            labels: unitLabels,
                            datasets: [{
                                data: unitValues,
                                backgroundColor: ['#10b981', '#f59e0b', '#3b82f6', '#6366f1', '#ef4444'],
                                borderWidth: 1,
                            }]
                        },
                        options: {
                            responsive: true,
                            maintainAspectRatio: false,
                            plugins: { legend: { position: 'bottom' } }
                        }
                    });
                }

                // 2. Project Status Pie Chart
                const projectData = @json($projectStatusCounts);
                const projectLabels = Object.keys(projectData);
                const projectValues = Object.values(projectData);

                if (projectLabels.length) {
                    new Chart(document.getElementById('projectPieChart'), {
                        type: 'pie',
                        data: {
                            labels: projectLabels,
                            datasets: [{
                                data: projectValues,
                                backgroundColor: ['#6366f1', '#10b981', '#ef4444', '#f59e0b', '#64748b'],
                                borderWidth: 1,
                            }]
                        },
                        options: {
                            responsive: true,
                            maintainAspectRatio: false,
                            plugins: { legend: { position: 'bottom' } }
                        }
                    });
                }

                // 3. Monthly Revenue vs Procurement Bar Chart
                new Chart(document.getElementById('cashflowBarChart'), {
                    type: 'bar',
                    data: {
                        labels: @json($monthlyLabels),
                        datasets: [
                            {
                                label: 'Billed (৳)',
                                data: @json($monthlyRevenue),
                                backgroundColor: 'rgba(79, 70, 229, 0.85)',
                            },
                            {
                                label: 'Procured (৳)',
                                data: @json($monthlySpend),
                                backgroundColor: 'rgba(239, 68, 68, 0.75)',
                            }
                        ]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        scales: { y: { beginAtZero: true } },
                        plugins: { legend: { position: 'bottom' } }
                    }
                });
            });
        </script>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            {{-- Low Stock Alerts --}}
            <div class="bg-white shadow-sm rounded-lg overflow-hidden">
                <div class="px-6 py-4 border-b border-gray-100 flex justify-between items-center">
                    <h3 class="text-md font-semibold text-gray-800">Low-Stock Alerts (≤ 5 units)</h3>
                    <span class="px-2 py-0.5 text-xs font-semibold rounded-full bg-red-100 text-red-700">
                        {{ $lowStockProducts->count() }}
                    </span>
                </div>
                <div class="divide-y divide-gray-200 text-sm">
                    @forelse($lowStockProducts as $product)
                        <div class="px-6 py-3 flex justify-between items-center">
                            <div>
                                <p class="font-medium text-gray-900">{{ $product->name }}</p>
                                <p class="text-xs text-gray-500 font-mono">WAC: ৳{{ number_format($product->current_wac, 2) }}</p>
                            </div>
                            <span class="px-2 py-0.5 text-xs font-semibold rounded {{ $product->available_count == 0 ? 'bg-red-100 text-red-700' : 'bg-amber-100 text-amber-700' }}">
                                {{ $product->available_count }} left
                            </span>
                        </div>
                    @empty
                        <p class="px-6 py-6 text-center text-gray-500">All products are well stocked.</p>
                    @endforelse
                </div>
            </div>

            {{-- Recent Tender Projects --}}
            <div class="bg-white shadow-sm rounded-lg overflow-hidden">
                <div class="px-6 py-4 border-b border-gray-100 flex justify-between items-center">
                    <h3 class="text-md font-semibold text-gray-800">Recent Tender Projects</h3>
                    <a href="{{ route('projects.index') }}" class="text-xs text-indigo-600 hover:underline">View all</a>
                </div>
                <div class="divide-y divide-gray-200 text-sm">
                    @forelse($recentProjects as $project)
                        <div class="px-6 py-3 flex justify-between items-center">
                            <div>
                                <span class="font-mono text-xs font-semibold text-indigo-600">{{ $project->code }}</span>
                                <p class="font-medium text-gray-900">{{ $project->title }}</p>
                                <p class="text-xs text-gray-500">{{ $project->client->name ?? '—' }}</p>
                            </div>
                            <div class="flex items-center gap-3">
                                <span class="px-2 py-0.5 text-xs font-semibold rounded-full bg-gray-100 text-gray-700">
                                    {{ $project->status }}
                                </span>
                                <a href="{{ route('projects.show', $project) }}" class="text-indigo-600 hover:underline font-medium">Open</a>
                            </div>
                        </div>
                    @empty
                        <p class="px-6 py-6 text-center text-gray-500">No tender projects yet.</p>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</x-app-layout>