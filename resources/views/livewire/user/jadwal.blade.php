@extends('partials.dashboard')

@section('content')
<div class="container">
    <h3>Daftar Jadwal Bus</h3>
    @foreach($jadwal as $j)
    <div class="card my-2">
        <div class="card-body">
            <h5>{{ $j->bus->nama_bus }} - {{ $j->routeTrip->asal }} → {{ $j->routeTrip->tujuan }}</h5>
            <p>Tanggal: {{ $j->tanggal }} | Jam: {{ $j->jam_berangkat }}  
               Kursi tersedia: {{ $j->kursi_tersedia }} | Harga: Rp {{ number_format($j->routeTrip->harga) }}</p>
            <form action="{{ route('booking.store') }}" method="POST">
                @csrf
                <input type="hidden" name="schedule_id" value="{{ $j->id }}">
                <input type="number" name="jumlah_kursi" min="1" class="form-control" placeholder="Jumlah kursi">
                <button type="submit" class="btn btn-primary mt-2">Pesan</button>
            </form>
        </div>
    </div>
    @endforeach
</div>
@endsection
