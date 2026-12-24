<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">New Procurement & Landed Cost Intake</h2>
            <a href="{{ route('procurements.index') }}" class="text-sm text-indigo-600 hover:underline">← Back</a>
        </div>
    </x-slot>

    <div class="py-8 max-w-6xl mx-auto sm:px-6 lg:px-8"
         x-data='{
            items: [{ product_id: "", quantity: 1, unit_cost: 0, serial_numbers: "" }],
            shipping_cost: 0,
            customs_cost: 0,
            other_cost: 0,
            addRow() {
                this.items.push({ product_id: "", quantity: 1, unit_cost: 0, serial_numbers: "" });
            },
            removeRow(i) {
                if (this.items.length > 1) this.items.splice(i, 1);
            },
            get baseSubtotal() {
                return this.items.reduce((s, i) => s + ((parseFloat(i.quantity) || 0) * (parseFloat(i.unit_cost) || 0)), 0);
            },
            get extraTotal() {
                return (parseFloat(this.shipping_cost) || 0) + (parseFloat(this.customs_cost) || 0) + (parseFloat(this.other_cost) || 0);
            },
            get grandTotal() {
                return this.baseSubtotal + this.extraTotal;
            },
            unitLanded(item) {
                const qty = parseFloat(item.quantity) || 1;
                const lineBase = qty * (parseFloat(item.unit_cost) || 0);
                const share = this.baseSubtotal > 0 ? (lineBase / this.baseSubtotal) : 0;
                return (lineBase + (this.extraTotal * share)) / qty;
            }
         }'>

        @if($errors->any())
            <div class="mb-4 p-4 bg-red-50 text-red-700 rounded-md text-sm">
                @foreach($errors->all() as $error) <p>{{ $error }}</p> @endforeach
            </div>
        @endif

        <form action="{{ route('procurements.store') }}" method="POST" class="space-y-6">
            @csrf

            <div class="bg-white p-6 shadow-sm rounded-lg grid grid-cols-1 md:grid-cols-3 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700">Vendor</label>
                    <select name="vendor_id" required class="mt-1 block w-full rounded-md border-gray-300 text-sm">
                        <option value="">-- Select Vendor --</option>
                        @foreach($vendors as $vendor)
                            <option value="{{ $vendor->id }}">{{ $vendor->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700">Project (Optional)</label>
                    <select name="project_id" class="mt-1 block w-full rounded-md border-gray-300 text-sm">
                        <option value="">-- General Stock --</option>
                        @foreach($projects as $project)
                            <option value="{{ $project->id }}">{{ $project->code }} — {{ $project->title }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700">Reference No.</label>
                    <input type="text" name="reference_no" value="{{ old('reference_no', 'PO-2026-' . rand(100, 999)) }}" required
                           class="mt-1 block w-full rounded-md border-gray-300 text-sm font-mono">
                </div>
            </div>

            <div class="bg-white p-6 shadow-sm rounded-lg">
                <div class="flex justify-between items-center mb-4">
                    <h3 class="font-semibold text-gray-800">Items & Serial Numbers</h3>
                    <button type="button" @click="addRow()" class="px-3 py-1.5 bg-gray-100 text-xs font-semibold rounded-md hover:bg-gray-200">+ Add Row</button>
                </div>

                <div class="space-y-4">
                    <template x-for="(item, index) in items" :key="index">
                        <div class="p-4 border border-gray-200 rounded-md space-y-3">
                            <div class="grid grid-cols-12 gap-3 items-end">
                                <div class="col-span-5">
                                    <label class="block text-xs text-gray-500">Product</label>
                                    <select :name="`items[${index}][product_id]`" x-model="item.product_id" required
                                            class="mt-1 block w-full rounded-md border-gray-300 text-sm">
                                        <option value="">-- Select Product --</option>
                                        @foreach($products as $product)
                                            <option value="{{ $product->id }}">{{ $product->name }} ({{ $product->sku }})</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-span-2">
                                    <label class="block text-xs text-gray-500">Qty</label>
                                    <input type="number" min="1" :name="`items[${index}][quantity]`" x-model="item.quantity" required
                                           class="mt-1 block w-full rounded-md border-gray-300 text-sm">
                                </div>
                                <div class="col-span-2">
                                    <label class="block text-xs text-gray-500">Base Unit Cost (৳)</label>
                                    <input type="number" step="0.01" min="0" :name="`items[${index}][unit_cost]`" x-model="item.unit_cost" required
                                           class="mt-1 block w-full rounded-md border-gray-300 text-sm">
                                </div>
                                <div class="col-span-2 text-right pb-2">
                                    <span class="block text-xs text-gray-400">Est. Landed / Unit</span>
                                    <span class="font-semibold text-indigo-600">৳<span x-text="unitLanded(item).toFixed(2)"></span></span>
                                </div>
                                <div class="col-span-1 text-right pb-2">
                                    <button type="button" @click="removeRow(index)" class="text-xs text-red-600 hover:underline">✕</button>
                                </div>
                            </div>
                            <div>
                                <label class="block text-xs text-gray-500">Serial Numbers (exact count must match Qty — comma or newline separated)</label>
                                <textarea :name="`items[${index}][serial_numbers]`" x-model="item.serial_numbers" rows="2" required
                                          class="mt-1 block w-full rounded-md border-gray-300 font-mono text-xs"
                                          placeholder="PO-SN-001, PO-SN-002"></textarea>
                            </div>
                        </div>
                    </template>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="bg-white p-6 shadow-sm rounded-lg grid grid-cols-3 gap-3">
                    <div>
                        <label class="block text-xs font-medium text-gray-600">Shipping (৳)</label>
                        <input type="number" step="0.01" min="0" name="shipping_cost" x-model="shipping_cost"
                               class="mt-1 block w-full rounded-md border-gray-300 text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-gray-600">Customs (৳)</label>
                        <input type="number" step="0.01" min="0" name="customs_cost" x-model="customs_cost"
                               class="mt-1 block w-full rounded-md border-gray-300 text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-gray-600">Other (৳)</label>
                        <input type="number" step="0.01" min="0" name="other_cost" x-model="other_cost"
                               class="mt-1 block w-full rounded-md border-gray-300 text-sm">
                    </div>
                </div>

                <div class="bg-white p-6 shadow-sm rounded-lg space-y-2 text-sm">
                    <div class="flex justify-between">
                        <span class="text-gray-600">Base Subtotal</span>
                        <span>৳<span x-text="baseSubtotal.toFixed(2)"></span></span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-600">Allocated Shipping / Customs / Other</span>
                        <span class="text-amber-700">+৳<span x-text="extraTotal.toFixed(2)"></span></span>
                    </div>
                    <div class="flex justify-between text-lg font-bold pt-2 border-t">
                        <span>Total Landed Procurement</span>
                        <span class="text-indigo-600">৳<span x-text="grandTotal.toFixed(2)"></span></span>
                    </div>
                    <button type="submit" class="mt-3 w-full py-2.5 bg-indigo-600 text-white font-semibold rounded-md hover:bg-indigo-700">
                        Receive Stock & Allocate Landed Costs
                    </button>
                </div>
            </div>
        </form>
    </div>
</x-app-layout>