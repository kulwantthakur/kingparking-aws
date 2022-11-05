<?php

namespace App\Http\Controllers;

use Mail;
use Auth;
use Session;
use Helpers;
use Carbon\Carbon;
use App\Traits\Payment;
use App\Models\Airport;
use App\Models\Location;
use App\Models\Reservation;
use App\Helper\ApiHelper;
use Illuminate\Http\Request;

class BundleController extends Controller
{
    use Payment;
    public function reservation(Request $request)
    {
        $airpot_id=$request->location;
        $spots=$request->spots;
        $room=$request->room;
        $guests=$request->guests;
        $price=$request->price;
        $reservation_type=$request->type;

         $cruise=0;
        if($request->has('cruise')){
            $cruise=$request->cruise;
        }
        $airports=Airport::where('cruise', $cruise)->get();
        //$date=explode(" - ", $request->check_in_out);

        $from=Carbon::createFromFormat('m-d-Y H:i a', $request->check_in)->format('Y-m-d H:i:s');
        $to=Carbon::createFromFormat('m-d-Y H:i a', $request->check_out)->format('Y-m-d H:i:s');

        $data=ApiHelper::availableBundleLocations($airpot_id, $from, $to, $reservation_type, $spots, $price, $room, $guests);
        if(isset($data->status_code)){
            Session::flash('msg', ['error', $data->message]);
            if(!empty($data->errors)){
                return back()->withErrors($data->errors);
            }
            $data=[];
            return back();
        }
        return view('bundle.index', compact('airports', 'data'));
    }

    public function reservationDetails(Request $request)
    {
        $location_id=$request->location;
        $location=ApiHelper::locationById($location_id);
        $spots=$request->spots;
        $room=$request->room;
        $guests=$request->guests;
        $reservation_type=$request->type;

        //$date=explode(" - ", $request->check_in_out);
        $from=Carbon::createFromFormat('m-d-Y H:i a', $request->check_in)->format('Y-m-d H:i:s');
        $to=Carbon::createFromFormat('m-d-Y H:i a', $request->check_out)->format('Y-m-d H:i:s');
        
        $res=[];
        $res['location_id']=$location_id;
        $res['from']=$from;
        $res['to']=$to;
        $res['spots']=$spots;
        $res['type']=$reservation_type;
        $res['room']=$room;
        $res['guests']=$guests;
        Session::put('reservation', $res);
        $types=ApiHelper::locationBundleTypeAndCost($location_id, $from, $to, $reservation_type, $spots, 0, $room, $guests);

        return view('bundle.detail', compact('location', 'types'));
    }

    public function reservationSummary(Request $request)
    {
        if($request->has('type_id') && Session::has('reservation')){
            $type_id=$request->type_id;
            $res=Session::get('reservation');
            $res['type_id']=$type_id;
            Session::put('reservation', $res);
        }else if(Session::has('reservation') && !empty(Session::get('reservation')['type_id'])){
            $type_id=Session::get('reservation')['type_id'];
        }else{
            return redirect('/');
        }
        $res=Session::get('reservation');

        $location=ApiHelper::locationById($res['location_id']);
        $types=ApiHelper::locationBundleTypeAndCost($res['location_id'], $res['from'], $res['to'], $res['type'], $res['spots'], $type_id, $res['room'], $res['guests']);
        $types=$types[0];

        $service_fee=Helpers::getServiceFee($location->currency->code);
        $grand_total=($types->cost->reservation->grand_total) + $service_fee;
        $pay_now=$grand_total - $types->cost->reservation->due_at_location;
        
        $res['type_name']=$types->type_name;
        $res['pay_now']=$pay_now;
        $res['grand_total']=$grand_total;
        $res['taxes']=$types->cost->reservation->tax_total;
        $res['fees']=$types->cost->reservation->fees_total;
        $res['fees_details']=$types->cost->reservation->fees;
        $res['number_of_parking_days']=$types->cost->reservation->bundle->number_of_parking_days;
        $res['number_of_room_days']=$types->cost->reservation->bundle->number_of_room_days;

        Session::put('reservation', $res);
        return view('bundle.summary', compact('location', 'types'));
    }

