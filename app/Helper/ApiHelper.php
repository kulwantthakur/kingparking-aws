<?php

namespace App\Helper;

use App\Models\Airport;
use App\Models\Location;
use App\Models\SiteSetting;
use Carbon\Carbon;
use Cookie;
use Illuminate\Support\Facades\Http;

class ApiHelper
{
    public static function getToken()
    {
        $ss = SiteSetting::where('api_token_name', 'reservation_lab_token')->first();
        if (! empty($ss->api_token) && $ss->api_token_expiry > now()->format('Y-m-d H:i')) {
            $token = $ss->api_token;
        } else {
            if (app()->environment() === 'local') {
                $res_lab_key = env('RESERVATION_LAB_KEY_TEST');
            } else {
                $res_lab_key = env('RESERVATION_LAB_KEY');
            }
            $response = Http::post('https://api.reservationslab.com/v1/authenticate', [
                'key' => $res_lab_key,
                'domain' => env('RESERVATION_LAB_DOMAIN'),
                'send_from' => 'kingparking',
            ]);

            $token = $response->object()->token;
            $ss->api_token = $token;
            $ss->api_token_expiry = Carbon::now()->addMinutes(58);
            $ss->save();
        }

        return $token;

        //old code
        // if(Cookie::has('api_token')){
        //     $token=Cookie::get('api_token');
        // }else{
        //     if(app()->environment()=="local")
        //         $res_lab_key=env('RESERVATION_LAB_KEY_TEST');
        //     else
        //         $res_lab_key=env('RESERVATION_LAB_KEY');
        //     $response = Http::post('https://api.reservationslab.com/v1/authenticate', [
        //         'key' => $res_lab_key,
        //         'domain' => env('RESERVATION_LAB_DOMAIN')
        //     ]);

        //     $token=$response->object()->token;
        //     Cookie::queue('api_token', $token, 50);
        // }
        // return $token;
    }

    public static function callAPI($url, $method = 'get', $data = null)
    {
        $response = Http::withToken(ApiHelper::getToken())->$method($url, $data);

        return $response;
    }

    public static function allLocations()
    {
        $response = ApiHelper::callAPI('https://api.reservationslab.com/v1/locations?page=1');
        $res = json_decode($response);

        return $res->data;
    }

    public static function getAllLocations($page)
    {
        $response = ApiHelper::callAPI('https://api.reservationslab.com/v1/locations?page='.$page);

        return $response;
    }

    public static function locationById($id)
    {
        $response = ApiHelper::callAPI('https://api.reservationslab.com/v1/locations/'.$id);

        return json_decode($response);
    }

    public static function searchLocations($airport_id)
    {
        // $lat=41.5048158;
        // $lng=-73.9695832;
        $airport = Airport::where('id', $airport_id)->first();
        $lat = $airport->lat;
        $lng = $airport->lng;
        $response = ApiHelper::callAPI('https://api.reservationslab.com/v1/locations/search?lat='.$lat.'&lng='.$lng);

        return json_decode($response);
    }

    public static function getCost($data)
    {
        $response = ApiHelper::callAPI('https://api.reservationslab.com/v1/cost', 'post', $data);

        return $response;
    }

    public static function getType($location_id, $type = 'both')
    {
        $response = ApiHelper::callAPI('https://api.reservationslab.com/v1/locations/'.$location_id.'/types?reservation_type='.$type.'');

        return json_decode($response);
    }

    public static function createReservation($data)
    {
        $response = ApiHelper::callAPI('https://api.reservationslab.com/v1/reservations', 'post', $data);

        return json_decode($response);
    }

    public static function updateReservation($data, $id)
    {
        $response = ApiHelper::callAPI('https://api.reservationslab.com/v1/reservations/'.$id, 'put', $data);

        return json_decode($response);
    }

    public static function checkAvailability($id, $data)
    {
        $response = ApiHelper::callAPI('https://api.reservationslab.com/v1/cost/'.$id, 'post', $data);

        return json_decode($response);
    }

    public static function cancelReservation($id)
    {
        $response = ApiHelper::callAPI('https://api.reservationslab.com/v1/reservations/'.$id.'/cancel', 'put');

        return $response;
    }

    public static function getReservationByID($id)
    {
        $response = ApiHelper::callAPI('https://api.reservationslab.com/v1/reservations/'.$id);

        return $response;
    }

