<?php

namespace App\Models;

use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;

class Location extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected $fillables = [
        'location_id',
        'name',
        'address',
        'country',
        'city',
        'phone_number',
        'state',
        'fax_number',
        'timezone',
        'address',
        'postal_code',
        'specific_direction',
        'checkin_time',
        'trip_advisor_id',
        'front_desk_officer',
        'description',
        'special_condition',
        'shuttle_info_summary',
        'is_booking_excluded',
        'from_time_1',
        'to_time_1',
        'frequency_1',
        'from_time_2',
        'to_time_2',
        'frequency_2',
        'comment',
        'coordinates_name',
        'api_location',
        'airport_id',
        'price',
    ];

    protected $guarded = [];

    public static function getLocations($cruise = 0)
    {
        return Location::select('locations.*')->where('cruise', $cruise)->groupBy('city')->get();
    }

    public function reservation()
    {
        return $this->hasOne(Reservation::class, 'location_id', 'location_id');
    }

    public function airport()
    {
        return $this->belongsTo(Airport::class);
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
