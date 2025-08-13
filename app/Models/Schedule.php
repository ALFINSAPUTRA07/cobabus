<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Schedule extends Model
{
    use HasFactory;

    protected $fillable = [
        'bus_id',
        'route_trip_id',
        'tanggal',
        'jam_berangkat',
        'jam_tiba',
        'kursi_tersedia',
    ];

    public function bus()
    {
        return $this->belongsTo(Bus::class);
    }

    public function routeTrip()
    {
        return $this->belongsTo(RouteTrip::class);
    }

    public function bookings()
    {
        return $this->hasMany(Booking::class);
    }
}