    public static function availableLocations($airport_id, $from, $to, $type, $spots = 1, $price_limit = 0, $rooms = 1, $guests = 1)
    {
        //divide guest on rooms
        $guest_array = Helpers::guestsArray($rooms, $guests);
        $test_locations = [34, 126, 194, 195, 196];
        $own_locations = [97, 117, 189, 102, 115, 45, 242];
        //fixed commission locations
        $flat_commission_locations = [218, 50, 59, 203, 201, 200, 199, 147, 239, 276];
        //hide locations
        $hide_locations = [77, 75, 279];
        // Merge arrays into one
        $hideLocations = array_merge($test_locations, $own_locations, $flat_commission_locations, $hide_locations);

        $data = [];
        $locations = Location::where('airport_id', $airport_id)->orderBy('location_id', 'desc')->get();
        foreach ($locations as $location) {
            $location = json_decode($location->api_response);

            //skip own, fixed commission and testing locations
            if (! $location || (in_array($location->id, $hideLocations) && app()->environment() === 'production')) {
                continue;
            }
            //get type
            $types = ApiHelper::getType($location->id, $type);

            if (! empty($types->$type)) {
                $type_id = $types->$type[0]->id;
                $type_name = $types->$type[0]->name;
            }

            //get price
            if (! empty($type_id)) {
                $get_cost = ['items' => [['type' => $type, 'from_date' => $from, 'to_date' => $to, 'number_of_spots' => $spots, 'number_of_rooms' => $rooms, 'guests_in_rooms' => $guest_array, 'type_id' => $type_id]], 'location_id' => $location->id];
                $cost = ApiHelper::getCost($get_cost);
                if ($cost->successful()) {
                    $cost = json_decode($cost);
                    $sold_out = (string) $type.'_sold_out';

                    if (! empty($cost->rates) && $cost->reservation->$sold_out == false) {
                        //if($price_limit==0 || ($price > $price_limit[0] && $price < $price_limit[1])){
                        $array = ['location' => $location, 'type_name' => $type_name, 'type_id' => $type_id, 'cost' => $cost];
                        array_unshift($data, $array);
                        //}
                    } else {
                        $array = ['location' => $location, 'type_name' => $type_name, 'type_id' => $type_id, 'cost' => $cost];
                        array_push($data, $array);
                    }
                }
            } else {
                $array = ['location' => $location, 'type_name' => 'Not available', 'type_id' => 0, 'cost' => []];
                array_push($data, $array);
            }
        }

        return json_decode(json_encode($data));
    }

    //    public static function availableLocations($airport_id, $from, $to, $type, $spots=1, $price_limit=0, $rooms=1, $guests=1){
    //        $list=ApiHelper::searchLocations($airport_id);
    //        $data=[];
    //        if($price_limit !=0){
    //            $price_limit=explode(",", $price_limit);
    //        }
    //
    //        $list_arr=(array)$list;
    //        if(!array_key_exists('data', $list_arr)){
    //            //divide guest on rooms
    //            $guest_array=Helpers::guestsArray($rooms, $guests);
    //            $test_locations=[34, 126, 194, 195, 196];
    //            $own_locations=[97, 117, 189, 102, 115, 45, 242];
    //            //fixed commission locations
    //            $flat_commission_locations = [218, 50 , 59 , 203, 201, 200, 199, 147, 239, 276];
    //            //hide locations
    //            $hide_locations = [77, 279];
    //            // Merge arrays into one
    //            $hideLocations = array_merge($test_locations, $own_locations, $flat_commission_locations, $hide_locations);
    //
    //            foreach($list as $l){
    //                //skip own, fixed commission and testing locations
    //                if((in_array($l->id, $hideLocations) && app()->environment()==="production")){
    //                    continue;
    //                }
    //                //get type
    //                $types=ApiHelper::getType($l->id, $type);
    //                if(!empty($types->$type)){
    //                    $type_id=$types->$type[0]->id;
    //                    $type_name=$types->$type[0]->name;
    //                }
    //
    //                //get price
    //                if(!empty($type_id)){
    //                    $get_cost = array('items' =>[array("type"=>$type, "from_date"=> $from, "to_date"=> $to, "number_of_spots"=> $spots, "number_of_rooms"=> $rooms, 'guests_in_rooms'=>$guest_array, "type_id"=>$type_id)], 'location_id'=>$l->id);
    //                    $cost=ApiHelper::getCost($get_cost);
    //                    if($cost->successful()){
    //                        $cost=json_decode($cost);
    //                        $sold_out=(string)$type."_sold_out";
    //
    //                        if(!empty($cost->rates) && $cost->reservation->$sold_out==false){
    //                            if($price_limit==0 || ($price > $price_limit[0] && $price < $price_limit[1])){
    //                                $array=['location'=>$l, 'type_name'=>$type_name, 'type_id'=>$type_id, 'cost'=>$cost];
    //                                array_unshift($data, $array);
    //                            }
    //                        }else{
    //                            $array=['location'=>$l, 'type_name'=>$type_name, 'type_id'=>$type_id, 'cost'=>$cost];
    //                                array_push($data, $array);
    //                        }
    //                    }
    //                    // else{
    //                    //     return json_decode($cost);
    //                    // }
    //                }else{
    //                    $array=['location'=>$l, 'type_name'=>"Not available", 'type_id'=>0, 'cost'=>[]];
    //                    array_push($data, $array);
    //                }
    //            }//end for loop
    //        }
    //        return json_decode(json_encode($data));
    //    }

