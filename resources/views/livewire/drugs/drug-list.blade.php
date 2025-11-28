<x-layouts.app :title="__('Drug List')">

    <div class="max-w-6xl mx-auto mt-6">

        {{-- Header --}}
        <div class="flex items-center justify-between mb-6">
            <h2 class="text-2xl font-bold text-gray-800">Drug List</h2>
            <a href="{{ route('drugs.create') }}"
               class="px-4 py-2 bg-black text-white text-sm font-medium rounded-lg shadow">
                + Add Drug
            </a>
        </div>

        {{-- Card --}}
        <div class="bg-white shadow rounded-lg overflow-hidden">

            {{-- Table --}}
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Name
                        </th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Form
                        </th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Strength
                        </th>
                        <th class="px-6 py-3 text-xs font-medium text-gray-500 uppercase tracking-wider text-right">
                            Actions
                        </th>
                    </tr>
                </thead>

                <tbody class="bg-white divide-y divide-gray-200">
                    @foreach ($drugs as $drug)
                        <tr class="hover:bg-gray-50">
                            <td class="px-6 py-4 text-sm text-gray-700 font-medium">
                                {{ $drug->name }}
                            </td>
                            <td class="px-6 py-4 text-sm text-gray-600">
                                {{ ucfirst($drug->dosage_form) }}
                            </td>
                            <td class="px-6 py-4 text-sm text-gray-600">
                                {{ $drug->strength }}
                            </td>

                            <!-- Actions -->
                            <td class="px-6 py-4 text-right text-sm flex items-center justify-end gap-3">

                                <a href="{{ route('drugs.edit', $drug) }}"
                                   class="px-3 py-1 bg-blue-500 hover:bg-blue-600 text-white rounded-md text-xs shadow">
                                    Edit
                                </a>

                                <form method="POST" action="{{ route('drugs.destroy', $drug) }}">
                                    @csrf
                                    @method('DELETE')
                                    <button
                                        onclick="return confirm('Delete drug?')"
                                        class="px-3 py-1 bg-red-500 hover:bg-red-600 text-white rounded-md text-xs shadow">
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
            {{ $drugs->links('pagination::tailwind') }}
        </div>

    </div>

</x-layouts.app>
