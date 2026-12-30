<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Reservation extends Model
{
    use HasFactory;

    protected $fillable = ['driver_id', 'parking_spot_id', 'reservation_date'];

    public function driver()
    {
        return $this->belongsTo(Driver::class);
    }
    public function parkingSpot()
    {
        return $this->belongsTo(ParkingSpot::class);
    }
}
