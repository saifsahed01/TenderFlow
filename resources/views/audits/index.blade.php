<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">System Audit Log</h2>
            <form method="GET" action="{{ route('audits.index') }}" class="flex gap-2">
                <select name="event" class="rounded-md border-gray-300 text-xs">
                    <option value="">All Events</option>
                    @foreach(['created', 'updated', 'deleted'] as $event)
                        <option value="{{ $event }}" @selected(request('event') === $event)>{{ ucfirst($event) }}</option>
                    @endforeach
                </select>
                <select name="model" class="rounded-md border-gray-300 text-xs">
                    <option value="">All Modules</option>
                    @foreach(['Product', 'ProductUnit', 'Procurement', 'Project', 'Client', 'Vendor'] as $model)
                        <option value="{{ $model }}" @selected(request('model') === $model)>{{ $model }}</option>
                    @endforeach
                </select>
                <button type="submit" class="px-3 py-1.5 bg-indigo-600 text-white text-xs font-medium rounded-md hover:bg-indigo-700">
                    Filter
                </button>
                @if(request()->hasAny(['event', 'model']))
                    <a href="{{ route('audits.index') }}" class="px-3 py-1.5 bg-gray-200 text-gray-700 text-xs font-medium rounded-md hover:bg-gray-300">
                        Reset
                    </a>
                @endif
            </form>
        </div>
    </x-slot>

    <div class="py-8 max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-4">
        <div class="bg-white shadow-sm rounded-lg overflow-hidden">
            <table class="min-w-full divide-y divide-gray-200 text-sm">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-4 py-3 text-left text-xs uppercase text-gray-500">Time</th>
                        <th class="px-4 py-3 text-left text-xs uppercase text-gray-500">User</th>
                        <th class="px-4 py-3 text-left text-xs uppercase text-gray-500">Event</th>
                        <th class="px-4 py-3 text-left text-xs uppercase text-gray-500">Record</th>
                        <th class="px-4 py-3 text-left text-xs uppercase text-gray-500">Changes</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200 align-top">
                    @forelse($audits as $audit)
                        <tr>
                            <td class="px-4 py-3 text-xs text-gray-500 whitespace-nowrap">
                                {{ $audit->created_at?->format('Y-m-d H:i:s') }}
                            </td>
                            <td class="px-4 py-3 text-xs font-medium text-gray-800 whitespace-nowrap">
                                {{ $audit->user->name ?? 'System' }}
                            </td>
                            <td class="px-4 py-3 whitespace-nowrap">
                                <span class="px-2 py-0.5 text-xs font-semibold rounded
                                    {{ $audit->event === 'created' ? 'bg-green-100 text-green-700' : '' }}
                                    {{ $audit->event === 'updated' ? 'bg-amber-100 text-amber-700' : '' }}
                                    {{ $audit->event === 'deleted' ? 'bg-red-100 text-red-700' : '' }}">
                                    {{ strtoupper($audit->event) }}
                                </span>
                            </td>
                            <td class="px-4 py-3 text-xs font-mono text-indigo-600 whitespace-nowrap">
                                {{ class_basename($audit->auditable_type) }} #{{ $audit->auditable_id }}
                            </td>
                            <td class="px-4 py-3 text-xs text-gray-600 font-mono max-w-md break-all">
                                @if(!empty($audit->old_values))
                                    <div class="text-red-600">- {{ json_encode($audit->old_values) }}</div>
                                @endif
                                @if(!empty($audit->new_values))
                                    <div class="text-green-700">+ {{ json_encode($audit->new_values) }}</div>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-4 py-6 text-center text-gray-500">No audit logs found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div>
            {{ $audits->links() }}
        </div>
    </div>
</x-app-layout>