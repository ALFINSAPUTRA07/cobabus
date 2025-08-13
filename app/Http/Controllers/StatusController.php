<?php
namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;

class StatusController extends Controller
{
    /**
     * Menampilkan status booking user yang sedang login.
     */
    public function index()
    {
        // Ambil semua booking milik user yang login, beserta relasi schedule & bus
        $bookings = Auth::user()
            ->bookings()
            ->with(['schedule.bus', 'schedule.routeTrip'])
            ->get();

        return view('livewire.user.status', compact('bookings'));
    }
}

