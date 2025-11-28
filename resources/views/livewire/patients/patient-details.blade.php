<x-layouts.app :title="'Patient Details - ' . $patient->name">

<div class="max-w-7xl mx-auto mt-8 px-4">

    {{-- Top Info & Actions --}}
    <div class="flex flex-col lg:flex-row gap-6 mb-8">
        
        {{-- Patient Info --}}
        <div class="lg:w-1/3 bg-white shadow-sm rounded-lg border border-gray-200 p-6 space-y-3">
            <h2 class="text-2xl font-semibold text-gray-800">{{ $patient->name }} <span class="text-gray-500 text-sm">({{ $patient->patient_id }})</span></h2>
            <p class="text-gray-700"><strong>Phone:</strong> {{ $patient->phone }}</p>
            <p class="text-gray-700"><strong>Assigned Doctor:</strong> {{ optional($patient->doctor)->name ?? 'N/A' }}</p>

            <div class="flex flex-wrap gap-2 mt-4">
                <a href="{{ route('medical-records.create') }}?patient_id={{ $patient->id }}"
                   class="px-4 py-2 bg-black text-white rounded-md shadow-sm hover:bg-gray-900 transition">
                   + Add Record
                </a>
                <a href="{{ route('patients.edit', $patient) }}"
                   class="px-4 py-2 bg-gray-100 text-black rounded-md shadow-sm hover:bg-gray-200 transition">
                   Edit Patient
                </a>
            </div>
        </div>

        {{-- Medical History --}}
        <div class="lg:w-2/3">
            <h3 class="text-xl font-semibold text-gray-800 mb-4">Medical History</h3>

            @forelse($records as $record)
                <a href="{{ route('medical-records.show', $record) }}">
                <div class="bg-white shadow-sm rounded-lg border border-gray-200 mb-4 overflow-hidden">
                    
                    {{-- Header --}}
                    <div class="bg-gray-50 px-4 py-2 border-b flex justify-between items-center">
                        <span class="text-gray-600 text-sm">
                            <span>
                                {{ $record->visit_date ? $record->visit_date->toFormattedDateString() : $record->created_at->toFormattedDateString() }}
                            </span>
                            {{ $record->visit_time ? ' at ' . \Carbon\Carbon::parse($record->visit_time)->format('h:i A') : '' }}
                        </span>
                        <span class="text-gray-700 font-medium text-sm">By Dr. {{ $record->doctor->name }}</span>
                    </div>

                    {{-- Body --}}
                    <div class="px-4 py-4 space-y-2 text-gray-700 text-sm">
                        <p><strong>Complaint:</strong> {{ $record->complaint }}</p>
                        <p><strong>Diagnosis:</strong> {{ $record->diagnosis }}</p>
                        @if($record->notes)
                            <p><strong>Notes:</strong> {{ $record->notes }}</p>
                        @endif

                        {{-- Prescription --}}
                        @if($record->prescription && $record->prescription->drugs->count())
                            <div>
                                <p class="font-medium">Prescription:</p>
                                <ul class="list-disc list-inside space-y-1">
                                    @foreach($record->prescription->drugs as $pd)
                                        <li>{{ $pd->drug->name }} — {{ $pd->dosage }} {{ $pd->frequency }} for {{ $pd->duration }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif
                    </div>
                </div>
                </a>
            @empty
                <div class="bg-blue-50 border border-blue-200 text-blue-700 px-4 py-3 rounded-md">
                    No medical records found for this patient.
                </div>
            @endforelse

        </div>
    </div>

</div>

</x-layouts.app>
