<?php

namespace App\Helper;

use App\Models\Review;
use Carbon\Carbon;
use DateTime;
use App\Models\Airport;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Response;
use Illuminate\Support\Facades\Cache;
use QrCode;

class Helpers
{
    //start api msg
    public static function sendSuccess($message, $data)
    {
        return Response::json(['status' => 'success', 'message' => $message, 'data' => $data], 200, [], JSON_NUMERIC_CHECK);
    }

    public static function sendError($error_message, $code, $data = null)
    {
        return Response::json(['status' => 'error', 'message' => str_replace('.,', '.', $error_message), 'data' => $data], $code);
    }
    //end api msg

    public static function getStringDate($date, $from_format = 'Y-m-d H:i:s', $to_format = 'd M Y H:i a')
    {
        return Carbon::createFromFormat($from_format, $date)->format($to_format);
    }

    public static function getNumber($from = 1, $to = 1)
    {
        $array = [];
        $i = $from;
        while ($i <= $to) {
            $number = str_pad($i, 2, '0', STR_PAD_LEFT);
            array_push($array, $number);
            $i++;
        }

        return $array;
    }

    //get currency symbol
    public static function getCurrency($code)
    {
        $currency = '$';
        if ($code == 'CAD') {
            $currency = 'C$';
        }

        return $currency;
    }

    public static function getServiceFee($code)
    {
        $usd = 5;
        if ($code == 'CAD') {
            $usd = self::convertTo('USD', 5, 'CAD');
        }

        return $usd;
    }

    public static function convertTo($from, $amount, $to = 'USD')
    {
        // Handle case when amount is 0 directly
        if ($amount == 0) {
            return sprintf('%.2f', 0);
        }
    
        if ($from == 'USD' && $to == 'USD') {
            return sprintf('%.2f', $amount);
        } else {
            $url = 'https://api.exchangeratesapi.io/v1/convert?access_key=2ed4e282240f53a61426fca770c32ad3&from=' . $from . '&to=' . $to . '&amount=' . $amount;
            $response = Http::get($url);
    
            // Check if the response was successful
            if ($response->successful()) {
                $responseData = json_decode($response);
    
                // Check if the response contains the result property
                if (isset($responseData->result)) {
                    return sprintf('%.2f', $responseData->result);
                } else {
                    // Handle the case where the result is not present
                    throw new Exception("Error: Missing 'result' in API response.");
                }
            } else {
                // Handle unsuccessful response
                throw new Exception("Error: API request failed with status " . $response->status());
            }
        }
    }

    public static function generateQRCode($data)
    {
        QrCode::backgroundColor(255, 255, 255)->color(0, 0, 0)
            ->format('png')
        //->merge('siteware/logo.png', 0.3, true)
            ->size(300)
            ->generate($data, public_path('images/qr-codes/'.$data.'.png'));
    }

    public static function guestsArray($rooms, $guests)
    {
        $guest_array = [];
        if ($rooms > 1 && $guests % 2 == 1) {
            $guests_num = $guests - 1;
            $guests_num = $guests_num / $rooms;
            for ($i = 1; $i < $guests; $i++) {
                if ($i == 1) {
                    array_push($guest_array, $guests_num + 1);
                } else {
                    array_push($guest_array, $guests_num);
                }
            }
        } elseif ($rooms > 1 && $guests % 2 == 0) {
            $guests_num = $guests;
            $guests_num = $guests_num / $rooms;
            for ($i = 1; $i <= $guests; $i++) {
                array_push($guest_array, $guests_num);
            }
        } else {
            $guest_array = [1];
        }

        return $guest_array;
    }

    //google review api
    public static function getPlace($placeName)
    {
        $response = Http::get('https://maps.googleapis.com/maps/api/place/findplacefromtext/json?input='.$placeName.'&inputtype=textquery&fields=place_id&key='.env('GOOGLE_PLACES_API_KEY'));

        return $response;
    }

