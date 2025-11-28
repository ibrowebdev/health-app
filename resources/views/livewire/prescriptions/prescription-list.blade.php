
    <div class="max-w-6xl mx-auto mt-8 px-4">

        <div class="flex justify-between items-center mb-6">
            <h1 class="text-xl font-bold text-gray-800">Prescriptions</h1>
            <a href="{{ route('prescriptions.create') }}" class="px-3 py-2 bg-black text-white rounded-md hover:bg-gray-800 transition">
               + Add Prescription
            </a>
        </div>

        <div class="overflow-x-auto bg-white shadow-sm rounded-lg border border-gray-100">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">#</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Patient</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Doctor</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Date</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @forelse($prescriptions as $p)
                        <tr class="hover:bg-gray-50">
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700">{{ $p->patient->patient_id }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-black hover:underline">
                                <a href="{{ route('patients.show', $p->patient) }}">
                                    {{ $p->patient->name }}
                                </a>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700">{{ $p->doctor->name }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $p->created_at->format('M d, Y') }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm">
                                <a href="{{ route('prescriptions.show', $p) }}" 
                                   class="px-3 py-1 bg-black text-white rounded transition text-sm">
                                    View
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-6 py-4 text-center text-gray-400">
                                No prescriptions found.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Pagination --}}
        <div class="mt-4">
            {{ $prescriptions->links() }}
        </div>

    </div>
