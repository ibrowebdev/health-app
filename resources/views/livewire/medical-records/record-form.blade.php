<x-layouts.app :title="'New Medical Record'">

<div class="max-w-3xl mx-auto mt-8 px-4">

    <div class="bg-white shadow-sm rounded-lg border border-gray-200 overflow-hidden">
        
        {{-- Header --}}
        <div class="bg-gray-50 px-6 py-4 border-b">
            <h2 class="text-xl font-semibold text-gray-800">New Medical Record</h2>
        </div>

        {{-- Form --}}
        <div class="px-6 py-6">
            <form method="POST" action="{{ route('medical-records.store') }}">
                @csrf
                <input type="hidden" name="patient_id" value="{{ $patient->id ?? old('patient_id') }}" />

                <div class="space-y-5">

                    {{-- Patient Name --}}
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Patient</label>
                        <input type="text" readonly
                               value="{{ $patient->name ?? (optional(App\Models\User::find(old('patient_id')))->name ?? '') }}"
                               class="w-full border border-gray-300 rounded-md px-4 py-2 bg-gray-100 text-gray-700" />
                    </div>

                    {{-- Complaint --}}
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Complaint</label>
                        <textarea name="complaint"
                                  class="w-full border border-gray-300 rounded-md px-4 py-2 text-gray-700 focus:ring-black focus:border-black">{{ old('complaint') }}</textarea>
                    </div>

                    {{-- Diagnosis --}}
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Diagnosis</label>
                        <textarea name="diagnosis"
                                  class="w-full border border-gray-300 rounded-md px-4 py-2 text-gray-700 focus:ring-black focus:border-black">{{ old('diagnosis') }}</textarea>
                    </div>

                    {{-- Notes --}}
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Notes</label>
                        <textarea name="notes"
                                  class="w-full border border-gray-300 rounded-md px-4 py-2 text-gray-700 focus:ring-black focus:border-black">{{ old('notes') }}</textarea>
                    </div>

                    {{-- Visit Date --}}
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Visit Date</label>
                        <input type="date" name="visit_date"
                               value="{{ old('visit_date') ?: now()->format('Y-m-d') }}"
                               class="w-full border border-gray-300 rounded-md px-4 py-2 text-gray-700 focus:ring-black focus:border-black" />
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Visit Time</label>
                        <input type="time" name="visit_time"
                               value="{{ old('visit_time') ?: now()->format('h:i') }}"
                               class="w-full border border-gray-300 rounded-md px-4 py-2 text-gray-700 focus:ring-black focus:border-black" />
                    </div>

                    {{-- Drugs --}}
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Drugs</label>
                        <div id="drugs" class="space-y-3">
                            <div class="drug-row flex flex-col space-y-2">
                                <select name="drugs[0][drug_id]" class="border border-gray-300 rounded-md px-3 py-2 w-full">
                                    <option value="">-- Select drug --</option>
                                    @foreach (App\Models\Drug::all() as $drug)
                                        <option value="{{ $drug->id }}">{{ $drug->name }} ({{ $drug->strength }})</option>
                                    @endforeach
                                </select>
                                <div class="flex flex-wrap gap-2">
                                    <input name="drugs[0][dosage]" placeholder="Dosage" class="border border-gray-300 rounded-md px-3 py-2 flex-1" />
                                    <input name="drugs[0][frequency]" placeholder="Frequency" class="border border-gray-300 rounded-md px-3 py-2 flex-1" />
                                    <input name="drugs[0][duration]" placeholder="Duration" class="border border-gray-300 rounded-md px-3 py-2 flex-1" />
                                </div>
                            </div>
                        </div>
                        <button type="button" class="mt-2 px-4 py-2 bg-gray-700 text-white rounded-md hover:bg-gray-800 transition add-drug">
                            + Add Another Drug
                        </button>
                    </div>

                    {{-- Submit Button --}}
                    <div class="flex justify-end">
                        <button type="submit" class="px-6 py-2 bg-black text-white rounded-md shadow-sm hover:bg-gray-900 transition">
                            Save Record
                        </button>
                    </div>

                </div>
            </form>
        </div>
    </div>
</div>

{{-- Drug Row JS --}}
<script>
document.addEventListener('DOMContentLoaded', function() {
    let index = 1;
    document.querySelector('.add-drug').addEventListener('click', function() {
        const wrapper = document.createElement('div');
        wrapper.classList.add('drug-row', 'flex', 'flex-col', 'space-y-2');

        wrapper.innerHTML = `
        <select name="drugs[${index}][drug_id]" class="border border-gray-300 rounded-md px-3 py-2 w-full">
            <option value="">-- Select drug --</option>
            @foreach (App\Models\Drug::all() as $drug)
                <option value="{{ $drug->id }}">{{ $drug->name }} ({{ $drug->strength }})</option>
            @endforeach
        </select>
        <div class="flex flex-wrap gap-2">
            <input name="drugs[${index}][dosage]" placeholder="Dosage" class="border border-gray-300 rounded-md px-3 py-2 flex-1" />
            <input name="drugs[${index}][frequency]" placeholder="Frequency" class="border border-gray-300 rounded-md px-3 py-2 flex-1" />
            <input name="drugs[${index}][duration]" placeholder="Duration" class="border border-gray-300 rounded-md px-3 py-2 flex-1" />
            <button type="button" class="px-3 py-1 bg-red-600 text-white rounded-md remove-drug hover:bg-red-700 transition">Remove</button>
        </div>
        `;

        document.getElementById('drugs').appendChild(wrapper);

        wrapper.querySelector('.remove-drug').addEventListener('click', () => wrapper.remove());
        index++;
    });
});
</script>

</x-layouts.app>
