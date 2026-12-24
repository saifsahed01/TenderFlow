<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Serial Lookup & Warranty / RMA</h2>
            <a href="{{ route('products.index') }}" class="text-sm text-indigo-600 hover:underline">← Back to Inventory</a>
        </div>
    </x-slot>

    <div class="py-8 max-w-4xl mx-auto sm:px-6 lg:px-8 space-y-6">
        {{-- Search Bar --}}
        <div class="bg-white p-6 shadow-sm rounded-lg">
            <form action="{{ route('serials.lookup') }}" method="GET" class="flex gap-3">
                <input type="text" name="serial" value="{{ $query }}" required autofocus
                       placeholder="Enter exact serial number (e.g. SN-001)"
                       class="flex-1 rounded-md border-gray-300 shadow-sm font-mono text-sm">
                <button type="submit"
                        class="px-5 py-2 bg-indigo-600 text-white text-sm font-medium rounded-md hover:bg-indigo-700">
                    Search Serial
                </button>
            </form>
        </div>

        @if($query !== '' && !$unit)
            <div class="p-4 bg-red-50 text-red-700 rounded-lg text-sm">
                No unit found with serial number <strong class="font-mono">{{ $query }}</strong>.
            </div>
        @endif

        @if($unit)
            {{-- Unit Summary Card --}}
            <div class="bg-white p-6 shadow-sm rounded-lg">
                <div class="flex justify-between items-start">
                    <div>
                        <p class="text-xs uppercase text-gray-500 font-semibold">Serial Number</p>
                        <h3 class="text-2xl font-mono font-bold text-gray-900">{{ $unit->serial_number }}</h3>
                        <p class="text-sm text-gray-600 mt-1">
                            {{ $unit->product->name }} ({{ $unit->product->sku }})
                        </p>
                    </div>
                    <span class="px-3 py-1 text-xs font-semibold rounded-full
                        {{ $unit->status === 'AVAILABLE' ? 'bg-green-100 text-green-700' : '' }}
                        {{ $unit->status === 'SOFT_RESERVED' ? 'bg-amber-100 text-amber-700' : '' }}
                        {{ $unit->status === 'DISPATCHED' ? 'bg-blue-100 text-blue-700' : '' }}
                        {{ $unit->status === 'SOLD' ? 'bg-gray-200 text-gray-700' : '' }}
                        {{ $unit->status === 'DEFECTIVE' ? 'bg-red-100 text-red-700' : '' }}">
                        {{ $unit->status }}
                    </span>
                </div>

                <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mt-6 pt-4 border-t border-gray-100 text-sm">
                    <div>
                        <p class="text-gray-500 text-xs uppercase">Landed Cost</p>
                        <p class="font-semibold text-gray-900">৳{{ number_format($unit->unit_landed_cost, 2) }}</p>
                    </div>
                    <div>
                        <p class="text-gray-500 text-xs uppercase">Warranty Expiry</p>
                        <p class="font-semibold text-gray-900">
                            @if($unit->warranty_expiry_date)
                                {{ $unit->warranty_expiry_date->format('Y-m-d') }}
                                @if($unit->warranty_expiry_date->isFuture())
                                    <span class="text-xs text-green-600">(Active)</span>
                                @else
                                    <span class="text-xs text-red-600">(Expired)</span>
                                @endif
                            @else
                                Not set
                            @endif
                        </p>
                    </div>
                    <div class="col-span-2">
                        <p class="text-gray-500 text-xs uppercase">Assigned Project / Client</p>
                        <p class="font-semibold text-gray-900">
                            @if($unit->reservedProject)
                                {{ $unit->reservedProject->code }} — {{ $unit->reservedProject->client->name ?? '' }}
                            @else
                                —
                            @endif
                        </p>
                    </div>
                </div>
            </div>

            {{-- Immutable Movement History Timeline --}}
            <div class="bg-white p-6 shadow-sm rounded-lg">
                <h4 class="text-md font-semibold text-gray-800 mb-4">Immutable Movement Ledger</h4>
                <div class="divide-y divide-gray-200 text-sm">
                    @forelse($unit->movements as $move)
                        <div class="py-3 flex justify-between items-start gap-4">
                            <div>
                                <span class="font-mono text-xs font-semibold px-2 py-0.5 rounded bg-gray-100 text-gray-800">
                                    {{ $move->movement_type }}
                                </span>
                                <span class="ml-2 text-gray-700">{{ $move->note }}</span>
                                <p class="text-xs text-gray-500 mt-1">
                                    By {{ $move->creator->name ?? 'System' }}
                                    @if($move->project)
                                        • Project {{ $move->project->code }}
                                    @endif
                                </p>
                            </div>
                            <div class="text-right whitespace-nowrap">
                                <span class="font-semibold {{ $move->qty_change > 0 ? 'text-green-600' : 'text-red-600' }}">
                                    {{ $move->qty_change > 0 ? '+' : '' }}{{ $move->qty_change }}
                                </span>
                                <p class="text-xs text-gray-400">{{ $move->created_at?->format('Y-m-d H:i') }}</p>
                            </div>
                        </div>
                    @empty
                        <p class="text-gray-500 py-4">No movements recorded yet.</p>
                    @endforelse
                </div>
            </div>
        @endif
    </div>
</x-app-layout>