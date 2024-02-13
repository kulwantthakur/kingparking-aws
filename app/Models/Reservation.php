<?php

namespace App\Models;

use App\Models\Location;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\User;

class Reservation extends Model
{
    use HasFactory;

    protected $guarded=[];

    public function user(){
        return $this->belongsTo(User::class);
    }
    
    public function location(){
        //return $this->belongsTo(Location::class, 'location_id', 'location_id');
        $ownerKey = $this->api_location ?? '1' ? 'location_id' : 'id';
        return $this->belongsTo(Location::class, 'location_id', $ownerKey);
    }

    public function ownLocation(){
        return $this->belongsTo(Location::class, 'location_id', 'id');
    }

    public function coupon()
    {
        return $this->hasOne(Coupon::class);
    }
}
