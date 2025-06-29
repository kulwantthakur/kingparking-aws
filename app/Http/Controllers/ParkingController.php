<?php

namespace App\Http\Controllers;

use Helpers;
use Carbon\Carbon;
use App\Models\User;
use App\Models\Coupon;
use App\Traits\Booking;
use App\Traits\Payment;
use App\Models\Location;
use App\Models\Reservation;
use App\Models\Transaction;
use App\Mail\CancelParking;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Validator;
use Mockery\Exception;

class ParkingController extends Controller
{
    use Booking;
    use Payment;

    public function parkingDetail(Request $request)
    {
        Log::info('own location detail page Url: '.url()->full());
        $data['location'] = Location::find($request->location);

        if ($request->has('go_to') && $request->go_to == 'summary') {
            $queryParams = $request->query();
            
            $urlWithQuery = url('reservation/parking') . '?' . http_build_query($queryParams);
            return redirect($urlWithQuery);
        }
        
        return view('reservation.parking-detail', $data);
    }

    public function parkingSummary(Request $request)
    {
        Log::info('own location parking summary page Url: '.url()->full());
        // $from = Carbon::createFromFormat('m-d-Y H:i A', $request->check_in)->format('Y-m-d H:i:s');
        // $to = Carbon::createFromFormat('m-d-Y H:i A', $request->check_out)->format('Y-m-d H:i:s');

        $from = Carbon::createFromFormat('m-d-Y H:i A', $request->check_in)->toDateTimeString();
        $to = Carbon::createFromFormat('m-d-Y H:i A', $request->check_out)->toDateTimeString();

        $daysDifference = Carbon::parse($from)->diffInDays(Carbon::parse($to)) + 1;
        $location = Location::findOrFail($request->location);
        $data['from'] = $from;
        $data['to'] = $to;
        $data['number_of_days'] = $daysDifference;
        $data['spots'] = 1;
        $data['sub_total'] = $daysDifference * $location->price * 1; //1 spot always
        $serviceFee = Helpers::getServiceFee($location->currency_code);
        $data['grand_total'] = (float) $data['sub_total'] + (float) $serviceFee;
        $data['service_fee'] = $serviceFee;
        $data['location'] = $location;
        Session::put('booking', $data);

        return view('reservation.parking-summary', $data);
    }

