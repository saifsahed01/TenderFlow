<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-wrap justify-between items-center gap-3">
            <div>
                <p class="text-xs font-mono text-indigo-600">
                    {{ $document->type }} • {{ $document->project->code }}
                    @if(!$document->is_latest)
                        <span class="ml-2 px-2 py-0.5 rounded bg-gray-200 text-gray-600">OLD VERSION</span>
                    @endif
                </p>
                <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                    {{ $document->doc_number }} <span class="text-sm text-gray-500">v{{ $document->version }}</span>
                </h2>
            </div>

            <div class="flex flex-wrap gap-2">
                <a href="{{ route('documents.pdf', $document) }}" target="_blank"
                class="px-3 py-1.5 bg-gray-800 text-white text-xs font-semibold rounded-md hover:bg-gray-900">
                    Print / PDF
                </a>
                
                @if($document->type === 'QUOTATION' && $document->status === 'DRAFT' && $document->is_latest)
                    <form action="{{ route('documents.revise', $document) }}" method="POST">
                        @csrf
                        <button class="px-3 py-1.5 bg-gray-200 text-gray-800 text-xs font-semibold rounded-md hover:bg-gray-300">
                            Create v{{ $document->version + 1 }}
                        </button>
                    </form>
                    <form action="{{ route('documents.approve', $document) }}" method="POST">
                        @csrf
                        <button class="px-3 py-1.5 bg-green-600 text-white text-xs font-semibold rounded-md hover:bg-green-700">
                            Approve & Soft-Reserve
                        </button>
                    </form>
                @endif

                @if($document->type === 'QUOTATION' && $document->status === 'APPROVED')
                    <form action="{{ route('documents.challan', $document) }}" method="POST">
                        @csrf
                        <button class="px-3 py-1.5 bg-blue-600 text-white text-xs font-semibold rounded-md hover:bg-blue-700">
                            Issue Delivery Challan
                        </button>
                    </form>
                @endif

                @if($document->type === 'CHALLAN' && $document->status === 'FINALIZED')
                    <form action="{{ route('documents.bill', $document) }}" method="POST">
                        @csrf
                        <button class="px-3 py-1.5 bg-indigo-600 text-white text-xs font-semibold rounded-md hover:bg-indigo-700">
                            Generate Final Bill
                        </button>
                    </form>
                @endif

                @if($document->status !== 'CANCELLED' && $document->status !== 'DRAFT')
                    <form action="{{ route('documents.cancel', $document) }}" method="POST"
                          onsubmit="return confirm('Cancel this document and reverse all linked serial units back to AVAILABLE?');">
                        @csrf
                        <button class="px-3 py-1.5 bg-red-600 text-white text-xs font-semibold rounded-md hover:bg-red-700">
                            Cancel & Reverse Stock
                        </button>
                    </form>
                @endif
            </div>
        </div>
    </x-slot>

    <div class="py-8 max-w-5xl mx-auto sm:px-6 lg:px-8 space-y-6">
        @if(session('success'))
            <div class="p-4 bg-green-50 text-green-800 rounded-md text-sm">{{ session('success') }}</div>
        @endif
        @if($errors->any())
            <div class="p-4 bg-red-50 text-red-700 rounded-md text-sm">
                @foreach($errors->all() as $error) <p>{{ $error }}</p> @endforeach
            </div>
        @endif

        <div class="bg-white p-6 shadow-sm rounded-lg">
            <div class="flex justify-between text-sm mb-6">
                <div>
                    <p class="text-xs uppercase text-gray-500 font-semibold">Client</p>
                    <p class="font-bold text-gray-900">{{ $document->project->client->name ?? '—' }}</p>
                    <p class="text-gray-600">{{ $document->project->title }}</p>
                </div>
                <div class="text-right">
                    <span class="px-3 py-1 text-xs font-semibold rounded-full bg-indigo-50 text-indigo-700">
                        {{ $document->status }}
                    </span>
                    <p class="text-xs text-gray-400 mt-2">Created {{ $document->created_at->format('Y-m-d H:i') }}</p>
                </div>
            </div>

            <table class="min-w-full divide-y divide-gray-200 text-sm">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-4 py-2 text-left text-xs uppercase text-gray-500">Product & Serials</th>
                        <th class="px-4 py-2 text-center text-xs uppercase text-gray-500">Qty</th>
                        <th class="px-4 py-2 text-right text-xs uppercase text-gray-500">Unit Price</th>
                        <th class="px-4 py-2 text-right text-xs uppercase text-gray-500">Discount</th>
                        <th class="px-4 py-2 text-right text-xs uppercase text-gray-500">Total</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @foreach($document->items as $item)
                        <tr>
                            <td class="px-4 py-3">
                                <p class="font-medium text-gray-900">{{ $item->product->name }}</p>
                                @if($item->serials->isNotEmpty())
                                    <p class="text-xs font-mono text-gray-500 mt-1">
                                        Serials: {{ $item->serials->map(fn($s) => $s->unit->serial_number)->implode(', ') }}
                                    </p>
                                @endif
                            </td>
                            <td class="px-4 py-3 text-center">{{ $item->quantity }}</td>
                            <td class="px-4 py-3 text-right">৳{{ number_format($item->unit_price, 2) }}</td>
                            <td class="px-4 py-3 text-right">৳{{ number_format($item->discount, 2) }}</td>
                            <td class="px-4 py-3 text-right font-semibold">৳{{ number_format($item->line_total, 2) }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

            <div class="mt-6 flex justify-end">
                <div class="w-64 space-y-1 text-sm">
                    <div class="flex justify-between"><span>Subtotal</span><span>৳{{ number_format($document->subtotal, 2) }}</span></div>
                    <div class="flex justify-between"><span>Discount</span><span>-৳{{ number_format($document->discount_total, 2) }}</span></div>
                    <div class="flex justify-between"><span>Tax ({{ $document->tax_rate }}%)</span><span>৳{{ number_format($document->tax_total, 2) }}</span></div>
                    <div class="flex justify-between font-bold text-base pt-2 border-t">
                        <span>Grand Total</span>
                        <span class="text-indigo-600">৳{{ number_format($document->grand_total, 2) }}</span>
                    </div>
                </div>
            </div>

            @if($document->terms)
                <div class="mt-6 pt-4 border-t border-gray-100 text-xs text-gray-600">
                    <strong>Terms:</strong> {{ $document->terms }}
                </div>
            @endif
        </div>
    </div>
</x-app-layout>