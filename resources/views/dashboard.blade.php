<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">

                    <!-- EXISTING TEXT -->
                    <p class="mb-4">
                        {{ __("You're logged in!") }}
                    </p>

                    <!-- 🔥 ADD THIS BUTTON -->
                    <a href="{{ route('notes.index') }}"
                       class="inline-block px-6 py-3 bg-yellow-400 text-black font-bold rounded-lg shadow hover:scale-105 transition">
                        Go to Notes
                    </a>

                </div>
            </div>

        </div>
    </div>
</x-app-layout>