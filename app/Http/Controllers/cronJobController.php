<?php

namespace App\Http\Controllers;

use App\Helper\ApiHelper;
use App\Models\Airport;
use App\Models\Coupon;
use App\Models\Location;
use App\Models\Review;
use Illuminate\Support\Str;
use Illuminate\Http\Request;

class cronJobController extends Controller
{
    public function getReviews()
    {
        $locations = Location::all();
        foreach ($locations as $location) {
            $place_details = \Helpers::getPlaceDetails($location->name);
            $response = json_decode($place_details);
            $reviews = @$response->result->reviews;
            if (is_array($reviews) && count($reviews) > 0) {
                foreach ($reviews as $review) {
                    if ($review->rating == 5) {
                        Review::updateOrCreate(
                            [
                                'author_name' => $review->author_name,
                                'review_date_int' => $review->time,
                                'location_id' => $location->location_id,
                            ], [
                                'location_id' => $location->location_id,
                                'author_name' => $review->author_name,
                                'rating' => $review->rating,
                                'review_text' => $review->text,
                                'review_date' => date('Y-m-d H:i:s', $review->time),
                                'overall_rating' => $response->result->rating,
                                'time_description' => $review->relative_time_description,
                                'review_date_int' => $review->time,
                            ]);
                    }
                }
            }
        }

        return ['status' => 1, 'message' => 'Reviews updated successfully!'];
    }

    public function generateAirportSlug()
    {
        $airports = Airport::where('slug', null)->get();
        foreach ($airports as $ap) {
            $name = preg_replace("/\([^)]+\)/", '', $ap->name.' parking');
            $slug = Str::slug($name);
            $ap->slug = $slug;
            $ap->save();
        }
    }

    public function generateLocationSlug()
    {
        $locations = Location::where('slug', null)->get();
        foreach ($locations as $location) {
            $name = preg_replace("/\([^)]+\)/", '', $location->name.' parking');
            $slug = Str::slug($name);
            $location->slug = $slug;
            $location->save();
        }
    }

    public function updateAirportSlug()
    {
        $airports = Airport::all();
        foreach ($airports as $ap) {
            $slug_array = collect(explode('-', $ap->slug));
            if (! $slug_array->contains('parking')) {
                $new_slug = $ap->slug.'-parking';
                $ap->slug = $new_slug;
                $ap->save();
            }
        }

        return 'slug updated successfully!';
    }

    public function coupon(Request $request)
    {
        // Validate incoming request
        $request->validate([
            'limit' => 'required|integer|min:1',
            'price' => 'required|numeric|min:0',
            'location_id' => 'required|integer',
            'day' => 'required|string'
        ]);
    
        $couponData = [];
    
        for ($i = 1; $i <= $request->limit; $i++) {
            $couponData[] = [
                'coupon' => $this->generateRandomString(),
                'price' => $request->price,
                'location_id' => $request->location_id,
                'day' => $request->day,
            ];
        }
    
        // Insert coupons into DB
        Coupon::insert($couponData);
    
        return response()->json([
            'message' => $request->limit . ' coupons generated successfully.'
        ]);
    }

    public function generateRandomString($length = 7)
    {
        $char = $this->getString(3, 'ABCDEFGHIJKLMNOPQRSTUVWXYZ');
        $num = $this->getString(4, '0123456789');

        return $char.$num;
    }

    public function getString($length, $characters)
    {
        $charactersLength = strlen($characters);
        $randomString = '';
        for ($i = 0; $i < $length; $i++) {
            $randomString .= $characters[random_int(0, $charactersLength - 1)];
        }

        return $randomString;
    }

    public function getLatestLocations()
    {
        $locations = ApiHelper::getAllLocations(1);
        $res = json_decode($locations);
        $lastPage = $res->last_page;

        // Loop over each page
        for ($page = 1; $page <= $lastPage; $page++) {
            $data = json_decode(ApiHelper::getAllLocations($page));

            foreach ($data->data as $item) {
                $photo = url('assets/images/logo/logo_blue.jfif');
                if ($item->photos) {
                    $photo = $item->photos[0]->filename;
                }

                $location = Location::withTrashed()->where('location_id', $item->id)->first();
                if (! $location) {
                    Location::create([
                        'location_id' => $item->id,
                        'name' => $item->name,
                        'address' => $item->address,
                        'longitude' => $item->longitude,
                        'latitude' => $item->latitude,
                        'city' => $item->city,
                        'country' => $item->country->name,
                        'image' => $photo,
                        'currency_code' => $item->currency->code,
                    ]);
                } else {
                    $location->api_response = json_encode($item);
                    $location->address = $item->address;
                    $location->longitude = $item->longitude;
                    $location->latitude = $item->latitude;
                    $location->city = $item->city;
                    $location->currency_code = $item->currency->code;
                    $location->save();
                }
            }

        }
    }
}