    public static function locationTypeAndCost($id, $from, $to, $location_type = 'both', $spots = 1, $type_id = 0, $rooms = 1, $guests = 1, $guest_array = [])
    {
        $data = [];
        $types = ApiHelper::getType($id, $location_type);
        foreach ($types->$location_type as $type) {
            $get_cost = ['items' => [['type' => $location_type, 'from_date' => $from, 'to_date' => $to, 'number_of_spots' => $spots, 'number_of_rooms' => $rooms, 'guests_in_rooms' => $guest_array, 'type_id' => $type->id]], 'location_id' => $id];
            $cost = ApiHelper::getCost($get_cost);
            if ($cost->successful()) {
                $cost = json_decode($cost);
                $price = $cost->rates[0]->price;
                $array = ['type_id' => $type->id, 'type_name' => $type->name, 'price' => $price, 'cost' => $cost];
                $data[] = $array;
                //                if($type_id==0){
                //                    array_push($data, $array);
                //                }else if($type_id==$type->id){
                //                    array_push($data, $array);
                //                }
            } else {
                return json_decode($cost);
            }
        }

        return json_decode(json_encode($data));
    }

    //Bundle
    public static function availableBundleLocations($airport_id, $from, $to, $type, $spots = 1, $price_limit = 0, $rooms = 1, $guests = 1)
    {
        $list = ApiHelper::searchLocations($airport_id);
        $data = [];
        if ($price_limit != 0) {
            $price_limit = explode(',', $price_limit);
        }

        $list_arr = (array) $list;
        if (! array_key_exists('data', $list_arr)) {
            //divide guest on rooms
            $guest_array = Helpers::guestsArray($rooms, $guests);
            foreach ($list as $l) {
                //get type
                $types = ApiHelper::getType($l->id, $type);

                if (! empty($types->bundle)) {
                    $type_id = $types->bundle[0]->id;
                    $type_name = $types->bundle[0]->name;
                }

                //get price
                if (! empty($type_id)) {
                    $get_cost = [
                        'location_id' => $l->id,
                        'bundle_id' => $type_id,
                        'items' => [
                            [
                                'type' => 'parking',
                                'from_date' => $from,
                                'to_date' => $to,
                                'number_of_spots' => $spots,
                            ],
                            [
                                'type' => 'room',
                                'from_date' => $from,
                                'to_date' => $to,
                                'number_of_rooms' => $rooms,
                                'guests_in_rooms' => $guest_array,
                            ],
                        ],
                    ];
                    $cost = ApiHelper::getCost($get_cost);
                    if ($cost->successful()) {
                        $cost = json_decode($cost);
                        if (! empty($cost->rates) && $cost->reservation->sold_out == false) {
                            if ($price_limit == 0 || ($price > $price_limit[0] && $price < $price_limit[1])) {
                                $array = ['location' => $l, 'type_name' => $type_name, 'cost' => $cost];
                                array_push($data, $array);
                            }
                        } else {
                            $array = ['location' => $l, 'type_name' => $type_name, 'cost' => $cost];
                            array_push($data, $array);
                        }
                    }
                    // else{
                    //     return json_decode($cost);
                    // }
                }
            }
        }

        return json_decode(json_encode($data));
    }

    public static function locationBundleTypeAndCost($id, $from, $to, $location_type = 'both', $spots = 1, $type_id = 0, $rooms = 1, $guests = 1)
    {
        $data = [];
        $types = ApiHelper::getType($id, $location_type);
        //divide guest on rooms
        $guest_array = Helpers::guestsArray($rooms, $guests);
        foreach ($types->bundle as $type) {
            $get_cost = [
                'location_id' => $id,
                'bundle_id' => $type->id,
                'items' => [
                    [
                        'type' => 'parking',
                        'from_date' => $from,
                        'to_date' => $to,
                        'number_of_spots' => $spots,
                    ],
                    [
                        'type' => 'room',
                        'from_date' => $from,
                        'to_date' => $to,
                        'number_of_rooms' => $rooms,
                        'guests_in_rooms' => $guest_array,
                    ],
                ],
            ];

            $cost = ApiHelper::getCost($get_cost);
            if ($cost->successful()) {
                $cost = json_decode($cost);
                $price = $cost->rates[0]->price;
                $array = ['type_id' => $type->id, 'type_name' => $type->name, 'price' => $price, 'cost' => $cost];
                if ($type_id == 0) {
                    array_push($data, $array);
                } elseif ($type_id == $type->id) {
                    array_push($data, $array);
                }
            } else {
                return json_decode($cost);
            }
        }

        return json_decode(json_encode($data));
    }
    //Bundle end
}
