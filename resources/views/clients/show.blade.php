<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <div>
                <h2 class="font-semibold text-xl text-gray-800 leading-tight">{{ $client->name }}</h2>
                <p class="text-sm text-gray-500">{{ $client->organization ?? 'Client Account' }} • Balance: ৳{{ number_format($client->current_balance, 2) }}</p>
            </div>
            <a href="{{ route('projects.create', ['client_id' => $client->id]) }}"
               class="px-4 py-2 bg-indigo-600 text-white text-sm font-medium rounded-md hover:bg-indigo-700">
                + New Tender Project
            </a>
        </div>
    </x-slot>

    <div class="py-8 max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
        <div class="bg-white p-6 shadow-sm rounded-lg">
            <h3 class="text-md font-semibold text-gray-800 mb-4">Tender Projects ({{ $client->projects->count() }})</h3>
            <div class="divide-y divide-gray-200 text-sm">
                @forelse($client->projects as $project)
                    <div class="py-3 flex justify-between items-center">
                        <div>
                            <span class="font-mono text-xs font-semibold text-indigo-600">{{ $project->code }}</span>
                            <p class="font-medium text-gray-900">{{ $project->title }}</p>
                        </div>
                        <div class="flex items-center gap-4">
                            <span class="px-2 py-0.5 text-xs font-semibold rounded-full bg-gray-100 text-gray-700">{{ $project->status }}</span>
                            <a href="{{ route('projects.show', $project) }}" class="text-indigo-600 hover:underline font-medium">Open Hub</a>
                        </div>
                    </div>
                @empty
                    <p class="text-gray-500 py-4">No projects for this client yet.</p>
                @endforelse
            </div>
        </div>
    </div>
</x-app-layout>