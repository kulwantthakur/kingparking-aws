<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use Spatie\Permission\Traits\HasRoles;
use Illuminate\Database\Eloquent\Builder;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable, HasRoles;

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $guarded = [];

    /**
     * The attributes that should be hidden for arrays.
     *
     * @var array
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $appends = ['full_name'];

    /**
     * The attributes that should be cast to native types.
     *
     * @var array
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
    ];

    public function reservation()
    {
        return $this->hasMany(Reservation::class)
            ->orderBy('id', 'Desc');
    }

    public function getFullNameAttribute()
    {
        return "{$this->first_name} {$this->last_name}";
    }

    public function locations()
    {
        return $this->belongsToMany(Location::class, 'user_locations', 'user_id', 'location_id');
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
