<x-app-layout>
    <x-slot name="header">Tambah Kebiasaan</x-slot>

    <div class="max-w-xl mx-auto mt-6">
        @if ($errors->any())
            <div class="bg-red-100 text-red-700 p-3 rounded mb-4">
                <ul class="list-disc ml-5">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        {{-- Formulir Tambah Kebiasaan --}}
        <form method="POST" action="{{ route('habits.store') }}" 
              class="space-y-4" 
              enctype="multipart/form-data" 
              novalidate>
            @csrf

            <div>
                <label for="name" class="block text-sm font-medium">Nama Kebiasaan</label>
                <input type="text" name="name" id="name" required maxlength="255"
                    value="{{ old('name') }}"
                    class="w-full border-gray-300 rounded-md shadow-sm focus:ring focus:ring-indigo-200">
                @error('name')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="description" class="block text-sm font-medium">Deskripsi</label>
                <textarea name="description" id="description" rows="3" maxlength="1000"
                    class="w-full border-gray-300 rounded-md shadow-sm focus:ring focus:ring-indigo-200">{{ old('description') }}</textarea>
                @error('description')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="frequency" class="block text-sm font-medium">Frekuensi</label>
                <select name="frequency" id="frequency" required
                    class="w-full border-gray-300 rounded-md shadow-sm focus:ring focus:ring-indigo-200">
                    <option value="">-- Pilih --</option>
                    <option value="Harian" {{ old('frequency') == 'Harian' ? 'selected' : '' }}>Harian</option>
                    <option value="Mingguan" {{ old('frequency') == 'Mingguan' ? 'selected' : '' }}>Mingguan</option>
                    <option value="Bulanan" {{ old('frequency') == 'Bulanan' ? 'selected' : '' }}>Bulanan</option>
                </select>
                @error('frequency')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="image" class="block text-sm font-medium">Gambar (opsional)</label>
                <input type="file" name="image" id="image" accept="image/*"
                    class="w-full border-gray-300 rounded-md shadow-sm focus:ring focus:ring-indigo-200">
                @error('image')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
                <p class="text-sm text-gray-500 mt-1">Format: jpg, png. Maks 2MB.</p>
            </div>

            <div class="pt-4">
                <button type="submit"
                    class="bg-indigo-600 hover:bg-indigo-700 text-white px-4 py-2 rounded-md">
                    Simpan
                </button>
                <a href="{{ route('habits.index') }}"
                    class="ml-3 text-sm text-gray-600 hover:underline">Batal</a>
            </div>
        </form>
    </div>
</x-app-layout>
