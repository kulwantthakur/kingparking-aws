<?php

namespace App\Traits;

use App\Constants\Constant;
use App\Models\Reservation;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Support\Str;
use Session;

trait Booking
{
    public function chargeCustomer(User $user, $usd_amount, $nextId)
    {
        $response = $this->authorizeChargeCustomerProfile($user->customer_profile_id, $user->payment_profile_id, $usd_amount, $nextId);
        $ErrorMsg = '';
        if ($response != null) {
            $tresponse = $response->getTransactionResponse();
            if ($response->getMessages()->getResultCode() == 'Ok') {
                if ($tresponse != null && $tresponse->getMessages() != null) {
                    $transactionId = $tresponse->getTransId();
                    Session::put('transaction_id', $transactionId);
                } else {
                    if ($tresponse->getErrors() != null) {
                        $ErrorMsg = $tresponse->getErrors()[0]->getErrorText();
                    } else {
                        $ErrorMsg = 'Charge Credit Card ERROR';
                    }
                }
            } else {
                if ($tresponse != null && $tresponse->getErrors() != null) {
                    $ErrorMsg = $tresponse->getErrors()[0]->getErrorText();
                } else {
                    $ErrorMsg = $response->getMessages()->getMessage()[0]->getText();
                }
            }
        } else {
            $ErrorMsg = 'Charge Credit Card Null response returned';
        }

        return $ErrorMsg;
    }

    public function isBlockedCustomer($payload)
    {
        $isBlocked = ! empty($payload['ozi_code']) ||
            in_array($payload['phone'], Constant::BLOCKED_PHONE) ||
            in_array($payload['name'], Constant::BLOCKED_NAME) ||
            Str::endsWith($payload['email'], Constant::BLOCKED_EMAIL_DNS);

        return $isBlocked;
    }

    public function transformConfirmParkingEmailData(Reservation $reservation, $subTotal, $pay_now, $action = 'create'): array
    {
        if ($action == 'create') {
            $subTotal = $reservation->sub_total;
        }

        return [
            'location_id' => $reservation->location_id,
            'action' => $action,
            'pay_now' => $pay_now,
            'name' => $reservation->user->full_name,
            'email' => $reservation->user->email,
            'phone' => $reservation->user->phone,
            'reservation' => $reservation,
            'location' => $reservation->location,
            'sub_total' => $subTotal,
            'coupon' => $reservation->coupon ?? null,
        ];
    }

    public function processTransactionResponse($response, string $successMessage): array
    {
        $status_code = $response->getMessages()->getResultCode();
        $message_text = ($status_code == '1')
            ? $successMessage
            : $response->getMessages()->getMessage()[0]->getText();

        return ['status_code' => $status_code, 'text' => $message_text];
    }
}
