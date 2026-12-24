<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <div>
                <p class="text-xs font-mono font-semibold text-indigo-600">{{ $project->code }}</p>
                <h2 class="font-semibold text-xl text-gray-800 leading-tight">{{ $project->title }}</h2>
                <p class="text-sm text-gray-500">Client: {{ $project->client->name ?? '—' }} • Status: <strong>{{ $project->status }}</strong></p>
            </div>
            <a href="{{ route('projects.index') }}" class="text-sm text-indigo-600 hover:underline">← All Projects</a>
        </div>
    </x-slot>

    <div class="py-8 max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
        @if(session('success'))
            <div class="p-4 bg-green-50 text-green-800 rounded-md text-sm">{{ session('success') }}</div>
        @endif

        {{-- Documents Grouping (FR-05) --}}
        <div class="bg-white p-6 shadow-sm rounded-lg">
            <div class="flex justify-between items-center mb-4">
                <h3 class="text-md font-semibold text-gray-800">Project Documents (Quotations, Challans & Bills)</h3>
                <a href="{{ route('documents.create', $project) }}"
                    class="px-4 py-2 bg-indigo-600 text-white text-sm font-medium rounded-md hover:bg-indigo-700">
                        + New Quotation (POS)
                </a>
            </div>

            <div class="divide-y divide-gray-200 text-sm">
                @forelse($project->documents as $doc)
                    <div class="text-right">
                        <span class="font-semibold">৳{{ number_format($doc->grand_total, 2) }}</span>
                        <span class="ml-3 text-xs font-semibold text-indigo-600">{{ $doc->status }}</span>
                        <a href="{{ route('documents.show', $doc) }}" class="ml-3 text-indigo-600 hover:underline text-xs font-medium">
                            Open
                        </a>
                    </div>
                    <div class="py-3 flex justify-between items-center">
                        <div>
                            <span class="px-2 py-0.5 text-xs font-semibold rounded bg-gray-100 text-gray-800">{{ $doc->type }}</span>
                            <span class="ml-2 font-mono font-medium text-gray-900">{{ $doc->doc_number }}</span>
                            <span class="ml-1 text-xs text-gray-500">v{{ $doc->version }}</span>
                        </div>
                        <div class="text-right">
                            <span class="font-semibold">৳{{ number_format($doc->grand_total, 2) }}</span>
                            <span class="ml-3 text-xs font-semibold text-indigo-600">{{ $doc->status }}</span>
                        </div>
                    </div>
                @empty
                    <p class="text-gray-500 py-4">No documents created for this tender project yet.</p>
                @endforelse
            </div>
        </div>

        {{-- Assigned Serial Units --}}
        <div class="bg-white p-6 shadow-sm rounded-lg">
            <h3 class="text-md font-semibold text-gray-800 mb-3">Reserved / Assigned Serial Units ({{ $project->reservedUnits->count() }})</h3>
            <div class="divide-y divide-gray-200 text-sm">
                @forelse($project->reservedUnits as $unit)
                    <div class="py-2 flex justify-between">
                        <span class="font-mono font-medium">{{ $unit->serial_number }} — {{ $unit->product->name ?? '' }}</span>
                        <span class="text-xs font-semibold text-amber-700">{{ $unit->status }}</span>
                    </div>
                @empty
                    <p class="text-gray-500 py-2">No serial units reserved for this project yet.</p>
                @endforelse
            </div>
        </div>
    </div>
</x-app-layout>