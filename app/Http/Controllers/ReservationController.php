<?php

namespace App\Http\Controllers;

use DB;
use Helpers;
use Carbon\Carbon;
use App\Helper\ApiHelper;
use App\Interfaces\ReservationRepositoryInterface;
use App\Models\Airport;
use App\Models\Coupon;
use App\Models\Location;
use App\Models\Reservation;
use App\Models\User;
use App\Traits\Booking;
use App\Traits\Payment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Validator;

class ReservationController extends Controller
{
    use Booking;
    use Payment;

    protected $repo;

    public function __construct(ReservationRepositoryInterface $reservationRepository)
    {
        $this->repo = $reservationRepository;
    }

    /**
     * reservation listing page
     *
     * @return view
     */
    public function reservation(Request $request)
    {
        Log::info('Index page Url: '.url()->full());
        $airport_id = $request->input('location', 2);
        $spots = $request->input('spots', 1);
        $room = $request->input('room', 1);
        $guests = $request->input('guests', 1);
        $price = $request->input('price', 0);
        $reservation_type = $request->filled('type') ? $request->input('type') : 'parking';

        $cruise = 0;
        if ($request->has('cruise') && $request->cruise !== '') {
            $cruise = $request->cruise;
        }
        $airports = Airport::where('cruise', $cruise)->orderBy('name')->get();
        $airport = Airport::where('id', $airport_id)->first();

        // For date picker to select on load
        $check_in_time = date('H:i', strtotime('+2 hours'));
        $check_out_time = date('H:i', strtotime('+2 hour', strtotime($check_in_time)));

        // Get 'check_in' and 'check_out' from the request with defaults if not provided
        $check_in = $request->input('check_in', date('m-d-Y'));
        $check_out = $request->input('check_out', date('m-d-Y'));

        $from = Helpers::createDateTime($check_in, $check_in_time);
        $to = Helpers::createDateTime($check_out, $check_out_time);

        $data['api_locations'] = [];
        if ($airport->hide_locations == null) {
            $data['api_locations'] = ApiHelper::availableLocations($airport_id, $from, $to, $reservation_type, $spots, $price, $room, $guests);
        }

        $data['locations'] = Location::where('airport_id', $airport->id)
            ->where('cruise', $cruise)
            ->where('sold_out', 0)
            ->where('api_location', 0)
            ->get();

        $data['check_in_time'] = $check_in_time;
        $data['check_out_time'] = $check_out_time;
        $data['airports'] = $airports;
        $data['airport'] = $airport;

        if (isset($data->status_code)) {
            Session::flash('msg', ['error', $data->message]);
            if (! empty($data->errors)) {
                return back()->withErrors($data->errors);
            }
            $data = [];

            return back();
        }

        return view('reservation.index', $data);
    }

