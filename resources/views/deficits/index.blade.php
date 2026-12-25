<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Stock Deficit & Buying List</h2>
            <a href="{{ route('procurements.create') }}"
               class="px-4 py-2 bg-indigo-600 text-white text-xs font-medium rounded-md hover:bg-indigo-700">
                + Create Procurement
            </a>
        </div>
    </x-slot>

    <div class="py-8 max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-4">
        <div class="bg-white shadow-sm rounded-lg overflow-hidden">
            <table class="min-w-full divide-y divide-gray-200 text-sm">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs uppercase text-gray-500">Product</th>
                        <th class="px-6 py-3 text-right text-xs uppercase text-gray-500">Required (Quotes)</th>
                        <th class="px-6 py-3 text-right text-xs uppercase text-gray-500">Available</th>
                        <th class="px-6 py-3 text-right text-xs uppercase text-gray-500">Deficit / Shortage</th>
                        <th class="px-6 py-3 text-center text-xs uppercase text-gray-500">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @forelse($deficits as $row)
                        <tr>
                            <td class="px-6 py-3 font-medium text-gray-900">
                                {{ $row['product']->name }}
                                <span class="block text-xs font-mono text-gray-400">{{ $row['product']->sku ?? '—' }}</span>
                            </td>
                            <td class="px-6 py-3 text-right text-gray-700">{{ $row['required'] }}</td>
                            <td class="px-6 py-3 text-right text-gray-700">{{ $row['available'] }}</td>
                            <td class="px-6 py-3 text-right font-bold {{ $row['shortage'] > 0 ? 'text-red-600' : 'text-gray-500' }}">
                                {{ $row['shortage'] > 0 ? $row['shortage'] : '0' }}
                            </td>
                            <td class="px-6 py-3 text-center">
                                @if($row['shortage'] > 0)
                                    <span class="px-2 py-0.5 text-xs font-semibold rounded bg-red-100 text-red-700">SHORTAGE</span>
                                @else
                                    <span class="px-2 py-0.5 text-xs font-semibold rounded bg-amber-100 text-amber-700">LOW STOCK</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-6 py-6 text-center text-gray-500">No shortages or low-stock items detected.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</x-app-layout>