<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <div>
                <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                    {{ $product->name }} <span class="text-sm font-mono text-gray-500">({{ $product->sku }})</span>
                </h2>
                <p class="text-sm text-gray-500 mt-0.5">
                    Available: <strong>{{ $availableCount }}</strong> |
                    Current WAC: <strong>৳{{ number_format($product->current_wac, 2) }}</strong>
                    @if($isLowStock)
                        <span class="ml-2 px-2 py-0.5 text-xs font-semibold rounded-full bg-red-100 text-red-700">LOW STOCK</span>
                    @endif
                </p>
            </div>
            <a href="{{ route('products.index') }}" class="text-sm text-indigo-600 hover:underline">← Back to Inventory</a>
        </div>
    </x-slot>

    <div class="py-8 max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
        @if(session('success'))
            <div class="p-4 bg-green-50 text-green-800 rounded-md text-sm">{{ session('success') }}</div>
        @endif

        @if($errors->any())
            <div class="p-4 bg-red-50 text-red-800 rounded-md text-sm">
                @foreach($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        @endif

        {{-- Register New Serial Batch --}}
        <div class="bg-white p-6 shadow-sm rounded-lg">
            <h3 class="text-md font-semibold text-gray-800 mb-3">Register Serial Units (Stock In)</h3>
            <form action="{{ route('products.serials.store', $product) }}" method="POST" class="space-y-4">
                @csrf
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <div class="md:col-span-2">
                        <label class="block text-sm font-medium text-gray-700">Serial Numbers (one per line or comma-separated)</label>
                        <textarea name="serial_numbers" rows="3" required
                                  class="mt-1 block w-full rounded-md border-gray-300 shadow-sm font-mono text-sm"
                                  placeholder="SN-2026-001&#10;SN-2026-002&#10;SN-2026-003"></textarea>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Unit Landed Cost (৳)</label>
                        <input type="number" step="0.01" name="unit_landed_cost" required
                               class="mt-1 block w-full rounded-md border-gray-300 shadow-sm" placeholder="e.g. 25000.00">
                        <button type="submit" class="mt-4 w-full px-4 py-2 bg-indigo-600 text-white text-sm font-medium rounded-md hover:bg-indigo-700">
                            Add Serials & Update WAC
                        </button>
                    </div>
                </div>
            </form>
        </div>

        {{-- Serial Units Table --}}
        <div class="bg-white shadow-sm rounded-lg overflow-hidden">
            <table class="min-w-full divide-y divide-gray-200 text-sm">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left font-medium text-gray-500 uppercase">Serial Number</th>
                        <th class="px-6 py-3 text-left font-medium text-gray-500 uppercase">Status</th>
                        <th class="px-6 py-3 text-right font-medium text-gray-500 uppercase">Landed Cost</th>
                        <th class="px-6 py-3 text-left font-medium text-gray-500 uppercase">Warranty Expiry</th>
                        <th class="px-6 py-3 text-right font-medium text-gray-500 uppercase">Action</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @forelse($units as $unit)
                        <tr>
                            <td class="px-6 py-4 font-mono font-medium text-gray-900">{{ $unit->serial_number }}</td>
                            <td class="px-6 py-4">
                                <span class="px-2 py-0.5 text-xs font-semibold rounded-full
                                    {{ $unit->status === 'AVAILABLE' ? 'bg-green-100 text-green-700' : '' }}
                                    {{ $unit->status === 'SOFT_RESERVED' ? 'bg-amber-100 text-amber-700' : '' }}
                                    {{ $unit->status === 'DISPATCHED' ? 'bg-blue-100 text-blue-700' : '' }}
                                    {{ $unit->status === 'SOLD' ? 'bg-gray-200 text-gray-700' : '' }}
                                    {{ $unit->status === 'DEFECTIVE' ? 'bg-red-100 text-red-700' : '' }}">
                                    {{ $unit->status }}
                                </span>
                            </td>
                            <td class="px-6 py-4 text-right">৳{{ number_format($unit->unit_landed_cost, 2) }}</td>
                            <td class="px-6 py-4 text-gray-600">{{ $unit->warranty_expiry_date?->format('Y-m-d') ?? '—' }}</td>
                            <td class="px-6 py-4 text-right">
                                @if($unit->status !== 'DEFECTIVE')
                                    <form action="{{ route('units.defective', $unit) }}" method="POST" class="inline-flex gap-2">
                                        @csrf
                                        <input type="text" name="reason" required placeholder="Damage reason..."
                                               class="text-xs rounded-md border-gray-300 px-2 py-1 w-36">
                                        <button type="submit" class="px-2.5 py-1 bg-red-600 text-white text-xs rounded-md hover:bg-red-700">
                                            Mark Defective
                                        </button>
                                    </form>
                                @else
                                    <span class="text-xs text-gray-400">Isolated</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-6 py-8 text-center text-gray-500">No serial units registered yet.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</x-app-layout>