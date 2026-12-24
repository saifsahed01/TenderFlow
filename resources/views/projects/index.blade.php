<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Tender Projects</h2>
            <a href="{{ route('projects.create') }}"
               class="px-4 py-2 bg-indigo-600 text-white text-sm font-medium rounded-md hover:bg-indigo-700">
                + New Project
            </a>
        </div>
    </x-slot>

    <div class="py-8 max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white shadow-sm rounded-lg overflow-hidden">
            <table class="min-w-full divide-y divide-gray-200 text-sm">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left font-medium text-gray-500 uppercase">Code</th>
                        <th class="px-6 py-3 text-left font-medium text-gray-500 uppercase">Project Title</th>
                        <th class="px-6 py-3 text-left font-medium text-gray-500 uppercase">Client</th>
                        <th class="px-6 py-3 text-center font-medium text-gray-500 uppercase">Docs</th>
                        <th class="px-6 py-3 text-left font-medium text-gray-500 uppercase">Status</th>
                        <th class="px-6 py-3 text-right font-medium text-gray-500 uppercase">Action</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @forelse($projects as $project)
                        <tr>
                            <td class="px-6 py-4 font-mono text-indigo-600 font-medium">{{ $project->code }}</td>
                            <td class="px-6 py-4 font-medium text-gray-900">{{ $project->title }}</td>
                            <td class="px-6 py-4 text-gray-600">{{ $project->client->name ?? '—' }}</td>
                            <td class="px-6 py-4 text-center font-semibold">{{ $project->documents_count }}</td>
                            <td class="px-6 py-4">
                                <span class="px-2 py-0.5 text-xs font-semibold rounded-full bg-blue-50 text-blue-700">
                                    {{ $project->status }}
                                </span>
                            </td>
                            <td class="px-6 py-4 text-right">
                                <a href="{{ route('projects.show', $project) }}" class="text-indigo-600 hover:underline font-medium">Open Hub</a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-8 text-center text-gray-500">
                                No tender projects yet. Click <strong>+ New Project</strong> to start.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</x-app-layout>