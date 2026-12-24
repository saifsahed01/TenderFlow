<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Create Tender Project</h2>
    </x-slot>

    <div class="py-8 max-w-2xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white p-6 shadow-sm rounded-lg">
            <form action="{{ route('projects.store') }}" method="POST" class="space-y-4">
                @csrf

                <div>
                    <label class="block text-sm font-medium text-gray-700">Client</label>
                    <select name="client_id" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
                        <option value="">-- Select Client --</option>
                        @foreach($clients as $client)
                            <option value="{{ $client->id }}" @selected(old('client_id', $selectedClientId) == $client->id)>
                                {{ $client->name }} {{ $client->organization ? "({$client->organization})" : '' }}
                            </option>
                        @endforeach
                    </select>
                    @error('client_id') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Project / Tender Code</label>
                        <input type="text" name="code" value="{{ old('code', 'TND-2026-' . rand(100, 999)) }}" required
                               class="mt-1 block w-full rounded-md border-gray-300 shadow-sm font-mono">
                        @error('code') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Status</label>
                        <select name="status" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
                            @foreach(['OPEN', 'AWARDED', 'IN_PROGRESS', 'COMPLETED', 'CANCELLED'] as $status)
                                <option value="{{ $status }}" @selected(old('status', 'OPEN') === $status)>{{ $status }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700">Project Title</label>
                    <input type="text" name="title" value="{{ old('title') }}" required
                           class="mt-1 block w-full rounded-md border-gray-300 shadow-sm" placeholder="e.g. Campus Printer Supply Tender 2026">
                    @error('title') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
                </div>

                <div class="flex justify-end gap-3 pt-4">
                    <a href="{{ route('projects.index') }}" class="px-4 py-2 text-sm text-gray-700 hover:underline">Cancel</a>
                    <button type="submit" class="px-4 py-2 bg-indigo-600 text-white text-sm font-medium rounded-md hover:bg-indigo-700">
                        Create Project
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>