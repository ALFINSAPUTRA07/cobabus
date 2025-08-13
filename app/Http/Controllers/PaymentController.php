<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Payment;
use Illuminate\Support\Facades\Auth;

class PaymentController extends Controller
{
    public function create($booking_id)
    {
        return view('livewire.user.pembayaran', compact('booking_id'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'booking_id' => 'required|exists:bookings,id',
            'metode' => 'required|string',
            'bukti_transfer' => 'required|image|mimes:jpg,png,jpeg|max:2048'
        ]);

        $path = $request->file('bukti_transfer')->store('bukti', 'public');

        Payment::create([
            'booking_id' => $request->booking_id,
            'metode' => $request->metode,
            'jumlah' => $request->jumlah,
            'status' => 'menunggu konfirmasi',
            'bukti_transfer' => $path
        ]);

        return redirect('/status')->with('success', 'Bukti pembayaran berhasil diunggah.');
    }
}

