<x-app-layout>
    <x-slot name="header">Daftar Kebiasaan</x-slot>

    <div class="max-w-4xl mx-auto mt-6">
        {{-- Tombol Tambah dan Statistik --}}
        <div class="mb-4 flex gap-2">
            <a href="{{ route('habits.create') }}"
               class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-md">
                + Tambah Kebiasaan
            </a>

            {{-- Link ke Statistik --}}
            <a href="{{ route('habits.stats') }}"
               class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded-md">
               📊 Statistik
            </a>
        </div>

        {{-- Form Search + Filter --}}
        <form method="GET" action="{{ route('habits.index') }}"
              class="mb-6 flex flex-wrap gap-3 items-center">
            <input type="text" name="search" placeholder="Cari nama kebiasaan"
                   value="{{ request('search') }}"
                   class="border border-gray-300 rounded-md px-3 py-2" />

            <select name="frequency" class="border border-gray-300 rounded-md px-3 py-2">
                <option value="">-- Semua Frekuensi --</option>
                <option value="Harian" {{ request('frequency') == 'Harian' ? 'selected' : '' }}>Harian</option>
                <option value="Mingguan" {{ request('frequency') == 'Mingguan' ? 'selected' : '' }}>Mingguan</option>
                <option value="Bulanan" {{ request('frequency') == 'Bulanan' ? 'selected' : '' }}>Bulanan</option>
            </select>

            <button type="submit"
                    class="bg-indigo-600 hover:bg-indigo-700 text-white px-4 py-2 rounded-md">
                Cari
            </button>

            {{-- Tombol Reset --}}
            @if(request()->has('search') || request()->has('frequency'))
                <a href="{{ route('habits.index') }}"
                   class="bg-gray-300 hover:bg-gray-400 text-black px-4 py-2 rounded-md">
                    Reset
                </a>
            @endif
        </form>

        {{-- List Habit --}}
        @forelse ($habits as $habit)
            <div class="border p-4 my-4 rounded shadow flex items-start gap-4">
                {{-- Gambar jika ada --}}
                @if ($habit->image)
                    <img src="{{ asset('storage/' . $habit->image) }}"
                         alt="Gambar {{ $habit->name }}"
                         class="w-24 h-24 object-cover rounded-md shadow">
                @endif

                <div class="flex-1">
                    <h3 class="text-lg font-semibold">
                        {{ $habit->name }} <span class="text-sm text-gray-500">({{ $habit->frequency }})</span>
                    </h3>
                    <p class="text-sm text-gray-600 mb-2">{{ $habit->description }}</p>

                    {{-- Tombol Toggle Tracking --}}
                    <form action="{{ route('habit-tracking.toggle', $habit->id) }}" method="POST" class="inline">
                        @csrf
                        <button type="submit" class="px-3 py-1 rounded 
                            {{ $habit->trackings->where('date', now()->toDateString())->count() ? 'bg-green-600 text-white' : 'bg-gray-300 text-black' }}">
                            {{ $habit->trackings->where('date', now()->toDateString())->count() ? '✅ Sudah' : '❌ Belum' }}
                        </button>
                    </form>

                    {{-- Tombol Edit --}}
                    <a href="{{ route('habits.edit', $habit) }}"
                       class="ml-2 text-blue-600 hover:underline">Edit</a>

                    {{-- Tombol Hapus --}}
                    <form action="{{ route('habits.destroy', $habit) }}"
                          method="POST"
                          class="inline ml-2"
                          onsubmit="return confirm('Yakin ingin menghapus?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="text-red-600 hover:underline">Hapus</button>
                    </form>
                </div>
            </div>
        @empty
            <p class="text-gray-500 text-center mt-8">Belum ada kebiasaan yang ditambahkan.</p>
        @endforelse
    </div>
</x-app-layout>
