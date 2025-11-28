<x-layouts.app :title="__('Patient Form')">

<div class="max-w-3xl mx-auto mt-8 px-4">

    {{-- Card --}}
    <div class="bg-white shadow-sm rounded-lg border border-gray-200 overflow-hidden">
        
        {{-- Header --}}
        <div class="bg-gray-50 px-6 py-4 border-b">
            <h2 class="text-xl font-semibold text-gray-800">
                {{ isset($patient) ? 'Edit Patient' : 'Create New Patient' }}
            </h2>
        </div>

        {{-- Form --}}
        <div class="px-6 py-6">
            <form method="POST" action="{{ isset($patient) ? route('patients.update', $patient) : route('patients.store') }}">
                @csrf
                @if(isset($patient))
                    @method('PUT')
                @endif

                <div class="space-y-6">

                    {{-- Full Name --}}
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Full Name</label>
                        <input type="text"
                               name="name"
                               placeholder="Enter patient's full name"
                               value="{{ old('name', $patient->name ?? '') }}"
                               class="w-full border border-gray-300 rounded-md px-4 py-3 text-gray-700 focus:ring-black focus:border-black @error('name') border-red-500 @enderror">
                        @error('name')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Email --}}
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Email Address</label>
                        <input type="email"
                               name="email"
                               placeholder="example@mail.com"
                               value="{{ old('email', $patient->email ?? '') }}"
                               class="w-full border border-gray-300 rounded-md px-4 py-3 text-gray-700 focus:ring-black focus:border-black @error('email') border-red-500 @enderror">
                        @error('email')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Phone --}}
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Phone Number</label>
                        <input type="text"
                               name="phone"
                               placeholder="e.g. +234 801 234 5678"
                               value="{{ old('phone', $patient->phone ?? '') }}"
                               class="w-full border border-gray-300 rounded-md px-4 py-3 text-gray-700 focus:ring-black focus:border-black @error('phone') border-red-500 @enderror">
                        @error('phone')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Assigned Doctor --}}
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Assign a Doctor</label>
                        <select name="assigned_doctor_id"
                                class="w-full border border-gray-300 rounded-md px-4 py-3 text-gray-700 focus:ring-black focus:border-black @error('assigned_doctor_id') border-red-500 @enderror">
                            <option value="">— Select Doctor —</option>
                            @foreach ($doctors as $doc)
                                <option value="{{ $doc->id }}"
                                    {{ old('assigned_doctor_id', $patient->assigned_doctor_id ?? '') == $doc->id ? 'selected' : '' }}>
                                    Dr. {{ $doc->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('assigned_doctor_id')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                </div>

                {{-- Submit Button --}}
                <div class="mt-6 flex justify-end">
                    <button type="submit"
                            class="px-6 py-2 bg-black hover:bg-gray-900 text-white font-medium rounded-md shadow-sm transition">
                        {{ isset($patient) ? 'Save Changes' : 'Create Patient' }}
                    </button>
                </div>

            </form>
        </div>

    </div>
</div>

</x-layouts.app>
