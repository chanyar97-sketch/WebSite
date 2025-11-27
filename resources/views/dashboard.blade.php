<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('CyberSecurity Skills Lab') }} => {{ __("You're logged in!") }}
        </h2>
    </x-slot>

    <div class="py-12">
        <img src="{{ asset('img/Dataprotect.png') }}"
                alt="Profile photo 3"
                class="w-40 h-40 rounded-full object-cover border-4 border-white shadow-lg" />
        
            </div>
</x-app-layout>
