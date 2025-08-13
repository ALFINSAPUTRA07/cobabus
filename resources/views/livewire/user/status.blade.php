@extends('partials.dashboard') {{-- Ubah sesuai layout utama kamu --}}

@section('content')
<div class="container mt-4">
    <h2>Status Pemesanan Tiket</h2>

    @if($bookings->isEmpty())
        <div class="alert alert-info">
            Kamu sudah memiliki booking tiket bus tapi boong.
        </div>
    @else
        <table class="table table-bordered table-striped mt-3">
            <thead class="table-dark">
                <tr>
                    <th>Kode Booking</th>
                    <th>Rute</th>
                    <th>Bus</th>
                    <th>Jadwal</th>
                    <th>Harga</th>
                    <th>Status Pembayaran</th>
                </tr>
            </thead>
            <tbody>
                @foreach($bookings as $booking)
                    <tr>
                        <td>{{ $booking->id }}</td>
                        <td>
                            {{ $booking->schedule->routeTrip->start_location }} →
                            {{ $booking->schedule->routeTrip->end_location }}
                        </td>
                        <td>{{ $booking->schedule->bus->name }} ({{ $booking->schedule->bus->class }})</td>
                        <td>{{ \Carbon\Carbon::parse($booking->schedule->departure_time)->format('d M Y, H:i') }}</td>
                        <td>Rp {{ number_format($booking->schedule->price, 0, ',', '.') }}</td>
                        <td>
                            @if($booking->payment_status === 'paid')
                                <span class="badge bg-success">Sudah Dibayar</span>
                            @else
                                <span class="badge bg-warning text-dark">Belum Dibayar</span>
                            @endif
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif
</div>
@endsection
