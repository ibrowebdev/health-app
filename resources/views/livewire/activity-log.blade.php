{{-- <x-layouts.app :title="'Activity Log'"> --}}

<div class="max-w-6xl mx-auto mt-8 px-4">

    <h1 class="text-2xl font-bold mb-6 text-gray-800">Activity Log</h1>

    <div class="overflow-x-auto bg-white shadow-sm rounded-lg border border-gray-100">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">User</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Action</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Related Model</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Time</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                @forelse($activities as $activity)
                    <tr class="hover:bg-gray-50">
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700">
                            {{ optional($activity->user)->name ?? 'System' }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700 capitalize">
                            {{ $activity->action }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-blue-600 hover:underline">
                            @if($activity->related_model_type && $activity->related_model_id)
                                <a >
                                    {{ class_basename($activity->related_model_type) }} #{{ $activity->related_model_id }}
                                </a>
                            @else
                                —
                            @endif
                        </td>

                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-400">
                            <span>
                                {{ $activity->created_at?->toDateString() }}
                            </span>
                            <span>
                              at  {{ $activity->created_at?->format('H:i') }}
                            </span>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="px-6 py-4 text-center text-gray-400">
                            No activity recorded yet.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- Pagination --}}
    <div class="mt-4">
        {{ $activities->links() }}
    </div>

</div>

{{-- </x-layouts.app> --}}