    public function confirmReservation(Request $request)
    {
        try {
            $res = Session::get('booking');
            $res['card_number'] = $request->card_number;
            Session::put('booking', $res);

            Log::info('confirming reservation : '.url()->full().'for location id: '.$res['location']->id);

            if (app()->isProduction()) {

                if ($request->has('phone') && $this->isBlockedCustomer($request->all())) {
                    return redirect()->back()->withErrors(['error' => 'Failed to process your request!'])->withInput();
                }

                $ipAddress = $request->ip(); // Replace this with the actual IP address you want to check
                $ipDetails = json_decode(file_get_contents("https://ipinfo.io/{$ipAddress}?token=0d0c1779583fc3"), true);

                Log::info('2: User IP address '.$ipAddress);

                if (isset($ipDetails['country']) && ! in_array($ipDetails['country'], ['US', 'CA'])) {
                    return redirect()->back()->withErrors(['error' => 'You are not allowed to process this request!']);
                }

            }

            if (! $request->has('agree')) {
                return redirect()->back()->withErrors(['error' => 'You must agree to the cancellation policy!'])->withInput();
            }

            //customer
            if (Auth::check()) {
                $name = Auth::user()->first_name.' '.Auth::user()->last_name;
                $email = Auth::user()->email;
                $phone = Auth::user()->phone;
                $user_id = Auth::user()->id;
            } else {
                $validator = Validator::make($request->all(), [
                    'name' => 'required',
                    'email' => 'email:rfc,dns',
                    'phone' => ['required'],
                    'zip_code' => 'required',
                    'plate_number' => 'required',
                    'vehicle_model' => 'required',
                    'vehicle_color' => 'required',
                ]);
                if ($validator->fails()) {
                    return redirect()->back()->withErrors($validator)->withInput();
                }
                $name = $request->name;
                $email = $request->email;
                $phone = $request->phone;
                $zip = $request->zip_code;
                $user = User::updateOrCreate([
                    'email' => $request->email,
                ],
                    [
                        'first_name' => $name,
                        'email' => $email,
                        'phone' => $phone,
                        'zip_code' => $zip,
                        'role' => 'guest',
                    ]);
                $user_id = $user->id;
            }

            //save reservation in database
            $reservation = Reservation::create([
                'user_id' => $user_id,
                'location_id' => $res['location']->id,
                'type' => 'parking',
                'reservation_number' => 'RKP',
                'total_price' => $res['grand_total'],
                'spots' => $res['spots'],
                'paid' => '0',
                'paid_usd' => '0',
                'check_in' => $res['from'],
                'check_out' => $res['to'],
                'transaction_id' => '',
                'currency_code' => $res['location']->currency_code,
                'plate_number' => $request->plate_number,
                'vehicle_model' => $request->vehicle_model,
                'vehicle_color' => $request->vehicle_color,
                'service_fee' => $res['service_fee'],
                'sub_total' => $res['sub_total'],
                'number_of_days' => $res['number_of_days'],
            ]);
            //end save

            //create customer profile on authorize.net
            $expiry = $request->expiry_month.'-'.$request->expiry_year;
            $user = User::find($user_id);

            if (! empty($user->customer_profile_id) && ! empty($user->payment_profile_id)) {
                $this->authorizeUpdateCustomerProfile($user, $request->card_number, $expiry, $request->cvc);
            } else {
                $response = $this->authorizeCreateCustomerProfile($user, $request->card_number, $expiry, $request->cvc);

                if (($response != null) && ($response->getMessages()->getResultCode() == 'Ok')) {
                    $paymentProfiles = $response->getCustomerPaymentProfileIdList();
                    $user->customer_profile_id = $response->getCustomerProfileId();
                    $user->payment_profile_id = $paymentProfiles[0];
                    $user->save();
                } else {
                    $errorMessages = $response->getMessages()->getMessage();
                    Session::flash('msg', ['error', $errorMessages[0]->getText()]);

                    return back()->withInput();
                }
            }
            //end customer profile

            //charge customer
            $couponApplied = false;
            if ($request->filled('coupon')) {
                $coupon = Coupon::where('coupon', $request->coupon)
                                ->where('status', false)
                                ->first();

                if ($coupon && (!$coupon->location_id || $coupon->location_id == $res['location']->id)) {
                    $res['grand_total'] -= $coupon->price;
                    $res['coupon'] = $request->coupon;

                    Session::put('booking', $res);
                    $couponApplied = true;
                }
            }


            $convertedAmount = Helpers::convertTo($res['location']->currency_code, $res['grand_total']);

            $transaction_id = 0;
            $charge_response = $this->chargeCustomer($user, $convertedAmount, $reservation->id);
            if (Session::has('transaction_id')) {
                $transaction_id = Session::get('transaction_id');
            }
            if ($charge_response != '') {
                $reservation->setStatus(Reservation::FAILED);
                $data = ['user' => $user, 'msg' => $charge_response, 'location' => $res['location']];
                Mail::to(env('KP_EMAIL'))
                    ->cc($email)
                    ->send(new \App\Mail\PaymentFailed($data));
                Session::flash('msg', ['error', $charge_response]);

                return back()->withInput();
            }

            if ($couponApplied) {
                $coupon->status = true;
                $coupon->reservation_id = $reservation->id;
                $coupon->save();
            }
            //charge customer end

            $reservation_number = 'RKP'.$reservation->id;
            if ($transaction_id != 0 || app()->environment() === 'local') {
                Helpers::generateQRCode($reservation_number);

                Reservation::where('id', $reservation->id)->update(
                    [
                        'reservation_number' => $reservation_number,
                        'total_price' => $res['grand_total'],
                        'paid' => $res['grand_total'],
                        'paid_usd' => $convertedAmount,
                        'transaction_id' => $transaction_id,
                        'email_data' => '',
                        'reservation_data' => json_encode($res),
                    ]
                );

                $reservation->refresh();

                Transaction::create([
                    'reservation_id' => $reservation->id,
                    'transaction_id' => $reservation->transaction_id,
                    'amount' => $reservation->paid_usd,
                    'currency' => $reservation->currency_code,
                ]);

                $emailData = $this->transformConfirmParkingEmailData($reservation, $res['sub_total'], $res['grand_total']);

                Mail::to(env('KP_EMAIL'))
                    ->cc($email)
                    ->send(new \App\Mail\ConfirmParking($emailData));

                Session::forget('transaction_id');
                Session::forget('booking');
                Session::flash('reservation_success', 'Reservation Successful!');
                //return redirect()->route('thankyou')->with(['data' => $data]);
                $data = [];
                $data['email'] = $email;
                $data['phone'] = $phone;
                $data['reservation_number'] = $reservation_number;
                $data['grand_total'] = $res['grand_total'];

                $reservation->setStatus(Reservation::CONFIRMED);

                //reset the coupon so it can be used again by the customer
                if ($request->coupon == "RKP-$5-DISCOUNT") {
                    $coupon->status = false;
                    $coupon->reservation_id = null;
                    $coupon->save();
                }

                return view('reservation/thankyou', $data);

            } else {
                $reservation->setStatus(Reservation::FAILED);
                Log::info('user_id: '.$user_id.', location_id: '.$res['location']->id);
                Session::flash('msg', ['error', 'Payment cannot be processed!']);

                return back()->withInput();
            }
        } catch (\Exception $e) {
            report($e);

            Log::info('Reservation Exception error: '.$e->getMessage().' in file'.$e->getFile().' on Line: '.$e->getLine());

            return back()->withInput();
        }

        return back()->withInput();
    }