    public function reservationDetails(Request $request)
    {
        Log::info('detail page Url: '.url()->full());
        $location_id = $request->location;
        $location = ApiHelper::locationById($location_id);
        $spots = 1;
        $room = $request->room;
        $guests = $request->guests;
        $reservation_type = $request->type;

        if ($reservation_type == 'parking' || $location->checkin_time == null) {
            $from = Carbon::createFromFormat('m-d-Y H:i', $request->check_in)->format('Y-m-d H:i:s');
            $to = Carbon::createFromFormat('m-d-Y H:i', $request->check_out)->format('Y-m-d H:i:s');
        } else {
            $from = Carbon::createFromFormat('m-d-Y H:i', $request->check_in.' '.$location->checkin_time)->format('Y-m-d H:i:s');
            $to = Carbon::createFromFormat('m-d-Y H:i', $request->check_out.' '.$location->checkout_time)->format('Y-m-d H:i:s');
        }

        $res = [];
        $res['location_id'] = $location_id;
        $res['from'] = $from;
        $res['to'] = $to;
        $res['spots'] = $spots;
        $res['type'] = $reservation_type;
        $res['room'] = $room;
        $res['guests'] = $guests;
        Session::put('reservation', $res);
        //divide guest on rooms

        $guest_array = Helpers::guestsArray($room, $guests);
        $types = ApiHelper::locationTypeAndCost($location_id, $from, $to, $reservation_type, $spots, 0, $room, $guests, $guest_array);

        if (isset($types->status_code)) {
            Session::flash('msg', ['error', $types->message]);
            if (! empty($types->errors)) {
                return back()->withErrors($types->errors);
            }
            $types = [];

            return back();
        } elseif ($request->has('go_to') && $request->go_to == 'summary') {
            $types = $types[0];
            $serviceFee = Helpers::getServiceFee($location->currency->code);
            $grand_total = $types->cost->reservation->grand_total + $serviceFee;
            $pay_now = $grand_total - $types->cost->reservation->due_at_location;

            $res['type_name'] = $types->type_name;
            $res['pay_now'] = $pay_now;
            $res['grand_total'] = $grand_total;
            $res['service_fee'] = $serviceFee;
            $res['taxes'] = $types->cost->reservation->tax_total;
            $res['fees'] = $types->cost->reservation->fees_total;
            $res['fees_details'] = $types->cost->reservation->fees;
            $res['due_at_location'] = $types->cost->reservation->due_at_location;
            $res['number_of_days'] = $types->cost->reservation->totals->$reservation_type->number_of_days;
            Session::put('reservation', $res);

            return redirect(url('reservation/summary?type_id='.$types->type_id));
        }
        //reviews
        $reviews = Helpers::getReviews($location_id);

        return view('reservation.detail', compact('location', 'types', 'reviews'));
    }

    public function reservationSummary(Request $request)
    {
        Log::info('summary page Url: '.url()->full());
        if ($request->has('type_id') && Session::has('reservation')) {
            $type_id = $request->type_id;
            $res = Session::get('reservation');
            $res['type_id'] = $type_id;
            Session::put('reservation', $res);
        } elseif (Session::has('reservation') && ! empty(Session::get('reservation')['type_id'])) {
            $type_id = Session::get('reservation')['type_id'];
        } else {
            return redirect('/');
        }
        $res = Session::get('reservation');
        $booking_type = $res['type'];

        $location = ApiHelper::locationById($res['location_id']);
        //divide guest on rooms
        $guest_array = Helpers::guestsArray($res['room'], $res['guests']);
        $allTypes = ApiHelper::locationTypeAndCost($res['location_id'], $res['from'], $res['to'], $booking_type, $res['spots'], 0, $res['room'], $res['guests'], $guest_array);

        //get currently selected location type details
        $types = collect($allTypes)->filter(function ($value, $key) use ($type_id) {
            if ($value->type_id == $type_id) {
                return $value;
            }
        })->values()->toArray();
        $types = $types[0];

        $serviceFee = Helpers::getServiceFee($location->currency->code);
        $grand_total = $types->cost->reservation->grand_total + $serviceFee;
        $pay_now = $grand_total - $types->cost->reservation->due_at_location;

        $res['type_name'] = $types->type_name;
        $res['pay_now'] = $pay_now;
        $res['grand_total'] = $grand_total;
        $res['service_fee'] = $serviceFee;
        $res['taxes'] = $types->cost->reservation->tax_total;
        $res['fees'] = $types->cost->reservation->fees_total;
        $res['fees_details'] = $types->cost->reservation->fees;
        $res['due_at_location'] = $types->cost->reservation->due_at_location;
        $res['number_of_days'] = $types->cost->reservation->totals->$booking_type->number_of_days;

        Session::put('reservation', $res);

        return view('reservation.summary', compact('location', 'types', 'allTypes'));
    }

    public function updateDateTime(Request $request)
    {
        $from = Carbon::createFromFormat('m-d-Y H:i', $request->check_in)->format('Y-m-d H:i:s');
        $to = Carbon::createFromFormat('m-d-Y H:i', $request->check_out)->format('Y-m-d H:i:s');
        $res = Session::get('reservation');
        $res['from'] = $from;
        $res['to'] = $to;
        Session::put('reservation', $res);

        return redirect(url('reservation/summary?type_id='.$request->type_id));
    }

