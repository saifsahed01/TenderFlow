<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Procurements</h2>
            <a href="{{ route('procurements.create') }}"
               class="px-4 py-2 bg-indigo-600 text-white text-sm font-medium rounded-md hover:bg-indigo-700">
                + New Procurement
            </a>
        </div>
    </x-slot>

    <div class="py-8 max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white shadow-sm rounded-lg overflow-hidden">
            <table class="min-w-full divide-y divide-gray-200 text-sm">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs uppercase text-gray-500">Ref No.</th>
                        <th class="px-6 py-3 text-left text-xs uppercase text-gray-500">Vendor</th>
                        <th class="px-6 py-3 text-left text-xs uppercase text-gray-500">Project</th>
                        <th class="px-6 py-3 text-right text-xs uppercase text-gray-500">Base Subtotal</th>
                        <th class="px-6 py-3 text-right text-xs uppercase text-gray-500">Landed Extras</th>
                        <th class="px-6 py-3 text-right text-xs uppercase text-gray-500">Grand Total</th>
                        <th class="px-6 py-3 text-right text-xs uppercase text-gray-500">Action</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @forelse($procurements as $proc)
                        @php $extras = $proc->shipping_cost + $proc->customs_cost + $proc->other_cost; @endphp
                        <tr>
                            <td class="px-6 py-4 font-mono font-medium text-indigo-600">{{ $proc->reference_no }}</td>
                            <td class="px-6 py-4 text-gray-900">{{ $proc->vendor->name ?? '—' }}</td>
                            <td class="px-6 py-4 text-gray-600">{{ $proc->project->code ?? 'General Stock' }}</td>
                            <td class="px-6 py-4 text-right">৳{{ number_format($proc->subtotal, 2) }}</td>
                            <td class="px-6 py-4 text-right text-amber-700">৳{{ number_format($extras, 2) }}</td>
                            <td class="px-6 py-4 text-right font-semibold">৳{{ number_format($proc->grand_total, 2) }}</td>
                            <td class="px-6 py-4 text-right">
                                <a href="{{ route('procurements.show', $proc) }}" class="text-indigo-600 hover:underline font-medium">View</a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-6 py-8 text-center text-gray-500">
                                No procurements recorded yet. Click <strong>+ New Procurement</strong> to start.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</x-app-layout>