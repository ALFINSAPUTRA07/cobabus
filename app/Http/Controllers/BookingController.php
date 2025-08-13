<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Booking;
use App\Models\Schedule;
use Illuminate\Support\Facades\Auth;

class BookingController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'schedule_id' => 'required|exists:schedules,id',
            'jumlah_kursi' => 'required|integer|min:1'
        ]);

        $schedule = Schedule::findOrFail($request->schedule_id);

        if ($request->jumlah_kursi > $schedule->kursi_tersedia) {
            return back()->with('error', 'Kursi tidak mencukupi.');
        }

        $total_harga = $request->jumlah_kursi * $schedule->routeTrip->harga;

        Booking::create([
            'user_id' => Auth::id(),
            'schedule_id' => $schedule->id,
            'jumlah_kursi' => $request->jumlah_kursi,
            'total_harga' => $total_harga,
            'status' => 'pending'
        ]);

        return redirect('/jadwal')->with('success', 'Pemesanan berhasil, silakan lakukan pembayaran.');
    }
}

