<?php

namespace App\Http\Controllers;

use Helpers;
use Carbon\Carbon;
use App\Models\User;
use App\Models\Review;
use App\Traits\Payment;
use App\Traits\Booking;
use App\Models\Airport;
use App\Models\Location;
use App\Models\Coupon;
use App\Models\Reservation;
use App\Helper\ApiHelper;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Validator;

class ParkingController extends Controller
{
    use Payment;
    use Booking;

    public function parkingDetail(Request $request)
    {
        Log::info('own location detail page Url: '.url()->full());
        $data['location']=Location::find($request->location);
        return view('reservation.parking-detail', $data);
    }
    
    public function parkingSummary(Request $request){
        Log::info('own location parking summary page Url: '.url()->full());
        $from=Carbon::createFromFormat('m-d-Y H:i', $request->check_in)->format('Y-m-d H:i:s');
        $to=Carbon::createFromFormat('m-d-Y H:i', $request->check_out)->format('Y-m-d H:i:s');
        $daysDifference = Carbon::parse($from)->diffInDays(Carbon::parse($to)) + 1;
        $location=Location::find($request->location);
        $data['from']=$from;
        $data['to']=$to;
        $data['number_of_days']=$daysDifference;
        $data['sub_total']=$daysDifference * $location->price * $request->spots;
        $data['grand_total']= (float)$data['sub_total'] + Helpers::getServiceFee("USD");
        $data['location']=$location;
        Session::put('booking', $data);

        return view('reservation.parking-summary', $data);
    }


    public function confirmReservation(Request $request){
        try {
             $res=Session::get('booking');
            $res['card_number']=$request->card_number;
            Session::put('booking', $res);

            Log::info('confirming reservation : '.url()->full().'for location id: '.$res['location']->id);
            
            //customer
            if(Auth::check()){
                $name=Auth::user()->first_name.' '.Auth::user()->last_name;
                $email=Auth::user()->email;
                $phone=Auth::user()->phone;
                $user_id=Auth::user()->id;
            }else{
                $validator = Validator::make($request->all(), [
                    'name'=>'required',
                    'email'=>'email:rfc,dns',
                    'phone'=>['required'],
                    'zip_code'=>'required'
                ]);
                if ($validator->fails()) {
                    return redirect()->back()->withErrors($validator)->withInput();
                }
                $name=$request->name;
                $email=$request->email;
                $phone=$request->phone;
                $zip=$request->zip_code;
                $user=User::updateOrCreate([
                    'email'=>$request->email
                ],
                [
                    'first_name'=>$name,
                    'email'=>$email,
                    'phone'=>$phone,
                    'zip_code'=>$zip,
                    'role'=>"guest"
                ]);
                $user_id=$user->id;
            }

            //save reservation in database
            $reservation=Reservation::create([
                'user_id'=>$user_id,
                'location_id'=>$res['location']->id,
                'type'=>'parking',
                'reservation_number'=>'RKP',
                'total_price'=>$res['grand_total'],
                'paid'=>'0',
                'paid_usd'=>'0',
                'check_in'=>$res['from'],
                'check_out'=>$res['to'],
                'transaction_id'=>'',
                'currency_code'=>'USD'
            ]);
            //end save

            //create customer profile on authorize.net
            $expiry=$request->expiry_month.'-'.$request->expiry_year;
            $user=User::find($user_id);
            
            Log::info('User ID : '.$user_id);

            if(!empty($user->customer_profile_id) && !empty($user->payment_profile_id)){
                $customer_profile_id=$user->customer_profile_id;
                $payment_profile_id=$user->payment_profile_id;
                $response=$this->authorizeUpdateCustomerProfile($user, $request->card_number, $expiry, $request->cvc);
            }else{
                $response=$this->authorizeCreateCustomerProfile($user, $request->card_number, $expiry, $request->cvc);
                if (($response != null) && ($response->getMessages()->getResultCode() == "Ok")) {
                    $paymentProfiles = $response->getCustomerPaymentProfileIdList();
                    $user->customer_profile_id=$response->getCustomerProfileId();
                    $user->payment_profile_id=$paymentProfiles[0];
                    $user->save();
                } else {
                    $errorMessages = $response->getMessages()->getMessage();
                    Session::flash('msg', ['error', $errorMessages[0]->getText()]);
                    return back()->withInput();
                }
            }
            //end customer profile


            //charge customer
            $pay_now=$res['grand_total'];

            //coupon
            $coupon_applied=0;
            if($request->has('coupon')){
                $coupon=Coupon::where('coupon', $request->coupon)->where('status', false)->first();
                if($coupon && $coupon->status==0){
                    $pay_now = $pay_now - 5;
                    $res['pay_now']=$pay_now;
                    $res['grand_total'] = $res['grand_total'] - 5;
                    $res['coupon']=$request->coupon;
                    $res['coupon_applied']=1;
                    Session::put('booking', $res);
                    $coupon_applied=1;
                }
            }
            
            $usd_amount=Helpers::convertTo('USD', (string)$pay_now);
           
            $transaction_id=0;
            if(Session::has('transaction_id')){
                $transaction_id=Session::get('transaction_id');
            }{
                $charge_response=$this->chargeCustomer($user, $usd_amount, $reservation->id);
                $transaction_id=Session::get('transaction_id');
                if($charge_response!=""){
                    $data=['user'=>$user, 'msg'=>$charge_response];
                    Mail::to(env('KP_EMAIL'))
                    ->cc($email)
                    ->send(new \App\Mail\PaymentFailed($data));
                    Session::flash('msg', ['error', $charge_response]);
                    return back()->withInput();
                }
            }

            if($coupon_applied==1){
                $coupon->status= true;
                $coupon->reservation_id = $reservation->id;
                $coupon->save();
            }
            //charge customer end
            
            $reservation_number="RKP".$reservation->id;
            if($transaction_id !=0){
                Helpers::generateQRCode($reservation_number);
                $res_type='parking';

                $emailData = [
                    'action'=>'create',
                    'transaction_id'=>$transaction_id,
                    'reservation_number'=>$reservation_number,
                    'sub_total'=>$res['sub_total'],
                    'pay_now'=>$pay_now,
                    'email'=>$email,
                    'name'=>$name,
                    'phone'=>$phone
                ];

                Reservation::where('id', $reservation->id)->update(
                        [
                            'reservation_number' => $reservation_number,
                            'total_price'=> $res['grand_total'],
                            'paid' => $pay_now,
                            'paid_usd' => $usd_amount,
                            'transaction_id' => $transaction_id,
                            'email_data' => json_encode($emailData),
                            'reservation_data' => json_encode($res)
                        ]
                );

                Mail::to(env('KP_EMAIL'))
                ->cc($email)
                ->send(new \App\Mail\ConfirmParking($emailData, $res['location']));

                Session::forget('transaction_id');
                Session::forget('booking');
                Session::flash('reservation_success', 'Reservation Successful!');
                //return redirect()->route('thankyou')->with(['data' => $data]);
                $data['reservation_number'] = $reservation_number;
                return view('reservation/thankyou', collect($data));
                
            }else{
                Log::info('user_id: '.$user_id.'location_id: '.$res['location']->id);
                Session::flash('msg', ['error', 'Payment cannot be processed!']);
                return back()->withInput();
            }
        } catch (\Exception $e) {
            Log::info('Reservation Exception error: '.$e->getMessage()." in file".$e->getFile().' on Line: '.$e->getLine());
            return back()->withInput();
        }
        return back()->withInput();
    }

