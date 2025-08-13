@extends('partials.dashboard')

@section('content')
<div class="container">
    <h3>Pembayaran</h3>
    <form action="{{ route('pembayaran.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <input type="hidden" name="booking_id" value="{{ $booking_id }}">
        <div class="mb-3">
            <label>Metode Pembayaran</label>
            <input type="text" name="metode" class="form-control">
        </div>
        <div class="mb-3">
            <label>Jumlah</label>
            <input type="number" name="jumlah" class="form-control">
        </div>
        <div class="mb-3">
            <label>Bukti Transfer</label>
            <input type="file" name="bukti_transfer" class="form-control">
        </div>
        <button type="submit" class="btn btn-success">Kirim</button>
    </form>
</div>
@endsection