    public function confirmReservation(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required',
            'email' => 'email:rfc,dns',
            'phone' => ['required'],
            'zip_code' => 'required',
            'card_number' => 'required',
            'cvc' => 'required'
        ]);
        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        try {
            //DB::beginTransaction();
            $res = Session::get('reservation');
            $res['card_number'] = $request->card_number;
            Session::put('reservation', $res);

            Log::info('confirming reservation : '.url()->full().'for location id: '.$res['location_id']);

            if (app()->isProduction()) {
                if ($request->has('phone') && $this->isBlockedCustomer($request->all())) {
                    return redirect()->back()->withErrors(['error' => 'Failed to process your request!'])->withInput();
                }

                $ipAddress = $request->ip(); // Replace this with the actual IP address you want to check
                $ipDetails = json_decode(file_get_contents("https://ipinfo.io/{$ipAddress}?token=0d0c1779583fc3"), true);

                Log::info('1: User IP address '.$ipAddress);

                if (! in_array($ipDetails['country'], ['US', 'CA'])) {
                    return redirect()->back()->withErrors(['error' => 'You are not allowed to process this request!']);
                }
            }

            if (! $request->has('agree')) {
                return redirect()->back()->withErrors(['error' => 'You must agree to the cancellation policy!'])->withInput();
            }

            //create reservation
            $data = $this->repo->confirmReservation($request->all());

            //DB::commit();

            return view('reservation/thankyou', $data);

        } catch (\Exception $e) {
            //DB::rollBack();
            Session::flash('msg', ['error', $e->getMessage()]);
            Log::info('Reservation Exception error: '.$e->getMessage().' on Line: '.$e->getLine());

            return back()->withInput();
        }

        return back()->withInput();
    }

