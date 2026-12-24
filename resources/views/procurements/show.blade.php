<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <div>
                <p class="text-xs font-mono text-indigo-600">{{ $procurement->status }}</p>
                <h2 class="font-semibold text-xl text-gray-800 leading-tight">{{ $procurement->reference_no }}</h2>
                <p class="text-sm text-gray-500">Vendor: {{ $procurement->vendor->name ?? '—' }} • Project: {{ $procurement->project->code ?? 'General Stock' }}</p>
            </div>
            <a href="{{ route('procurements.index') }}" class="text-sm text-indigo-600 hover:underline">← All Procurements</a>
        </div>
    </x-slot>

    <div class="py-8 max-w-5xl mx-auto sm:px-6 lg:px-8 space-y-6">
        @if(session('success'))
            <div class="p-4 bg-green-50 text-green-800 rounded-md text-sm">{{ session('success') }}</div>
        @endif

        <div class="bg-white p-6 shadow-sm rounded-lg">
            <table class="min-w-full divide-y divide-gray-200 text-sm">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-4 py-2 text-left text-xs uppercase text-gray-500">Product</th>
                        <th class="px-4 py-2 text-center text-xs uppercase text-gray-500">Qty</th>
                        <th class="px-4 py-2 text-right text-xs uppercase text-gray-500">Base Unit Cost</th>
                        <th class="px-4 py-2 text-right text-xs uppercase text-gray-500">Allocated Extra</th>
                        <th class="px-4 py-2 text-right text-xs uppercase text-gray-500">Unit Landed Cost</th>
                        <th class="px-4 py-2 text-right text-xs uppercase text-gray-500">Line Total</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @foreach($procurement->items as $item)
                        <tr>
                            <td class="px-4 py-3 font-medium text-gray-900">{{ $item->product->name ?? '—' }}</td>
                            <td class="px-4 py-3 text-center">{{ $item->quantity }}</td>
                            <td class="px-4 py-3 text-right">৳{{ number_format($item->unit_cost, 2) }}</td>
                            <td class="px-4 py-3 text-right text-amber-700">৳{{ number_format($item->allocated_extra, 2) }}</td>
                            <td class="px-4 py-3 text-right font-semibold text-indigo-600">৳{{ number_format($item->unit_landed_cost, 2) }}</td>
                            <td class="px-4 py-3 text-right font-semibold">৳{{ number_format($item->line_total, 2) }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

            <div class="mt-6 flex justify-end">
                <div class="w-72 space-y-1 text-sm">
                    <div class="flex justify-between"><span>Base Subtotal</span><span>৳{{ number_format($procurement->subtotal, 2) }}</span></div>
                    <div class="flex justify-between"><span>Shipping</span><span>৳{{ number_format($procurement->shipping_cost, 2) }}</span></div>
                    <div class="flex justify-between"><span>Customs</span><span>৳{{ number_format($procurement->customs_cost, 2) }}</span></div>
                    <div class="flex justify-between"><span>Other</span><span>৳{{ number_format($procurement->other_cost, 2) }}</span></div>
                    <div class="flex justify-between font-bold text-base pt-2 border-t">
                        <span>Grand Total</span>
                        <span class="text-indigo-600">৳{{ number_format($procurement->grand_total, 2) }}</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>