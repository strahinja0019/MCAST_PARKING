<?php

namespace App\Http\Controllers;

use App\Models\ParkingSpot;

class ParkingSpotController extends Controller
{
    function flip_usability($id)
    {
        $parkingSpot = ParkingSpot::find($id);
        $parkingSpot->update(['is_usable' => !$parkingSpot->is_usable]);
        return back()->with('message', 'Spot updated!');
    }
}
