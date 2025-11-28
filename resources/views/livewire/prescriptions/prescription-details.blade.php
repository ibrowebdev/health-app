<x-layouts.app :title="'Prescription #' . $prescription->id">
    <div class="max-w-4xl mx-auto mt-8 px-4">

        {{-- Header --}}
        <div class="flex justify-between items-center mb-6">
            <h1 class="text-2xl font-bold text-gray-800">Prescription #{{ $prescription->id }}</h1>
            <x-back href="{{ route('prescriptions.index') }}"/>
        </div>

        {{-- Patient & Doctor Info --}}
        <div class="bg-white shadow-sm rounded-lg border border-gray-100 p-6 mb-6">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <h2 class="text-lg font-semibold text-gray-700 mb-2">Patient</h2>
                    <p class="text-gray-800">{{ $prescription->patient->name }}</p>
                    <p class="text-gray-500">{{ $prescription->patient->patient_id }}</p>
                </div>
                <div>
                    <h2 class="text-lg font-semibold text-gray-700 mb-2">Doctor</h2>
                    <p class="text-gray-800">{{ $prescription->doctor->name }}</p>
                </div>
            </div>
        </div>

        {{-- Drugs List --}}
        <div class="bg-white shadow-sm rounded-lg border border-gray-100 p-6">
            <h2 class="text-lg font-semibold text-gray-700 mb-4">Prescribed Drugs</h2>
            @if($prescription->drugs->isEmpty())
                <p class="text-gray-500">No drugs prescribed for this prescription.</p>
            @else
                <ul class="divide-y divide-gray-200">
                    @foreach($prescription->drugs as $pd)
                        <li class="py-3 flex justify-between items-center">
                            <span class="text-gray-800 font-medium capitalize">{{ $pd->drug->name }}</span>
                            <span class="text-gray-600 text-sm capitalize">
                                {{ $pd->dosage }} —— {{ $pd->frequency }} <span class="font-bold text-black"> for </span> {{ $pd->duration }}
                            </span>
                        </li>
                    @endforeach
                </ul>
            @endif
        </div>

    </div>
</x-layouts.app>
