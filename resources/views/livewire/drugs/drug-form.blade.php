<x-layouts.app :title="__('Add Drug')">

<div class="max-w-3xl mx-auto mt-6">

    {{-- Card --}}
    <div class="bg-white shadow-sm rounded-lg overflow-hidden">
        <div class="bg-gray-50 px-6 py-4 border-b">
            <h2 class="text-xl font-semibold text-gray-800">
                {{ isset($drug) ? 'Edit Drug' : 'Create New Drug' }}
            </h2>
        </div>

        <div class="px-6 py-6">
            <form method="POST" action="{{ isset($drug) ? route('drugs.update', $drug) : route('drugs.store') }}">
                @csrf
                @if(isset($drug))
                    @method('PUT')
                @endif

                {{-- Name --}}
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Name</label>
                    <input type="text"
                           name="name"
                           placeholder="Enter drug name"
                           value="{{ old('name', $drug->name ?? '') }}"
                           class="w-full border border-gray-300 rounded-md px-4 py-3 focus:ring-indigo-500 focus:border-indigo-500 text-gray-700 @error('name') border-red-500 @enderror">
                    @error('name')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Dosage Form --}}
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Dosage Form</label>
                    <input type="text"
                           name="dosage_form"
                           placeholder="e.g. tablet, capsule, syrup"
                           value="{{ old('dosage_form', $drug->dosage_form ?? '') }}"
                           class="w-full border border-gray-300 rounded-md px-4 py-3 focus:ring-indigo-500 focus:border-indigo-500 text-gray-700 @error('dosage_form') border-red-500 @enderror">
                    @error('dosage_form')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Strength --}}
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Strength</label>
                    <input type="text"
                           name="strength"
                           placeholder="e.g. 500mg, 1g"
                           value="{{ old('strength', $drug->strength ?? '') }}"
                           class="w-full border border-gray-300 rounded-md px-4 py-3 focus:ring-indigo-500 focus:border-indigo-500 text-gray-700 @error('strength') border-red-500 @enderror">
                    @error('strength')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Description --}}
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Description</label>
                    <textarea name="description"
                              rows="4"
                              placeholder="Optional description"
                              class="w-full border border-gray-300 rounded-md px-4 py-3 focus:ring-indigo-500 focus:border-indigo-500 text-gray-700 @error('description') border-red-500 @enderror">{{ old('description', $drug->description ?? '') }}</textarea>
                    @error('description')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Submit Button --}}
                <div class="mt-6 flex justify-end">
                    <button type="submit"
                            class="px-6 py-2 bg-black hover:bg-black text-white font-medium rounded-md">
                        {{ isset($drug) ? 'Update Drug' : 'Create Drug' }}
                    </button>
                </div>

            </form>
        </div>
    </div>

</div>

</x-layouts.app>
