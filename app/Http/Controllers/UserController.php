<?php
namespace App\Http\Controllers;

use App\Models\Schedule;

class UserController extends Controller
{
    public function index()
    {
        // Tampilkan halaman utama user
        return view('user.index');
    }

    public function jadwal()
    {
        $jadwal = Schedule::with(['bus', 'routeTrip'])->get();
        $bookings = auth()->user()->bookings()->with('schedule.bus', 'schedule.routeTrip')->get();
        return view('livewire.user.jadwal', compact('jadwal'));
    }
}
