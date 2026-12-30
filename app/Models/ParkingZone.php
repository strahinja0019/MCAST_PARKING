<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ParkingZone extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'location_address', 'total_spots', 'is_covered'];

    public function parkingSpots()
    {
        return $this->hasMany(ParkingSpot::class);
    }
}
