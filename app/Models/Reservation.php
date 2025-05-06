<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Spatie\ModelStatus\Status;
use Illuminate\Database\Eloquent\Builder;

class Reservation extends BaseModel
{
    protected $guarded = [];

    protected $appends = ['location'];

    //model status
    public const CONFIRMED = 'confirmed';

    public const FAILED = 'failed';

    public const CANCELLED = 'cancelled';

    public function user()
    {
        return $this->belongsTo(User::class);
    }

//    public function location()
//    {
//        return $this->belongsTo(Location::class, 'location_id', 'id');
//    }

    public function getLocationAttribute()
    {
        $location = Location::where('id', $this->location_id)->where('api_location', 0)->first();
        if (!$location) {
            return Location::where('location_id', $this->location_id)->first();
        }
        return $location;
    }

    public function ownLocation()
    {
        return $this->belongsTo(Location::class, 'location_id', 'id');
    }

    public function coupon()
    {
        return $this->hasOne(Coupon::class);
    }

    //Scopes
    public function scopeFilterByLocationType($query, $apiLocation)
    {
        return $query->get()->filter(function($reservation) use ($apiLocation) {
            $location = $reservation->location;
            return $location && $location->api_location == $apiLocation;
        });
    }

    public function transactions(): HasMany
    {
        return $this->hasMany(Transaction::class);
    }

    public function scopeFilterByUserLocation(Builder $query, $user, $locationColumn = 'location_id')
    {
        if (!$user->hasRole('super admin')) {
            $userLocationIds = $user->locations()->pluck('id');
            $query->whereIn($locationColumn, $userLocationIds);
        }
        return $query;
    }
}
