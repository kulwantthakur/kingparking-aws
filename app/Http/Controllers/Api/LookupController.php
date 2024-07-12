<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Repositories\LookupsRepository;
use App\Traits\ApiResponse;

class LookupController extends Controller
{
    use ApiResponse;

    public function __construct(protected LookupsRepository $repository) {}

    //Define any new lookup in this array
    private $lookups = [
        'airports' => 'getAirports',
        'locations' => 'getLocations',
    ];

    //This below function
    //can accept the lookups in get and post requests
    //in get request you can send lookups with comma separated and also you can send filters. Check the below example
    //http://localhost/api/tsf-reporting/get-lookup/trucks,payroll-batches:date_from=|date_to=|statuses=pending@@posted@@invoiced,drivers,settlement-statuses,payroll-batch-statuses
    //And as an array parameters like below
    // {
    //     "trucks": true,
    //     "deduction-types": true,
    //     "payroll-batches": {
    //         "date_from": "2024-03-01",
    //         "date_to": "2024-03-30",
    //         "statuses": []
    //     },
    //     "drivers": {
    //         "status": []
    //     },
    //     "carriers": true,
    //     "deduction-statuses": true,
    //     "driver-statuses": true,
    //     "settlement-statuses": true,
    //     "payroll-batch-statuses": true,
    //     "deduction-categories": true
    // }
    //get the lookups comma separated and then make array and find the lookup function in the above defined lookups array and point that function in the repository
    //Compile the results from the lookup functions in the repository and return that data array to the request

    public function index($lookup = '')
    {

        $data = [];
        try {
            if (empty($lookup)) {
                if (request()->has('lookup')) {
                    $lookup = request()->lookup;
                    $data = $this->getLookupDataFromArray($lookup);
                }
            } else {
                $data = $this->getLookupDataFromString($lookup);
            }

            return $this->responseSuccess('Lookups Data', $data);
        } catch (Exception $e) {
            return $this->responseError($e->getMessage());
        }
    }

    public function getLookupDataFromArray($lookup)
    {
        $data = [];
        if (! empty($lookup)) {
            foreach ($lookup as $key => $value) {
                $data[$key] = [];
                $filters = [];
                $getLookup = true;

                if (is_bool($value)) {
                    if (! $value) {
                        $getLookup = false;
                    }
                } elseif (is_array($value)) {
                    $filters = $value;
                }

                if ($getLookup) {
                    $function = $this->lookups[$key];
                    $data[$key] = $this->repository->$function($filters);
                }
            }
        }

        return $data;
    }

    public function getLookupDataFromString($lookup)
    {
        $data = [];
        if (! empty($lookup)) {
            $extractedLookups = $this->processString($lookup);
            if (count($extractedLookups)) {
                foreach ($extractedLookups as $key => $lookup) {
                    $lookupData = $this->parseLookup($lookup);
                    $lookup = $lookupData['lookup'];
                    $lookupFilters = $lookupData['lookupFilters'];
                    $data[$lookup] = [];
                    if (isset($this->lookups[$lookup])) {
                        $function = $this->lookups[$lookup];
                        $data[$lookup] = $this->repository->$function($lookupFilters);
                    }
                }
            }
        }

        return $data;
    }

    //This function gets comma separated string and return the array of the values
    public function processString($inputString)
    {
        if (strpos($inputString, ',') !== false) {
            return explode(',', $inputString);
        } else {
            return [$inputString];
        }
    }

    public function parseLookup($lookup)
    {

        $returnAble['lookup'] = $lookup;
        $returnAble['lookupFilters'] = [];
        $lookupVarFilters = [];
        if (strpos($lookup, ':') !== false) {
            $parts = explode(':', $lookup);
            $returnAble['lookup'] = $parts[0];
            if (isset($parts[1])) {
                $filters = explode('|', $parts[1]);
                if (count($filters)) {
                    foreach ($filters as $filter) {
                        $filtersData = explode('=', $filter);
                        $value = '';
                        if (isset($filtersData[1])) {
                            $value = $filtersData[1];
                            if (strpos($filtersData[1], '@@') !== false) {
                                $value = explode('@@', $filtersData[1]);
                            }
                        }
                        $lookupVarFilters[$filtersData[0] ?? 'null'] = $value;
                    }
                }
            }

            $returnAble['lookupFilters'] = $lookupVarFilters;
        }

        return $returnAble;
    }
}
