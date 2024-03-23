<?php
namespace App\Traits;

use App\Models\Reservation;
use Log;
use Session;
use App\Models\User;
use net\authorize\api\contract\v1 as AnetAPI;
use net\authorize\api\controller as AnetController;
use App\Constants\Constant;
use Illuminate\Support\Str;

trait Booking{

    public function chargeCustomer(User $user, $usd_amount, $nextId){
        $response=$this->authorizeChargeCustomerProfile($user->customer_profile_id, $user->payment_profile_id, $usd_amount, $nextId);
        $ErrorMsg="";
        if ($response != null)
        {
            $tresponse = $response->getTransactionResponse();
          if($response->getMessages()->getResultCode() == "Ok")
          {
            if ($tresponse != null && $tresponse->getMessages() != null)   
            {
                $transaction_id= $tresponse->getTransId();
                Session::put('transaction_id', $transaction_id);
            }
            else
            {
              if($tresponse->getErrors() != null)
              {
                $ErrorMsg=$tresponse->getErrors()[0]->getErrorText();
              }else{
                $ErrorMsg='Charge Credit Card ERROR';
              }
            }
          }
          else
          {
            if($tresponse != null && $tresponse->getErrors() != null)
            {
                $ErrorMsg=$tresponse->getErrors()[0]->getErrorText();
            }
            else
            {
                $ErrorMsg=$response->getMessages()->getMessage()[0]->getText();
            }
          }
        }
        else
        {
            $ErrorMsg='Charge Credit Card Null response returned';
        }
        return $ErrorMsg;
    }

    public function isBlockedCustomer($payload)
    {
        $isBlocked = !empty($payload['ozi_code']) ||
            in_array($payload['phone'], Constant::BLOCKED_PHONE) ||
            in_array($payload['name'], Constant::BLOCKED_NAME) ||
            Str::endsWith($payload['email'], Constant::BLOCKED_EMAIL_DNS);

        return $isBlocked;
    }

    public function transformConfirmParkingEmailData(Reservation $reservation, $subTotal, $pay_now, $action='create'): array
    {
        return [
            'action' => $action,
            'pay_now' => $pay_now,
            'name' => $reservation->user->full_name,
            'email' => $reservation->user->email,
            'phone' => $reservation->user->phone,
            'reservation' => $reservation,
            'location' => $reservation->ownLocation,
            'sub_total' => $subTotal,
            'coupon' => $reservation->coupon ?? null
        ];
    }

}
