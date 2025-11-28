<x-layouts.app :title="'Medical Record Details - ' . $record->patient->name">

<div class="max-w-3xl mx-auto mt-8 px-4">

    {{-- Card --}}
    <div class="bg-white shadow-sm rounded-lg border border-gray-200 overflow-hidden">

        {{-- Header --}}
        <div class="bg-gray-50 px-6 py-4 border-b">
            <h2 class="text-xl font-semibold text-gray-800">Medical Record</h2>
        </div>

        {{-- Body --}}
        <div class="px-6 py-6 space-y-4 text-gray-700">

            {{-- Patient & Doctor --}}
            <div class="space-y-1">
                <p><span class="font-semibold">Patient:</span> {{ $record->patient->name }} <span class="text-gray-500">({{ $record->patient->patient_id }})</span></p>
                <p><span class="font-semibold">Doctor:</span> {{ $record->doctor->name }}</p>
                <p><span class="font-semibold">Visit Date:</span> {{ $record->visit_date ? $record->visit_date->toFormattedDateString() : $record->created_at->toFormattedDateString() }}</p>
            </div>

            {{-- Complaint & Diagnosis --}}
            <div class="space-y-2">
                <p><span class="font-semibold">Complaint:</span> {{ $record->complaint }}</p>
                <p><span class="font-semibold">Diagnosis:</span> {{ $record->diagnosis }}</p>
                @if($record->notes)
                    <p><span class="font-semibold">Notes:</span> {{ $record->notes }}</p>
                @endif
            </div>

            {{-- Prescription --}}
            @if ($record->prescription && $record->prescription->drugs->count())
                <div class="mt-4">
                    <h3 class="text-lg font-semibold text-gray-800 mb-2">Prescription</h3>
                    <ul class="list-disc list-inside space-y-1 text-gray-700">
                        @foreach ($record->prescription->drugs as $pd)
                            <li>
                                <span class="font-medium">{{ $pd->drug->name }}</span> — {{ $pd->dosage }} ({{ $pd->frequency }}) for {{ $pd->duration }}
                            </li>
                        @endforeach
                    </ul>
                </div>
            @endif

            {{-- Back/Edit buttons --}}
            <div class="mt-6 flex gap-2">
                <x-back href="{{ route('patients.show', $record->patient) }}"/>
                <a href="{{ route('medical-records.edit', $record) }}" class="px-4 py-2 bg-black text-white rounded-md hover:bg-gray-900 transition">Edit Record</a>
            </div>

        </div>
    </div>

</div>

</x-layouts.app>
