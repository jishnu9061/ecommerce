<x-app-layout>
    <div class="d-flex">
        {{-- Sidebar --}}
        <x-sidebar />

        {{-- Main content --}}
        <div class="flex-grow-1 p-6">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    {{ __("You're logged in!") }}
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