    public function confirmReservation(Request $request){
        $res=Session::get('reservation');
        $res['cvc']=$request->cvc;
        Session::put('reservation', $res);
        $pay_now=$res['pay_now'];
        $guests_name=$request->guests_name;

        $location=ApiHelper::locationById($res['location_id']);
        if($location->parking_due_at_location==0 && $res['type']=="parking"){
            $pay_now=$res['grand_total'];
        }else if($location->room_due_at_location==0 && $res['type']=="room"){
            $pay_now=$res['grand_total'];
        }
        
        $usd_amount=Helpers::convertTo($location->currency->code, (string)$pay_now);
        
        $transaction_id=0;
        if(Session::has('transaction_id')){
            $transaction_id=Session::get('transaction_id');
        }{
            $payment=$this->authorizeChargeCard($request->card_number, $request->expiry_month, $request->expiry_year, $usd_amount);
            if ($payment != null)
            {
                $tresponse = $payment->getTransactionResponse();
               
                if (($tresponse != null) && ($tresponse->getResponseCode()=="1"))
                {
                    //echo "Charge Credit Card AUTH CODE : " . $tresponse->getAuthCode() . "\n";
                    $transaction_id= $tresponse->getTransId();
                    Session::put('transaction_id', $transaction_id);
                }
                else
                {
                    Session::flash('msg', ['error', 'Charge Credit Card ERROR']);
                    return back();
                }
            }
            else
            {
                Session::flash('msg', ['error', 'Charge Credit Card Null response returned']);
                return back();
            }
        }
        
        $guests=Helpers::guestsArray($res['room'], $res['guests']);

        if($transaction_id !=0){
            $data = array(
            'items' =>[
                array(
                    'type'=>$res['type'],
                    'from_date'=>$res['from'], 
                    'to_date'=> $res['to'], 
                    'number_of_spots'=> $res['spots'],
                    'number_of_rooms'=>$res['room'],
                    'guests_in_rooms'=>$guests,
                    'guest_names'=> $guests_name,
                    'type_id'=>$res['type_id']
                )
            ], 
            'location_id'=>$res['location_id'], 
            'reserved_by'=>Auth::user()->email, 
            'reserved_for'=>Auth::user()->first_name.' '.Auth::user()->last_name,
            'email'=>Auth::user()->email, 
            'phone'=>Auth::user()->phone);

            if($location->credit_card_required){
                $data['card_number']=$request->card_number; 
                $data['cvc']=$request->cvc;
                $data['expiration_month']=$request->expiry_month;
                $data['expiration_year']=$request->expiry_year;
            }

            //extra fields
            foreach($location->extra_fields as $f){
                $f_name=(string)$f->name;
                $f_value=$request->$f_name;
                $data += [$f->name => $f_value];
            }

            $data=ApiHelper::createReservation($data);
            if(isset($data->status_code)){
                Session::flash('msg', ['error', $data->message]);
                if(!empty($data->errors)){
                    return back()->withErrors($data->errors);
                }
                return back();
            } 

            if($data->reservation_number !=null){
                    Reservation::create([
                        'user_id'=>Auth::user()->id,
                        'location_id'=>$res['location_id'],
                        'type'=>$res['type'],
                        'reservation_number'=>$data->reservation_number,
                        'total_price'=>$res['grand_total'],
                        'paid'=>$pay_now,
                        'paid_usd'=>$usd_amount,
                        'check_in'=>$res['from'],
                        'check_out'=>$res['to'],
                        'transaction_id'=>$transaction_id,
                        'currency_code'=>$location->currency->code
                    ]);
                    
                    Helpers::generateQRCode($data->reservation_number);
                    $res_type=(string)$res['type'];
                     $emailData = [
                        'transaction_id'=>$transaction_id,
                        'reservation_number'=>$data->reservation_number,
                        'sub_total'=>$data->total->$res_type->sub_total,
                        'paid'=>$pay_now,
                    ];

                    Mail::to(Auth::user()->email)
                    ->cc([env('KP_EMAIL')])
                    ->send(new \App\Mail\ConfirmReservation($emailData, $location));

                    // Mail::to(Auth::user()->email)
                    // ->cc([env('KP_EMAIL')])
                    // ->send(new \App\Mail\ReservationMail($emailData, $location));

                    //Session::flash('msg', ['success', 'Reservation Successfull!']);
                    Session::forget('transaction_id');
                    Session::forget('reservation');
                    Session::flash('reservation_success', 'Reservation Successfull!');
                    return redirect('profile');
            }else{
                Session::flash('msg', ['error', 'Something went wrong, try again!']);
                return back();
            }
        }
        return back();
    }
}