    public function updateDateTime(Request $request)
    {
        $from = Carbon::createFromFormat('m-d-Y H:i A', $request->check_in)->format('Y-m-d H:i:s');
        $to = Carbon::createFromFormat('m-d-Y H:i A', $request->check_out)->format('Y-m-d H:i:s');
        $res = Session::get('booking');
        $res['from'] = $from;
        $res['to'] = $to;
        Session::put('booking', $res);

        return redirect(url('reservation/parking').'?'.request()->getQueryString());
    }

    public function cancelReservation($id)
    {
        $id = base64_decode($id);
        $data['res'] = Reservation::with('ownLocation')->where('reservation_number', $id)->first();

        return view('reservation.parking.cancel', $data);
    }

    public function cancel($id)
    {
        $reservation = Reservation::with('ownLocation', 'user')
            ->where('reservation_number', $id)
            ->firstOrFail();

        $card_number = ''; $message = '';
        $location = $reservation->ownLocation;
        $refund_amount = $reservation->paid;

        // Update reservation to canceled status
        $reservation->update(['canceled_at' => Carbon::now(), 'status' => false]);
        $reservation->setStatus(Reservation::CANCELLED);

        $reservation->transactions->each(function ($trans) use (&$card_number, &$message) {
            // Authorize transaction
            $transaction_id = $trans->transaction_id;
            $transactionResponse = $this->authorizeTransactionByID($transaction_id);
            $transaction = $transactionResponse->getTransaction();
            $card_number = $transaction->getPayment()->getCreditCard()->getCardNumber();
            $expiration_date = $transaction->getPayment()->getCreditCard()->getExpirationDate();
            $transactionStatus = $transaction->getTransactionStatus();

            // Handle transaction: Refund if settled, else void
            if ($transactionStatus == 'settledSuccessfully') {
                $response = $this->authorizeRefundTransaction($transaction_id, $trans->amount, $card_number, $expiration_date);
            } else {
                $response = $this->authorizeVoidTransaction($transaction_id);
            }
            $message = $this->processTransactionResponse($response, 'Refund processed successfully');
        });

        // Prepare email data
        $data = [
            'refund_amount' => $refund_amount,
            'reservation' => $reservation,
            'card_number' => $card_number,
        ];

        // Send cancellation email
        Mail::to(env('KP_EMAIL'))
            ->cc($reservation->user->email)
            ->send(new CancelParking($data, $location));

        return collect($message);
    }

    public function manageReservation($id)
    {
        $id = base64_decode($id);
        $data['res'] = Reservation::with('user', 'ownLocation')->where('reservation_number', $id)->first();

        return view('reservation.parking.manage', $data);
    }

