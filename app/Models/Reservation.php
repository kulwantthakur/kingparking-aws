<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

use App\Models\User;
use App\Models\Location;

class Reservation extends Model
{
    use HasFactory;

    protected $guarded=[];

    public function user(){
        return $this->belongsTo(User::class);
    }
    
    public function location(){
        return $this->belongsTo(Location::class, 'location_id', 'location_id');
    }

    public function ownLocation(){
        return $this->belongsTo(Location::class, 'location_id', 'id');
    }

}
