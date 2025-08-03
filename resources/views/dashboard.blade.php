<!-- Menggunakan layout Blade -->
<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <!-- Pesan selamat datang asli -->
                    
                    
                    <!-- Tombol untuk masuk ke kelas habits -->
                    <!-- Gunakan {{ route('habits.index') }} untuk mengarahkan ke halaman yang benar -->
                    <a href="{{ route('habits.index') }}" class="inline-block px-6 py-3 mt-4 text-sm font-semibold text-white bg-indigo-600 rounded-lg shadow-md hover:bg-indigo-700 transition-colors duration-200">
                        Masuk ke Kelas Habits
                    </a>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