    public function availability(Request $request)
    {
        $id = $request->id;
        $res = Reservation::with('user', 'ownLocation', 'coupon')
            ->where('id', $id)
            ->first();
        $location = $res->ownLocation;

        $checkin = $res->check_in;
        //2022-03-15 21:41:00
        $new_checkin = Carbon::createFromFormat('m-d-Y H:i A', $request->check_in_date)->format('Y-m-d H:i:s');
        //03-15-2022 11:33 PM
        $today = date('Y-m-d H:i:s');
        //03-15-2022 06:03 PM
        $refundable = true;
        if ($checkin <= $today) {
            $new_checkin = $checkin;
            $refundable = false;
        }
        $from = $new_checkin;
        $to = Carbon::createFromFormat('m-d-Y H:i a', $request->check_out_date)->format('Y-m-d H:i:s');

        $spots = 1;
        $response = $this->authorizeTransactionByID($res->transaction_id);
        $auth_res = json_decode(json_encode($response->getTransaction()));
        $card_number = $auth_res->payment->creditCard->cardNumber;

        $numberOfDays = Carbon::parse($from)->diffInDays(Carbon::parse($to)) + 1;
        $daysDifference = $numberOfDays - (Carbon::parse($res->check_in)->diffInDays(Carbon::parse($res->check_out)) + 1);
        $sub_total = number_format($numberOfDays * $location->price * $spots, 2);

        $grand_total = (float)$sub_total + (float)Helpers::getServiceFee($location->currency_code);
        if (!is_null($res->coupon)) {
            $grand_total = $grand_total - $res->coupon->price;
            if($numberOfDays < $res->coupon->day) {
                return response()->json(['status' => 0, 'message' => 'Booking days should be equal or greater than coupon days.']);
            }
        }

        $pay_now = number_format($grand_total - (float)$res->paid, 2);

        if ($refundable == false && $pay_now < 0) {
            $pay_now = 0;
        }

        $data = [];
        $data['spots'] = $spots;
        $data['from'] = $from;
        $data['to'] = $to;
        $data['card_number'] = $card_number;
        $data['pay_now'] = $pay_now;
        $data['reserved_for'] = $request->name;
        $data['grand_total'] = number_format($grand_total, 2, '.', '');
        $data['sub_total'] = $sub_total;
        $data['number_of_days'] = $numberOfDays;
        $data['days_difference'] = $daysDifference;
        $data['due_at_location'] = 0;
        $data['subtotal_difference'] = $pay_now;
        $data['refundable'] = $refundable;
        Session::put('booking_update', $data);

        return response()->json(['status' => 1, 'data' => $data]);
    }

    public function update(Request $request)
    {
        try {
            DB::beginTransaction();
            $reservation = Reservation::with('user', 'ownLocation')
                ->where('id', $request->id)->first();
            $location = $reservation->ownLocation;

            $res_data = Session::get('booking_update');
            $paid = $reservation->paid + $res_data['pay_now'];
            $convertedAmount = Helpers::convertTo($location->currency_code, (string) $res_data['pay_now']);

            $array = [];

            if ((float) $res_data['pay_now'] > 0) {
                $response = $this->chargeCustomer($reservation->user, $convertedAmount, $reservation->id);
                $array = ['status_code' => 200, 'text' => $response];
            } elseif ((bool) $res_data['refundable'] == true) {
                $return_amount_usd = Helpers::convertTo($reservation->currency_code, str_replace('-', '', $res_data['pay_now']));
                $tresponse = $this->authorizeTransactionByID($reservation->transaction_id);
                $t_response = json_decode(json_encode($tresponse->getTransaction()));

                $refund = $this->authorizeRefundTransaction($reservation->transaction_id, $return_amount_usd, $t_response->payment->creditCard->cardNumber, $t_response->payment->creditCard->expirationDate);
                $response = json_decode(json_encode($refund));
                $array = ['status_code' => $response->messages->message[0]->code, 'text' => $response->messages->message[0]->text];
            }

            Reservation::where('id', $request->id)->update([
                'total_price' => $paid,
                'check_in' => $res_data['from'],
                'check_out' => $res_data['to'],
                'paid' => $paid,
                'paid_usd' => $convertedAmount + $reservation->paid_usd,
                'number_of_days' => $res_data['number_of_days'],
                'sub_total' => $res_data['sub_total'],
            ]);

            $reservation->refresh();

            Transaction::create([
                'reservation_id' => $reservation->id,
                'transaction_id' => Session::get('transaction_id') ?? $reservation->transaction_id,
                'amount' => $convertedAmount,
                'currency' => $reservation->currency_code,
            ]);

            DB::commit();

            $emailData = $this->transformConfirmParkingEmailData($reservation, $res_data['sub_total'], $res_data['pay_now'], 'update');

            if ((float) $res_data['pay_now'] >= 0) {
                $res_data['pay_now'] = $paid;
            }
            Session::put('booking_update', $res_data);

            Mail::to(env('KP_EMAIL'))
                ->cc($reservation->user->email)
                ->send(new \App\Mail\ConfirmParking($emailData));

            $array['status_code'] = 200;
            $array['message'] = 'Reservation updated successfully!';

            Session::forget('booking_update');

            return $array;
        } catch (Exception $e) {
            DB::rollBack();
            $array['status_code'] = 500;
            $array['message'] = $e->getMessage();
            retport($e);

            return $array;
        }
    }

    public function thankyou()
    {
        return view('reservation/thankyou');
    }
}
