<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

use App\Models\Reservation;

class Location extends Model
{
    use HasFactory;
    
    protected $guarded=[];

    public static function getLocations($cruise=0){
        return Location::select('locations.*')->where('cruise', $cruise)->groupBy('city')->get();
    }

    public function reservation(){
        return $this->hasOne(Reservation::class, 'location_id', 'location_id');
    }
}
