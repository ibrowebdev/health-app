<div class="max-w-6xl mx-auto mt-6">

    {{-- Header: Create + Search --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between mb-6 gap-4">
        
        {{-- Create Button --}}
        <a href="{{ route('patients.create') }}"
           class="inline-block px-5 py-2 bg-black text-white font-medium rounded-md shadow hover:bg-gray-900 transition">
            + Create Patient
        </a>

        {{-- Search --}}
        <div class="w-full sm:w-72">
            <input type="text"
                   wire:model.live.debounce.300ms="search"
                   placeholder="Search patients by name or PAT-ID"
                   class="w-full px-4 py-2 border border-gray-300 rounded-md shadow-sm focus:ring-black focus:border-black text-gray-700"
            />
        </div>
    </div>

    {{-- Card Table --}}
    <div class="bg-white shadow-sm rounded-lg overflow-hidden border border-gray-200">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Patient ID</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Name</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Phone</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Assigned Doctor</th>
                    <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                </tr>
            </thead>

            <tbody class="bg-white divide-y divide-gray-200">
                @foreach($patients as $p)
                    <tr class="hover:bg-gray-50">
                        <td class="px-6 py-4 text-sm text-gray-700 font-mono">{{ $p->patient_id }}</td>
                        <td class="px-6 py-4 text-sm text-gray-800 font-medium">
                            <a href="{{ route('patients.show', $p) }}" class="hover:underline">{{ $p->name }}</a>
                        </td>
                        <td class="px-6 py-4 text-sm text-gray-700">{{ $p->phone }}</td>
                        <td class="px-6 py-4 text-sm text-gray-700">{{ optional($p->doctor)->name }}</td>
                        <td class="px-6 py-4 text-right text-sm flex justify-end gap-2">
                            
                            {{-- Edit --}}
                            <a href="{{ route('patients.edit', $p) }}"
                               class="px-3 py-1 bg-gray-700 hover:bg-gray-800 text-white rounded-md text-xs shadow transition">
                                Edit
                            </a>

                            {{-- Delete --}}
                            <form method="POST" action="{{ route('patients.destroy', $p) }}">
                                @csrf
                                @method('DELETE')
                                <button type="submit"
                                        onclick="return confirm('Delete patient?')"
                                        class="px-3 py-1 bg-red-600 hover:bg-red-700 text-white rounded-md text-xs shadow transition">
                                    Delete
                                </button>
                            </form>

                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    {{-- Pagination --}}
    <div class="mt-4">
        {{ $patients->links() }}
    </div>

</div>