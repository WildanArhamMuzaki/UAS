<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Habit;
use App\Models\HabitTracking;
use Illuminate\Support\Facades\Auth;

class HabitTrackingController extends Controller
{
    public function toggle(Request $request, Habit $habit)
    {
        // Pastikan habit milik user saat ini
        if ($habit->user_id !== Auth::id()) {
            abort(403);
        }

        $date = now()->toDateString();

        $tracking = HabitTracking::where('habit_id', $habit->id)
            ->where('user_id', Auth::id())
            ->where('date', $date)
            ->first();

        if ($tracking) {
            // Jika sudah ada, hapus (uncheck)
            $tracking->delete();
        } else {
            // Jika belum ada, buat baru (check)
            HabitTracking::create([
                'habit_id' => $habit->id,
                'user_id' => Auth::id(),
                'date' => $date,
            ]);
        }

        return redirect()->back()->with('success', 'Status kebiasaan hari ini diperbarui.');
    }
}
