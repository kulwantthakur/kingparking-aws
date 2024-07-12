<?php

namespace App\Repositories;

use App\Models\Airport;
use App\Models\Location;
use Illuminate\Database\Eloquent\Model;

class LookupsRepository
{
    protected Model $model;

    protected $testingLocations = [34, 126, 194, 195, 196];

    public function __construct(Location $model)
    {
        $this->model = $model;
    }

    public function getAirports($filters = [])
    {
        return Airport::select('id', 'name')->get();
    }

    public function getLocations($filters = [])
    {
        return Location::whereNotIn('location_id', $this->testingLocations)
            ->whereNot('id', 3)
            ->select('id', 'name')->get();
    }
}
