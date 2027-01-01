<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ParkingSpot extends Model
{
    use HasFactory;

    protected $fillable = ['parking_zone_id', 'spot_number', 'is_usable'];

    public function parkingZone()
    {
        return $this->belongsTo(ParkingZone::class);
    }
    public function reservations()
    {
        return $this->hasMany(Reservation::class);
    }
}
