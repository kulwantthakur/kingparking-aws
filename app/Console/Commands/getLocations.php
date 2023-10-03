<?php

namespace App\Console\Commands;

use DB;
use App\Helper\ApiHelper;
use App\Models\Location;
use Illuminate\Console\Command;

class getLocations extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'get:locations';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Get latest locations from Reservation lab API';

    /**
     * Create a new command instance.
     *
     * @return void
     */
    public function __construct()
    {
        parent::__construct();
    }

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {        
        // // The base URL of the API
        // $baseUrl = 'http://api.reservationslab.com/api/v1/locations?page=';
        // // Start with the first page
        // $page = 1;
        // do {
        //     // Make an HTTP request to the API for the current page
        //     $response = Http::get($baseUrl . $page);
        //     // Handle the data on the current page
        //     $data = $response->json();
        //     $page++;
        //     // Check if there is a next page
        // } while ($data['next'] !== null);

        $locations=ApiHelper::allLocations();
        foreach($locations as $loc){
            $photo=url('assets/images/logo/logo_blue.jfif');
            if($loc->photos){
                $photo=$loc->photos[0]->filename;
            }
            $location=Location::where('location_id', $loc->id)->first();
            if(!$location){
                Location::create([
                    'location_id'=>$loc->id,
                    'name'=>$loc->name,
                    'address'=>$loc->address,
                    'longitude'=>$loc->longitude,
                    'latitude'=>$loc->latitude,
                    'city'=>$loc->city,
                    'country'=>$loc->country->name,
                    'image'=>$photo
                ]);
            }
        }
        DB::statement('UPDATE locations l
               SET l.display_name = l.name WHERE l.display_name is null');
        $this->info('Locations updated successfully!');
    }
}
