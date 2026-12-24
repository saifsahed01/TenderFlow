<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Inventory & Products</h2>
            <a href="{{ route('products.create') }}"
               class="px-4 py-2 bg-indigo-600 text-white text-sm font-medium rounded-md hover:bg-indigo-700">
                + Add Product
            </a>
        </div>
    </x-slot>

    <div class="py-8 max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white shadow-sm rounded-lg overflow-hidden">
            <table class="min-w-full divide-y divide-gray-200 text-sm">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left font-medium text-gray-500 uppercase">SKU</th>
                        <th class="px-6 py-3 text-left font-medium text-gray-500 uppercase">Product</th>
                        <th class="px-6 py-3 text-center font-medium text-gray-500 uppercase">Available</th>
                        <th class="px-6 py-3 text-center font-medium text-gray-500 uppercase">Reserved</th>
                        <th class="px-6 py-3 text-center font-medium text-gray-500 uppercase">Defective</th>
                        <th class="px-6 py-3 text-right font-medium text-gray-500 uppercase">WAC</th>
                        <th class="px-6 py-3 text-right font-medium text-gray-500 uppercase">Selling Price</th>
                        <th class="px-6 py-3 text-right font-medium text-gray-500 uppercase">Action</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @forelse($products as $product)
                        @php $isLow = $product->available_count <= $product->min_threshold; @endphp
                        <tr>
                            <td class="px-6 py-4 font-mono text-gray-700">{{ $product->sku }}</td>
                            <td class="px-6 py-4 font-medium text-gray-900">
                                {{ $product->name }}
                                @if($isLow)
                                    <span class="ml-2 px-2 py-0.5 text-xs font-semibold rounded-full bg-red-100 text-red-700">
                                        LOW STOCK (≤ {{ $product->min_threshold }})
                                    </span>
                                @endif
                            </td>
                            <td class="px-6 py-4 text-center font-semibold {{ $isLow ? 'text-red-600' : 'text-green-600' }}">
                                {{ $product->available_count }}
                            </td>
                            <td class="px-6 py-4 text-center text-amber-600">{{ $product->reserved_count }}</td>
                            <td class="px-6 py-4 text-center text-gray-500">{{ $product->defective_count }}</td>
                            <td class="px-6 py-4 text-right">৳{{ number_format($product->current_wac, 2) }}</td>
                            <td class="px-6 py-4 text-right">৳{{ number_format($product->default_selling_price, 2) }}</td>
                            <td class="px-6 py-4 text-right">
                                <a href="{{ route('products.show', $product) }}" class="text-indigo-600 hover:underline font-medium">
                                    Manage Serials
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="px-6 py-8 text-center text-gray-500">
                                No products yet. Click <strong>+ Add Product</strong> to start.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</x-app-layout>