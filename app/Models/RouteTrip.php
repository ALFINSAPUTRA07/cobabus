<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RouteTrip extends Model
{
    use HasFactory;

    protected $fillable = [
        'asal',
        'tujuan',
        'harga',
    ];

    public function schedules()
    {
        return $this->hasMany(Schedule::class);
    }
}
