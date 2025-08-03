<?php

namespace App\Http\Controllers;

use App\Models\Habit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Carbon;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;


class HabitController extends Controller
{
    use AuthorizesRequests;

    public function index(Request $request)
    {
        $query = Habit::where('user_id', Auth::id());

        if ($request->filled('search')) {
            $query->where('name', 'like', '%' . $request->search . '%');
        }

        if ($request->filled('frequency')) {
            $query->where('frequency', $request->frequency);
        }

        $habits = $query->latest()->paginate(10);

        return view('habits.index', compact('habits'));
    }

    public function create()
    {
        return view('habits.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'frequency' => 'required|string',
            'description' => 'nullable|string',
            'image' => 'nullable|image|max:2048', // maks 2MB
        ]);

        $data = $request->only('name', 'description', 'frequency');
        $data['user_id'] = Auth::id();

        // Upload gambar jika ada
        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('habit_images', 'public');
        }

        Habit::create($data);

        return redirect()->route('habits.index')->with('success', 'Kebiasaan berhasil ditambahkan.');
    }

    public function show(Habit $habit)
    {
        $this->authorize('view', $habit);
        return view('habits.show', compact('habit'));
    }

    public function edit(Habit $habit)
    {
        $this->authorize('update', $habit);
        return view('habits.edit', compact('habit'));
    }

    public function update(Request $request, Habit $habit)
    {
        $this->authorize('update', $habit);

        $request->validate([
            'name' => 'required|string|max:255',
            'frequency' => 'required|string',
            'description' => 'nullable|string',
            'image' => 'nullable|image|max:2048',
        ]);

        $data = $request->only('name', 'description', 'frequency');

        // Upload gambar baru jika ada
        if ($request->hasFile('image')) {
            // Hapus gambar lama jika ada
            if ($habit->image && Storage::disk('public')->exists($habit->image)) {
                Storage::disk('public')->delete($habit->image);
            }

            $data['image'] = $request->file('image')->store('habit_images', 'public');
        }

        $habit->update($data);

        return redirect()->route('habits.index')->with('success', 'Kebiasaan berhasil diperbarui.');
    }

    public function destroy(Habit $habit)
    {
        $this->authorize('delete', $habit);

        // Hapus gambar jika ada dan file-nya ada di storage
        if ($habit->image && Storage::disk('public')->exists($habit->image)) {
            Storage::disk('public')->delete($habit->image);
        }

        $habit->delete();

        return redirect()->route('habits.index')->with('success', 'Kebiasaan dihapus.');
    }

   public function stats(Request $request)
{
    $user = Auth::user();

    $start = $request->input('start_date') ?? now()->subDays(6)->toDateString();
    $end = $request->input('end_date') ?? now()->toDateString();

    $habits = $user->habits()->with(['trackings' => function ($query) use ($start, $end) {
        $query->whereBetween('date', [$start, $end]);
    }])->get();

    $chartData = [];
    $weeklyData = [];

    foreach ($habits as $habit) {
        // Harian
        $dailyCount = $habit->trackings
            ->groupBy('date')
            ->map(fn($day) => count($day));

        // Mingguan: hitung jumlah total dalam minggu ke-X
        $weeklyCount = $habit->trackings
            ->groupBy(function ($tracking) {
                return Carbon::parse($tracking->date)->format('Y-W'); // Tahun-Minggu
            })
            ->map(fn($group) => count($group));

        $chartData[] = [
            'name' => $habit->name,
            'data' => $dailyCount,
        ];

        $weeklyData[] = [
            'name' => $habit->name,
            'data' => $weeklyCount,
        ];
    }

    return view('habits.stats', compact('chartData', 'weeklyData', 'start', 'end'));
}


}
