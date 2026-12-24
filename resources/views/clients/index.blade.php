<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Clients</h2>
            <a href="{{ route('clients.create') }}"
               class="px-4 py-2 bg-indigo-600 text-white text-sm font-medium rounded-md hover:bg-indigo-700">
                + Add Client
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
                        <th class="px-6 py-3 text-left font-medium text-gray-500 uppercase">Name / Organization</th>
                        <th class="px-6 py-3 text-left font-medium text-gray-500 uppercase">Contact</th>
                        <th class="px-6 py-3 text-center font-medium text-gray-500 uppercase">Projects</th>
                        <th class="px-6 py-3 text-right font-medium text-gray-500 uppercase">Current Balance</th>
                        <th class="px-6 py-3 text-right font-medium text-gray-500 uppercase">Action</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @forelse($clients as $client)
                        <tr>
                            <td class="px-6 py-4">
                                <p class="font-medium text-gray-900">{{ $client->name }}</p>
                                @if($client->organization)
                                    <p class="text-xs text-gray-500">{{ $client->organization }}</p>
                                @endif
                            </td>
                            <td class="px-6 py-4 text-gray-600">
                                <p>{{ $client->phone ?? '—' }}</p>
                                <p class="text-xs text-gray-400">{{ $client->email ?? '' }}</p>
                            </td>
                            <td class="px-6 py-4 text-center font-semibold text-gray-700">{{ $client->projects_count }}</td>
                            <td class="px-6 py-4 text-right font-medium">৳{{ number_format($client->current_balance, 2) }}</td>
                            <td class="px-6 py-4 text-right space-x-3">
                                <a href="{{ route('clients.show', $client) }}" class="text-indigo-600 hover:underline font-medium">View</a>
                                <a href="{{ route('projects.create', ['client_id' => $client->id]) }}" class="text-gray-600 hover:underline text-xs">+ Project</a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-6 py-8 text-center text-gray-500">
                                No clients yet. Click <strong>+ Add Client</strong> to create one.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</x-app-layout>