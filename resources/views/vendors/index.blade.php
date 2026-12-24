<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Vendors</h2>
            <a href="{{ route('vendors.create') }}"
               class="px-4 py-2 bg-indigo-600 text-white text-sm font-medium rounded-md hover:bg-indigo-700">
                + Add Vendor
            </a>
        </div>
    </x-slot>

    <div class="py-8 max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-4">
        @if(session('success'))
            <div class="p-4 bg-green-50 text-green-800 rounded-md text-sm">{{ session('success') }}</div>
        @endif

        <div class="bg-white shadow-sm rounded-lg overflow-hidden">
            <table class="min-w-full divide-y divide-gray-200 text-sm">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left font-medium text-gray-500 uppercase">Vendor</th>
                        <th class="px-6 py-3 text-left font-medium text-gray-500 uppercase">Contact</th>
                        <th class="px-6 py-3 text-center font-medium text-gray-500 uppercase">Procurements</th>
                        <th class="px-6 py-3 text-right font-medium text-gray-500 uppercase">Payable Balance</th>
                        <th class="px-6 py-3 text-right font-medium text-gray-500 uppercase">Action</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @forelse($vendors as $vendor)
                        <tr>
                            <td class="px-6 py-4">
                                <p class="font-medium text-gray-900">{{ $vendor->name }}</p>
                                @if($vendor->contact_person)
                                    <p class="text-xs text-gray-500">{{ $vendor->contact_person }}</p>
                                @endif
                            </td>
                            <td class="px-6 py-4 text-gray-600">
                                <p>{{ $vendor->phone ?? '—' }}</p>
                                <p class="text-xs text-gray-400">{{ $vendor->email ?? '' }}</p>
                            </td>
                            <td class="px-6 py-4 text-center font-semibold">{{ $vendor->procurements_count }}</td>
                            <td class="px-6 py-4 text-right font-semibold {{ $vendor->current_balance > 0 ? 'text-red-600' : 'text-green-600' }}">
                                ৳{{ number_format($vendor->current_balance, 2) }}
                            </td>
                            <td class="px-6 py-4 text-right">
                                <a href="{{ route('vendors.show', $vendor) }}" class="text-indigo-600 hover:underline font-medium">
                                    View Ledger
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-6 py-8 text-center text-gray-500">
                                No vendors yet. Click <strong>+ Add Vendor</strong> to start.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</x-app-layout>