    public function updateDateTime(Request $request){
        $from=Carbon::createFromFormat('m-d-Y H:i', $request->check_in)->format('Y-m-d H:i:s');
        $to=Carbon::createFromFormat('m-d-Y H:i', $request->check_out)->format('Y-m-d H:i:s');
        $res=Session::get('booking');
        $res['from']=$from;
        $res['to']=$to;
        Session::put('booking', $res);
        return redirect(url('reservation/parking')."?".request()->getQueryString());
    }

    public function cancelReservation($id){
        $id=base64_decode($id);
        $data['res']=Reservation::with('ownLocation')->where('reservation_number', $id)->first();
        return view('reservation.parking.cancel', $data);
    }


    public function cancel(Request $request, $id){
        $array=[];
        $reservation=Reservation::with('ownLocation', 'user')->where('reservation_number', $id)->first();
        $location=$reservation->ownLocation;

        $refund_amount=$reservation->paid;
        $return_amount_usd=$reservation->paid_usd;    
    
        $reservation->update(['canceled_at'=>Carbon::now(), 'status'=>false]);

        $response=$this->authorizeTransactionByID($reservation->transaction_id);
        $res=json_decode(json_encode($response->getTransaction()));
        $card_number=$res->payment->creditCard->cardNumber;
        $response=$this->authorizeRefundTransaction($reservation->transaction_id, $return_amount_usd, $card_number, $res->payment->creditCard->expirationDate);
        $res=json_decode(json_encode($response));

        $data = [
            'refund_amount'=>$refund_amount,
            'reservation'=>$reservation,
            // 'res_data'=>$res_data,
            'card_number'=>$card_number
        ];
        
        Mail::to(env('KP_EMAIL'))
        ->cc($reservation->user->email)
        ->send(new \App\Mail\CancelParking($data, $location));


        $array=['status_code'=>$res->messages->message[0]->code, 'text'=>$res->messages->message[0]->text];

        return collect($array);
    }

}