    public static function getPlaceDetails($placeName)
    {
        $place = json_decode(Helpers::getPlace($placeName));
        if (! empty($place->candidates)) {
            $place_id = $place->candidates[0]->place_id;
            $place_details = Http::get('https://maps.googleapis.com/maps/api/place/details/json?place_id='.$place_id.'&fields=name,rating,reviews&key='.env('GOOGLE_PLACES_API_KEY'));

            return $place_details;
        }
    }
    //google review api end

    public static function calculate_distance($lat1, $lon1, $lat2, $lon2, $unit)
    {
        $theta = $lon1 - $lon2;
        $dist = sin(deg2rad($lat1)) * sin(deg2rad($lat2)) + cos(deg2rad($lat1)) * cos(deg2rad($lat2)) * cos(deg2rad($theta));
        $dist = acos($dist);
        $dist = rad2deg($dist);
        $miles = $dist * 60 * 1.1515;
        $unit = strtoupper($unit);

        if ($unit == 'K') {
            return round($miles * 1.609344, 1);
        } elseif ($unit == 'N') {
            return round($miles * 0.8684, 1);
        } else {
            return round($miles, 1);
        }
    }

    public static function getReviews($location_id)
    {
        $reviews = Review::where('location_id', $location_id)
            ->where(function ($q) {
                $q->where('review_text', 'like', '%parking%');
                $q->orWhere('review_text', 'like', '%Parking%');
                $q->orWhere('review_text', 'like', '%PARKING%');
            })
            ->orderByDesc('review_date')->get();

        return $reviews;
    }

    // Common function to create DateTime Start
    public static function formatDate($date)
    {
        return str_replace('/', '-', $date);
        //return Carbon::createFromFormat('m-d-Y', $date)->format('Y-m-d');
    }

    public static function createDateTime($date, $time)
    {
        $date = str_replace('/', '-', $date);

        return Carbon::createFromFormat('m-d-Y H:i', $date.' '.$time)->format('Y-m-d H:i:s');
    }

    public static function formatDateTime($dateTime)
    {
        $dateTime = str_replace('/', '-', $dateTime);

        return Carbon::createFromFormat('m-d-Y H:i A', $dateTime)->format('Y-m-d H:i:s');
    }

    public static function getFormatDateTime($date, $time)
    {
        $date = str_replace('/', '-', $date);

        return Carbon::createFromFormat('m-d-Y H:i A', $date.' '.$time)->format('Y-m-d H:i:s');
    }
    // Common function to create DateTime End

    public static function getAllMonths()
    {
        return [
            'January', 'February', 'March', 'April',
            'May', 'June', 'July', 'August',
            'September', 'October', 'November', 'December',
        ];
    }

    public static function processDate($dateString, $defaultTimeOffset = '+5 hours')
    {
        // Define possible date formats
        $dateFormats = [
            'm/d/Y H:i A',
            'm-d-Y H:i A',
            'd/m/Y H:i A',
            'd-m-Y H:i A',
            'Y-m-d H:i:s',
            'Y-m-d',
        ];

        // Attempt to parse the date with each format
        foreach ($dateFormats as $format) {
            $dateTime = DateTime::createFromFormat($format, $dateString);
            if ($dateTime !== false) {
                // If parsing is successful, return the formatted date and time
                return [
                    'date' => $dateTime->format('m-d-Y'),
                    'time' => $dateTime->format('H:i A'),
                ];
            }
        }

        // If parsing fails, use the current date and default time (current time + 5 hours)
        $now = new DateTime();
        $now->modify($defaultTimeOffset);

        return [
            'date' => $now->format('m-d-Y'),
            'time' => $now->format('H:i A'),
        ];
    }

    public static function getAirports()
    {
        return Cache::remember('airports', now()->addDays(15), function () {
            return Airport::orderBy('name')->get();
        });
    }
}