//    public function confirmReservation(Request $request)
//    {
//        try {
//            $res = Session::get('reservation');
//            $res['card_number'] = $request->card_number;
//            Session::put('reservation', $res);
//
//            Log::info('confirming reservation : '.url()->full().'for location id: '.$res['location_id']);
//
//            if (app()->isProduction()) {
//                if ($request->has('phone') && $this->isBlockedCustomer($request->all())) {
//                    return redirect()->back()->withErrors(['error' => 'Failed to process your request!'])->withInput();
//                }
//
//                $ipAddress = $request->ip(); // Replace this with the actual IP address you want to check
//                $ipDetails = json_decode(file_get_contents("https://ipinfo.io/{$ipAddress}?token=0d0c1779583fc3"), true);
//
//                Log::info('1: User IP address '.$ipAddress);
//
//                if (! in_array($ipDetails['country'], ['US', 'CA'])) {
//                    return redirect()->back()->withErrors(['error' => 'You are not allowed to process this request!']);
//                }
//            }
//
//            if (! $request->has('agree')) {
//                return redirect()->back()->withErrors(['error' => 'You must agree to the cancellation policy!'])->withInput();
//            }
//            //customer
//            if (Auth::check()) {
//                $name = Auth::user()->first_name.' '.Auth::user()->last_name;
//                $email = Auth::user()->email;
//                $phone = Auth::user()->phone;
//                $user_id = Auth::user()->id;
//            } else {
//                $validator = Validator::make($request->all(), [
//                    'name' => 'required',
//                    'email' => 'email:rfc,dns',
//                    'phone' => ['required'],
//                    'zip_code' => 'required',
//                ]);
//                if ($validator->fails()) {
//                    return redirect()->back()->withErrors($validator)->withInput();
//                }
//                $name = $request->name;
//                $email = $request->email;
//                $phone = $request->phone;
//                $zip = $request->zip_code;
//                $user = User::updateOrCreate([
//                    'email' => $request->email,
//                ],
//                    [
//                        'first_name' => $name,
//                        'email' => $email,
//                        'phone' => $phone,
//                        'zip_code' => $zip,
//                        'role' => 'guest',
//                    ]);
//                $user_id = $user->id;
//            }
//
//            $location = ApiHelper::locationById($res['location_id']);
//
//            //save reservation in database
//            $reservation = Reservation::create([
//                'user_id' => $user_id,
//                'location_id' => $res['location_id'],
//                'type' => $res['type'],
//                'reservation_number' => '',
//                'total_price' => $res['grand_total'],
//                'paid' => '0',
//                'paid_usd' => '0',
//                'check_in' => $res['from'],
//                'check_out' => $res['to'],
//                'transaction_id' => '',
//                'currency_code' => $location->currency->code,
//                'service_fee' => $res['service_fee'],
//            ]);
//            //end save
//
//            //create customer profile on authorize.net
//            $expiry = $request->expiry_month.'-'.$request->expiry_year;
//            $user = User::find($user_id);
//
//            Log::info('User ID : '.$user_id);
//
//            if (! empty($user->customer_profile_id) && ! empty($user->payment_profile_id)) {
//                $customer_profile_id = $user->customer_profile_id;
//                $payment_profile_id = $user->payment_profile_id;
//                $response = $this->authorizeUpdateCustomerProfile($user, $request->card_number, $expiry, $request->cvc);
//                // if (($response != null) && ($response->getMessages()->getResultCode() == "Ok"))
//                // {
//                //     $paymentProfiles = $response->getCustomerPaymentProfileIdList();
//                //     $user->customer_profile_id=$response->getCustomerProfileId();
//                //     $user->payment_profile_id=$paymentProfiles[0];
//                //     $user->save();
//                // }
//            } else {
//                $response = $this->authorizeCreateCustomerProfile($user, $request->card_number, $expiry, $request->cvc);
//                if (($response != null) && ($response->getMessages()->getResultCode() == 'Ok')) {
//                    $paymentProfiles = $response->getCustomerPaymentProfileIdList();
//                    $user->customer_profile_id = $response->getCustomerProfileId();
//                    $user->payment_profile_id = $paymentProfiles[0];
//                    $user->save();
//                    //Log::info('Authorize customer created ID'.$user->id);
//                } else {
//                    $errorMessages = $response->getMessages()->getMessage();
//                    Session::flash('msg', ['error', $errorMessages[0]->getText()]);
//
//                    return back()->withInput();
//                }
//            }
//            //end customer profile
//
//            //charge customer
//            $pay_now = $res['pay_now'];
//            $guests_name = $request->guests_name;
//            if ($location->parking_due_at_location == 0 && $res['type'] == 'parking') {
//                $pay_now = $res['grand_total'];
//            } elseif ($location->room_due_at_location == 0 && $res['type'] == 'room') {
//                $pay_now = $res['grand_total'];
//            }
//
//            //coupon
//            $coupon_applied = 0;
//            if ($request->has('coupon')) {
//                $coupon = Coupon::where('coupon', $request->coupon)->where('status', false)->first();
//                if ($coupon && $coupon->status == 0) {
//                    $pay_now = (float) $pay_now - (float) $res['service_fee'];
//                    $res['pay_now'] = $pay_now;
//                    $res['grand_total'] = (float) $res['grand_total'] - (float) $res['service_fee'];
//
//                    $res['coupon'] = $request->coupon;
//                    Session::put('reservation', $res);
//                    $coupon_applied = 1;
//                }
//            }
//
//            $convertedAmount = Helpers::convertTo($location->currency->code, (string) $pay_now);
//
//            $transaction_id = 0;
//            if (Session::has('transaction_id') && Session::get('transaction_id') != '0') {
//                $transaction_id = Session::get('transaction_id');
//            }
//            // $statement = \DB::select("SHOW TABLE STATUS LIKE 'reservations'");
//            // $nextId = $statement[0]->Auto_increment;
//            $charge_response = $this->chargeCustomer($user, $convertedAmount, $reservation->id);
//            $transaction_id = Session::get('transaction_id');
//            if ($charge_response != '') {
//                $location = Location::where('location_id', $location->id)->first();
//                $data = ['user' => $user, 'msg' => $charge_response, 'location' => $location];
//                Mail::to(env('KP_EMAIL'))
//                    ->cc($email)
//                    ->send(new \App\Mail\PaymentFailed($data));
//                Session::flash('msg', ['error', $charge_response]);
//
//                return back()->withInput();
//            }
//
//            if ($coupon_applied == 1) {
//                $coupon->status = true;
//                $coupon->reservation_id = $reservation->id;
//                $coupon->save();
//            }
//            //charge customer end
//
//            $guests = Helpers::guestsArray($res['room'], $res['guests']);
//            if ($transaction_id != 0) {
//                $data = [
//                    'items' => [
//                        [
//                            'type' => $res['type'],
//                            'from_date' => $res['from'],
//                            'to_date' => $res['to'],
//                            'number_of_spots' => $res['spots'],
//                            'number_of_rooms' => $res['room'],
//                            'guests_in_rooms' => $guests,
//                            'guest_names' => $guests_name,
//                            'type_id' => $res['type_id'],
//                        ],
//                    ],
//                    'location_id' => $res['location_id'],
//                    'reserved_by' => $email,
//                    'reserved_for' => $name,
//                    'email' => $email,
//                    'phone' => $phone,
//                ];
//
//                if ($location->credit_card_required) {
//                    $data['card_number'] = $request->card_number;
//                    $data['cvc'] = $request->cvc;
//                    $data['expiration_month'] = $request->expiry_month;
//                    $data['expiration_year'] = $request->expiry_year;
//                }
//
//                //extra fields
//                foreach ($location->extra_fields as $f) {
//                    $f_name = (string) $f->name;
//                    $f_value = $request->$f_name;
//                    $data += [$f->name => $f_value];
//                }
//
//                $data = ApiHelper::createReservation($data);
//
//                if (isset($data->status_code)) {
//                    Session::flash('msg', ['error', $data->message]);
//                    Log::info('Create Reservation Error: '.$data->message);
//                    if (! empty($data->errors)) {
//                        try {
//                            Log::info('Reservation Errors: '.print_r($data->errors, true));
//                        } catch (\Exception $e) {
//                            Log::info('Reservation Exception: '.$e->getMessage().' on Line: '.$e->getLine());
//                        }
//
//                        return back()->withErrors($data->errors);
//                    }
//
//                    return back()->withInput();
//                }
//
//                if ($data->reservation_number != null) {
//                    Helpers::generateQRCode($data->reservation_number);
//                    $res_type = (string) $res['type'];
//                    $emailData = [
//                        'action' => 'create',
//                        'transaction_id' => $transaction_id,
//                        'reservation_number' => $data->reservation_number,
//                        'sub_total' => $data->total->$res_type->sub_total,
//                        'pay_now' => $pay_now,
//                        'email' => $email,
//                        'name' => $name,
//                        'phone' => $phone,
//                    ];
//
//                    Reservation::where('id', $reservation->id)->update(
//                        [
//                            'reservation_number' => $data->reservation_number,
//                            'total_price' => $res['grand_total'],
//                            'paid' => $pay_now,
//                            'paid_usd' => $convertedAmount,
//                            'transaction_id' => $transaction_id,
//                            'api_data' => json_encode($data),
//                            'email_data' => json_encode($emailData),
//                            'reservation_data' => json_encode($res),
//                        ]
//                    );
//
//                    Mail::to(env('KP_EMAIL'))
//                        ->cc($email)
//                        ->send(new \App\Mail\ConfirmReservation($emailData, $location));
//
//                    Session::forget('transaction_id');
//                    Session::forget('reservation');
//                    Session::flash('reservation_success', 'Reservation Successful!');
//                    //return redirect()->route('thankyou')->with(['data' => $data]);
//                    $reservation_number = $data->reservation_number;
//                    $data = [];
//                    $data['reservation_number'] = $reservation_number;
//                    $data['email'] = $email;
//                    $data['phone'] = $phone;
//                    $data['grand_total'] = $res['grand_total'];
//
//                    return view('reservation/thankyou', $data);
//                } else {
//                    Session::flash('msg', ['error', 'Something went wrong, try again!']);
//
//                    return back()->withInput();
//                }
//            } else {
//                Log::info('transaction_id 0, user_id: '.$user_id.', location_id: '.$res['location_id']);
//                Session::flash('msg', ['error', 'Payment cannot be processed!']);
//
//                return back()->withInput();
//            }
//        } catch (\Exception $e) {
//            //Session::flash('msg', ['error', $e->getMessage()]);
//            Log::info('Reservation Exception error: '.$e->getMessage().' on Line: '.$e->getLine());
//
//            return back()->withInput();
//        }
//
//        return back()->withInput();
//    }

    public function cancel(Request $request, $id)
    {
        $reservation = Reservation::where('reservation_number', $id)->first();
        $location = ApiHelper::locationById($reservation->location_id);
        $res_data = json_decode(ApiHelper::getReservationByID($id));
        $percentage = 0;
        foreach ($location->cancellation_policies as $cp) {
            if ($cp->type == $reservation->type) {
                $percentage = $cp->percentage;
            }
        }

        $refund_amount = $reservation->paid;
        $return_amount_usd = $reservation->paid_usd;
        if ($percentage != 0) {
            $return_amount_usd = $reservation->paid_usd * 100 / $percentage;
            $refund_amount = $reservation->paid * 100 / $percentage;
        }
        $cancel = ApiHelper::cancelReservation($id);
        $array = [];
        if ($cancel->successful()) {
            Reservation::where('reservation_number', $id)
                ->update(['canceled_at' => Carbon::now(), 'status' => false]);

            $response = $this->authorizeTransactionByID($reservation->transaction_id);
            $res = $response->getTransaction();
            $card_number = $res->getPayment()->getCreditCard()->getCardNumber();

            $transactionStatus = $res->getTransactionStatus();
            if ($transactionStatus == 'settledSuccessfully') {
                //refund
                $response = $this->authorizeRefundTransaction($reservation->transaction_id, $return_amount_usd, $card_number,
                    $res->getPayment()->getCreditCard()->getExpirationDate());

                if (($response != null) && ($response->getMessages()->getResultCode() == '1')) {
                    $code = $response->getMessages()->getResultCode();
                    $msg_text = 'Refund processed successfully';
                } else {
                    // Error handling
                    $code = $response->getMessages()->getResultCode();
                    $msg_text = $response->getMessages()->getMessage()[0]->getText();
                }
                $array = ['status_code' => $code, 'text' => $msg_text];
            } else {
                //void
                $response = $this->authorizeVoidTransaction($reservation->transaction_id);
                if (($response != null) && ($response->getMessages()->getResultCode() == '1')) {
                    $code = $response->getMessages()->getResultCode();
                    $msg_text = 'Transaction voided successfully';
                    //return "Transaction voided successfully";
                } else {
                    // Error handling
                    $code = $response->getMessages()->getResultCode();
                    $msg_text = $response->getMessages()->getMessage()[0]->getText();
                }
                $array = ['status_code' => $code, 'text' => $msg_text];
            }

            //if($res->messages->message[0]->code!="E00027"){
            $data = [
                'refund_amount' => $refund_amount,
                'reservation' => $reservation,
                'res_data' => $res_data,
                'card_number' => $card_number,
            ];
            Mail::to(env('KP_EMAIL'))
                ->cc($res_data->history[0]->email)
                ->send(new \App\Mail\CancelReservation($data, $location));
            //}

            //$array=['status_code'=>$res->messages->message[0]->code, 'text'=>$res->messages->message[0]->text];

        } else {
            $cancel = json_decode($cancel);
            $array = ['status_code' => $cancel->status_code, 'text' => $cancel->message];
        }

        return collect($array);
    }

    public function guest()
    {
        Session::put('guest', true);

        return back();
    }

    public function removeGuestMode()
    {
        Session::forget('guest');

        return back();
    }

    public function cancelReservation($id)
    {
        $id = base64_decode($id);
        $data = Reservation::where('reservation_number', $id)->first();

        return view('reservation/cancel', compact('data'));
    }

    public function manageReservation($id)
    {
        $id = base64_decode($id);
        $data['db'] = Reservation::where('reservation_number', $id)->first();
        $data['api'] = json_decode(ApiHelper::getReservationByID($id));

        return view('reservation/manage', compact('data'));
    }

    public function availability(Request $request)
    {
        $id = $request->id;
        $res = Reservation::where('reservation_number', $id)->first();
        $location = ApiHelper::locationById($res->location_id);
        $res_data = json_decode(ApiHelper::getReservationByID($id));

        $dates = $res_data->history[0]->dates[0];
        $booking_type = $dates->type_type;
        $rates = $booking_type.'_rates';
        $rooms = 1;
        if ($dates->type_type == 'room') {
            $rooms = $dates->$rates[0]->number_of_rooms;
        }

        $checkin = $res->check_in;
        //2022-03-15 21:41:00
        $new_checkin = Carbon::createFromFormat('m-d-Y H:i A', $request->check_in)->format('Y-m-d H:i:s');
        //03-15-2022 11:33 PM
        $today = date('Y-m-d H:i:s');
        //03-15-2022 06:03 PM
        $refundable = true;
        if ($checkin <= $today) {
            $new_checkin = $checkin;
            $refundable = false;
        }
        $guest_array = Helpers::guestsArray($rooms, $dates->number_of_guests);
        $from = $new_checkin;
        $to = Carbon::createFromFormat('m-d-Y H:i a', $request->check_out)->format('Y-m-d H:i:s');

        $data['items'][0]['type'] = $dates->type_type;
        $data['items'][0]['from_date'] = $from;
        $data['items'][0]['to_date'] = $to;
        $data['items'][0]['number_of_spots'] = $dates->number_of_units;
        $data['items'][0]['number_of_rooms'] = $rooms;
        $data['items'][0]['guests_in_rooms'] = $dates->number_of_guests;
        $data['items'][0]['guest_names'] = $dates->guest_names;
        $data['items'][0]['type_id'] = $dates->type_id;
        $data['location_id'] = $res->location_id;
        $availability = ApiHelper::checkAvailability($id, $data);

        $response = $this->authorizeTransactionByID($res->transaction_id);
        $auth_res = json_decode(json_encode($response->getTransaction()));
        $card_number = $auth_res->payment->creditCard->cardNumber;

        $result = json_decode(json_encode($availability));
        if (! array_key_exists('errors', (array) $result)) {
            $old = $result->old_reservation->history[0];
            $grand_total = $result->reservation->total_after_cancellation_policy;
            $pay_now = $grand_total - $result->reservation->due_at_location;
            if ($location->parking_due_at_location == 0) {
                $pay_now = $grand_total;
            }

            $paid = $res->paid;
            if (is_null($res->coupon)) {
                $paid = $res->paid - Helpers::getServiceFee($location->currency->code);
            }

            //$paid=$res->paid;
            $pay_now = number_format($pay_now - $paid, 2);
            $tax_total = $result->reservation->tax_total;
            $sub_total = $result->reservation->sub_total;
            $subtotal_difference = number_format($result->reservation->sub_total - $old->subtotal, 2);
            $tax_difference = number_format($result->reservation->tax_total - $old->total_tax, 2);

            $number_of_days = $result->reservation->totals->$booking_type->number_of_days;
            $days_difference = $number_of_days - $res_data->history[0]->dates[0]->$rates[0]->number_of_days;
            $due_at_location = $result->reservation->due_at_location;
        } else {
            $data['availability'] = $availability;

            return $data;
        }
        if ($refundable == false && $pay_now < 0) {
            $pay_now = 0;
            $subtotal_difference = 0;
        }
        $data = [
            'availability' => $availability,
            'type' => $res->type,
            'type_name' => @$old->dates[0]->type_type,
            'spots' => $dates->number_of_units,
            'room' => $rooms,
            'from' => $from,
            'to' => $to,
            'card_number' => $card_number,
            'pay_now' => $pay_now,
            'reserved_for' => $request->name,
            'grand_total' => number_format(($grand_total + Helpers::getServiceFee($location->currency->code)), 2, '.', ''),
            'taxes' => $tax_total,
            'sub_total' => $sub_total,
            'tax_difference' => $tax_difference,
            'number_of_days' => $number_of_days,
            'days_difference' => $days_difference,
            'due_at_location' => $due_at_location,
            'subtotal_difference' => $subtotal_difference,
            'fees_details' => $result->reservation->fees,
            'refundable' => $refundable,
            'service_fee' => $res->service_fee,
        ];
        Session::put('reservation_update', $data);

        return $data;
    }

    public function update(Request $request)
    {
        try {
            DB::beginTransaction();
            $db = Reservation::with('coupon')->where('reservation_number', $request->id)->first();
            $res_data = json_decode(ApiHelper::getReservationByID($request->id));
            $user = User::find($db->user_id);
            $res = Session::get('reservation_update');
            $paid = $db->paid + $res['pay_now'];
            $dates = $res_data->history[0]->dates[0];
            $convertedAmount = Helpers::convertTo($res_data->history[0]->location->currency->code, (string) $res['pay_now']);
            $array = [];

            Log::info('updating reservation: '.$request->id.' paying: '.$res['pay_now']);

            if ((float) $res['pay_now'] > 0) {
                $response = $this->chargeCustomer($user, $convertedAmount, $db->id);
                $array = ['status_code' => 200, 'text' => $response];
            } elseif ((bool) $res['refundable'] == true) {
                $return_amount_usd = Helpers::convertTo($res_data->history[0]->location->currency->code, str_replace('-', '', $res['pay_now']));
                $tresponse = $this->authorizeTransactionByID($db->transaction_id);
                $tResponse = $tresponse->getTransaction();
                $cardNumber = $tResponse->getPayment()->getCreditCard()->getCardNumber();
                //
                $refund = $this->authorizeRefundTransaction($db->transaction_id, $return_amount_usd, $cardNumber, $tResponse->getPayment()->getCreditCard()->getExpirationDate());

                $response = json_decode(json_encode($refund));

                $array = ['status_code' => $response->messages->message[0]->code, 'text' => $response->messages->message[0]->text];
            }

            $item = [
                'type' => $dates->type_type,
                'from_date' => $res['from'],
                'to_date' => $res['to'],
                'number_of_spots' => $dates->number_of_units,
                'number_of_rooms' => $res['room'],
                'guests_in_rooms' => $dates->number_of_guests,
                'guest_names' => $dates->guest_names,
                'type_id' => $dates->type_id,
            ];

            $data = [
                'items' => [$item],
                'location_id' => $db->location_id,
                'reserved_by' => $res_data->reserved_by,
                'reserved_for' => $res['reserved_for'],
                'email' => $user->email,
                'phone' => $user->phone
            ];

            foreach ($res_data->history[0]->extra_fields as $e) {
                $data[$e->name] = $e->value;
            }

            $res_update = ApiHelper::updateReservation($data, $request->id);
            if (! empty($res_update->updated_at)) {
                $array['reservation'] = $res_update;
                Reservation::where('reservation_number', $request->id)->update([
                    'total_price' => $paid,
                    'check_in' => $res['from'],
                    'check_out' => $res['to'],
                    'transaction_id' => $db->transaction_id,
                    'paid' => $paid,
                    'paid_usd' => $convertedAmount + $db->paid_usd,
                ]);

                $emailData = [
                    'action' => 'update',
                    'transaction_id' => $db->transaction_id,
                    'reservation_number' => $db->reservation_number,
                    'sub_total' => $res['sub_total'],
                    'paid' => $paid,
                    'email' => $user->email,
                    'name' => $res['reserved_for'],
                    'phone' => $user->phone,
                    'pay_now' => $res['pay_now'],
                ];

                if ((float) $res['pay_now'] >= 0) {
                    $res['pay_now'] = $paid;
                }
                if ($db->coupon) {
                    $res['coupon'] = $db->coupon->coupon;
                }
                Session::put('reservation_update', $res);

                Mail::to(env('KP_EMAIL'))
                    ->cc($user->email)
                    ->send(new \App\Mail\ConfirmReservation($emailData, $res_data->history[0]->location));

                $array['status_code'] = 200;
                $array['message'] = 'Reservation updated successfully!';
                DB::commit();
                Session::forget('reservation_update');
            }

            return $array;
        } catch (\Exception $e) {
            DB::rollback();
            report($e);
            Log::info('Error in updating reservation: '.$request->id.' Error Msg: '.$e->getMessage().' on Line: '.$e->getLine());
        }
    }

    public function thankyou()
    {
        return view('reservation/thankyou');
    }
}
