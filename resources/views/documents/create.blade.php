<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <div>
                <p class="text-xs font-mono text-indigo-600">{{ $project->code }} — {{ $project->client->name ?? '' }}</p>
                <h2 class="font-semibold text-xl text-gray-800 leading-tight">New Quotation (POS)</h2>
            </div>
            <a href="{{ route('projects.show', $project) }}" class="text-sm text-indigo-600 hover:underline">← Back to Project</a>
        </div>
    </x-slot>

    <div class="py-8 max-w-6xl mx-auto sm:px-6 lg:px-8"
         x-data='{
            products: @json($products),
            items: [{ product_id: "", quantity: 1, unit_price: 0, discount: 0 }],
            tax_rate: 0,
            addRow() {
                this.items.push({ product_id: "", quantity: 1, unit_price: 0, discount: 0 });
            },
            removeRow(index) {
                if (this.items.length > 1) this.items.splice(index, 1);
            },
            selectProduct(index) {
                const p = this.products.find(x => x.id == this.items[index].product_id);
                if (p) this.items[index].unit_price = parseFloat(p.default_selling_price) || 0;
            },
            get subtotal() {
                return this.items.reduce((sum, i) => sum + ((parseFloat(i.quantity) || 0) * (parseFloat(i.unit_price) || 0)), 0);
            },
            get discountTotal() {
                return this.items.reduce((sum, i) => sum + (parseFloat(i.discount) || 0), 0);
            },
            get taxTotal() {
                const taxable = Math.max(0, this.subtotal - this.discountTotal);
                return taxable * ((parseFloat(this.tax_rate) || 0) / 100);
            },
            get grandTotal() {
                return Math.max(0, this.subtotal - this.discountTotal) + this.taxTotal;
            }
         }'>

        @if($errors->any())
            <div class="mb-4 p-4 bg-red-50 text-red-700 rounded-md text-sm">
                @foreach($errors->all() as $error) <p>{{ $error }}</p> @endforeach
            </div>
        @endif

        <form action="{{ route('documents.store', $project) }}" method="POST" class="space-y-6">
            @csrf

            <div class="bg-white p-6 shadow-sm rounded-lg">
                <div class="flex justify-between items-center mb-4">
                    <h3 class="font-semibold text-gray-800">Line Items</h3>
                    <button type="button" @click="addRow()"
                            class="px-3 py-1.5 bg-gray-100 text-gray-800 text-xs font-semibold rounded-md hover:bg-gray-200">
                        + Add Row
                    </button>
                </div>

                <div class="space-y-3">
                    <template x-for="(item, index) in items" :key="index">
                        <div class="grid grid-cols-12 gap-3 items-end border-b border-gray-100 pb-3">
                            <div class="col-span-5">
                                <label class="block text-xs text-gray-500">Product</label>
                                <select :name="`items[${index}][product_id]`" x-model="item.product_id" @change="selectProduct(index)" required
                                        class="mt-1 block w-full rounded-md border-gray-300 text-sm">
                                    <option value="">-- Select Product --</option>
                                    <template x-for="p in products" :key="p.id">
                                        <option :value="p.id" x-text="`${p.name} (${p.available_count} avail.)`"></option>
                                    </template>
                                </select>
                            </div>
                            <div class="col-span-1">
                                <label class="block text-xs text-gray-500">Qty</label>
                                <input type="number" min="1" :name="`items[${index}][quantity]`" x-model="item.quantity" required
                                       class="mt-1 block w-full rounded-md border-gray-300 text-sm">
                            </div>
                            <div class="col-span-2">
                                <label class="block text-xs text-gray-500">Unit Price (৳)</label>
                                <input type="number" step="0.01" min="0" :name="`items[${index}][unit_price]`" x-model="item.unit_price" required
                                       class="mt-1 block w-full rounded-md border-gray-300 text-sm">
                            </div>
                            <div class="col-span-2">
                                <label class="block text-xs text-gray-500">Discount (৳)</label>
                                <input type="number" step="0.01" min="0" :name="`items[${index}][discount]`" x-model="item.discount"
                                       class="mt-1 block w-full rounded-md border-gray-300 text-sm">
                            </div>
                            <div class="col-span-1 text-right text-sm font-semibold pb-2">
                                <span x-text="((item.quantity * item.unit_price) - (parseFloat(item.discount) || 0)).toFixed(2)"></span>
                            </div>
                            <div class="col-span-1 text-right pb-2">
                                <button type="button" @click="removeRow(index)" class="text-xs text-red-600 hover:underline">✕</button>
                            </div>
                        </div>
                    </template>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="bg-white p-6 shadow-sm rounded-lg">
                    <label class="block text-sm font-medium text-gray-700">Terms & Conditions</label>
                    <textarea name="terms" rows="4" class="mt-1 block w-full rounded-md border-gray-300 text-sm"
                              placeholder="Delivery within 7 working days. 1-year official warranty."></textarea>
                </div>

                <div class="bg-white p-6 shadow-sm rounded-lg space-y-2 text-sm">
                    <div class="flex justify-between">
                        <span class="text-gray-600">Subtotal</span>
                        <span class="font-medium">৳<span x-text="subtotal.toFixed(2)"></span></span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-600">Total Discount</span>
                        <span class="text-red-600">-৳<span x-text="discountTotal.toFixed(2)"></span></span>
                    </div>
                    <div class="flex justify-between items-center">
                        <span class="text-gray-600">VAT / Tax (%)</span>
                        <input type="number" step="0.01" min="0" max="100" name="tax_rate" x-model="tax_rate"
                               class="w-24 rounded-md border-gray-300 text-sm text-right">
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-600">Tax Amount</span>
                        <span>৳<span x-text="taxTotal.toFixed(2)"></span></span>
                    </div>
                    <div class="flex justify-between text-lg font-bold pt-2 border-t border-gray-200">
                        <span>Grand Total</span>
                        <span class="text-indigo-600">৳<span x-text="grandTotal.toFixed(2)"></span></span>
                    </div>

                    <button type="submit" class="mt-4 w-full py-2.5 bg-indigo-600 text-white font-semibold rounded-md hover:bg-indigo-700">
                        Save Draft Quotation
                    </button>
                </div>
            </div>
        </form>
    </div>
</x-app-layout>