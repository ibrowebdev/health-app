<x-layouts.app :title="__('Dashboard')">
    <div class="flex h-full w-full flex-1 flex-col gap-4 rounded-xl">
        <div class="grid auto-rows-min gap-4 md:grid-cols-3">
            <div
                class="flex flex-col justify-center items-center relative aspect-video overflow-hidden rounded-xl border border-neutral-200 dark:border-neutral-700 bg-gray-200">
                <h3 class="text-lg font-semibold">Total Patients</h3>
                <p class="text-4xl font-bold mt-3">{{ $totalPatients }}</p>

            </div>
            <div
                class="flex flex-col justify-center items-center relative aspect-video overflow-hidden rounded-xl border border-neutral-200 dark:border-neutral-700 bg-gray-200">
                <h3 class="text-lg font-semibold">Total Drugs In Stock</h3>
                <p class="text-4xl font-bold mt-3">{{ $drugsCount }}</p>
            </div>
            <div
                class="flex flex-col justify-center items-center relative aspect-video overflow-hidden rounded-xl border border-neutral-200 dark:border-neutral-700 bg-gray-200">
                <h3 class="text-lg font-semibold">Total Doctors</h3>
                <p class="text-4xl font-bold mt-3">{{ $doctors->count() }}</p>
            </div>

        </div>
        <div
            class="relative h-full flex-1 overflow-hidden rounded-xl border border-neutral-200 dark:border-neutral-700">
            <x-placeholder-pattern class="absolute inset-0 size-full stroke-gray-900/20 dark:stroke-neutral-100/20" />
        </div>
    </div>
</x-layouts.app>
