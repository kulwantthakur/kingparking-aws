<?php

namespace App\Repositories;

use App\Helper\ApiHelper;
use App\Interfaces\ReservationRepositoryInterface;
use App\Models\Coupon;
use App\Models\Location;
use App\Models\Reservation;
use App\Models\Transaction;
use App\Models\User;
use App\Traits\Booking;
use App\Traits\Payment;
use Helpers;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Session;

class ReservationRepository extends BaseRepository implements ReservationRepositoryInterface
{
    use Booking;
    use Payment;

    protected $model;

    public function __construct(Reservation $model)
    {
        $this->model = $model;
    }

    /**
     * @throws \Exception
     */
    public function confirmReservation($payload): array
    {
        // Retrieve reservation data from session
        $reservationData = Session::get('reservation');

        // Get location information
        $location = ApiHelper::locationById($reservationData['location_id']);

        // Extract customer information from payload
        $customerData = $this->getCustomerData($payload);

        // Save reservation in the database
        $reservation = $this->createReservation($customerData, $reservationData, $location);

        // Create customer profile on authorize.net
        $this->handleCustomerProfile($reservation->user, $payload);

        // Charge the customer
        $chargeCustomer = $this->handleChargeCustomer($payload, $reservation->user, $reservationData, $location, $reservation);

        // Retrieve transaction ID from session
        $transactionId = Session::get('transaction_id', 0);
        Transaction::create([
            'reservation_id' => $reservation->id,
            'transaction_id' => $transactionId,
            'amount' => $chargeCustomer['convertedAmount'],
            'currency' => $reservation->currency_code,
        ]);

        // Check if transaction ID is valid
        if ($transactionId === 0) {
            $reservation->setStatus(Reservation::FAILED);
            throw new \Exception('Payment cannot be processed!');
        }

        // Create API reservation
        $apiReservation = $this->createApiReservation($payload, $reservationData, $customerData, $location);

        // Check if API reservation creation was successful
        if ($apiReservation->reservation_number === null) {
            Log::error('API reservation creation failed');
            throw new \Exception('Something went wrong, try again!');
        }

        // Generate QR code
        Helpers::generateQRCode($apiReservation->reservation_number);

        // Send reservation email
        $this->sendReservationEmail($reservationData, $reservation, $location, $transactionId, $customerData, $chargeCustomer, $apiReservation);

        // Prepare data for response
        $data = [
            'reservation_number' => $apiReservation->reservation_number,
            'email' => $customerData['email'],
            'phone' => $customerData['phone'],
            'grand_total' => $reservationData['grand_total'],
        ];

        $reservation->setStatus(Reservation::CONFIRMED);

        //reset the coupon so it can be used again by the customer
        if ($payload['coupon'] == "RKP-$5-DISCOUNT") {
            $coupon = Coupon::where('coupon', $payload['coupon'])->first();
            $coupon->status = false;
            $coupon->reservation_id = null;
            $coupon->save();
        }

        return $data;
    }

    private function getCustomerData($payload)
    {
        // Check if the user is authenticated
        if (Auth::check()) {
            $user = Auth::user();
            $customerData = [
                'name' => $user->first_name.' '.$user->last_name,
                'email' => $user->email,
                'phone' => $user->phone,
                'user_id' => $user->id,
            ];
        } else {
            // If not authenticated, use payload data
            $customerData = [
                'name' => $payload['name'],
                'email' => $payload['email'],
                'phone' => $payload['phone'],
                'zip_code' => $payload['zip_code'],
            ];

            // Create or update guest user
            $user = User::updateOrCreate(
                ['email' => $payload['email']],
                [
                    'first_name' => $payload['name'],
                    'email' => $payload['email'],
                    'phone' => $payload['phone'],
                    'zip_code' => $payload['zip_code'],
                    'role' => 'guest',
                ]
            );

            // Assign user ID
            $customerData['user_id'] = $user->id;
        }

        return $customerData;
    }

    private function createReservation($customerData, $reservationData, $location)
    {
        return Reservation::create([
            'user_id' => $customerData['user_id'],
            'location_id' => $reservationData['location_id'],
            'type' => $reservationData['type'],
            'reservation_number' => '', // To be updated later
            'total_price' => $reservationData['grand_total'],
            'paid' => '0',
            'paid_usd' => '0',
            'check_in' => $reservationData['from'],
            'check_out' => $reservationData['to'],
            'transaction_id' => '', // To be updated later
            'currency_code' => $location->currency->code,
            'service_fee' => $reservationData['service_fee'],
        ]);
    }

    private function handleCustomerProfile($user, $payload): void
    {
        $expiry = $payload['expiry_month'].'-'.$payload['expiry_year'];

        if (! empty($user->customer_profile_id) && ! empty($user->payment_profile_id)) {
            $this->authorizeUpdateCustomerProfile($user, $payload['card_number'], $expiry, $payload['cvc']);
        } else {
            $response = $this->authorizeCreateCustomerProfile($user, $payload['card_number'], $expiry, $payload['cvc']);

            if ($response !== null && $response->getMessages()->getResultCode() === 'Ok') {
                $paymentProfiles = $response->getCustomerPaymentProfileIdList();
                $user->customer_profile_id = $response->getCustomerProfileId();
                $user->payment_profile_id = $paymentProfiles[0];
                $user->save();
            } else {
                $errorMessages = $response->getMessages()->getMessage();
                throw new \Exception($errorMessages[0]->getText());
            }
        }
    }

    private function handleChargeCustomer($payload, $user, $reservationData, $location, $reservation): array
    {
        // Initialize variables
        $payNow = $reservationData['pay_now'];
        $couponApplied = 0;

        // Adjust payment amount based on location settings and reservation type
        if ($location->parking_due_at_location == 0 && $reservationData['type'] == 'parking') {
            $payNow = $reservationData['grand_total'];
        } elseif ($location->room_due_at_location == 0 && $reservationData['type'] == 'room') {
            $payNow = $reservationData['grand_total'];
        }

        // Apply coupon if provided
        if (isset($payload['coupon'])) {
            $coupon = Coupon::where('coupon', $payload['coupon'])->where('status', false)->first();
            if ($coupon && $coupon->status == 0) {
                $payNow -= $reservationData['service_fee'];
                $reservationData['pay_now'] = $payNow;
                $reservationData['grand_total'] -= $reservationData['service_fee'];

                $reservationData['coupon'] = $payload['coupon'];
                Session::put('reservation', $reservationData);
                $couponApplied = 1;
            }
        }

        // Convert payment amount to location currency
        $convertedAmount = Helpers::convertTo($location->currency->code, (string) $payNow);

        // Charge customer
        $chargeResponse = $this->chargeCustomer($user, $convertedAmount, $reservation->id);

        // Handle payment failure
        if (! empty($chargeResponse)) {
            $reservation->setStatus(Reservation::FAILED);
            $emailData = ['user' => $user, 'msg' => $chargeResponse, 'location' => $location];
            Mail::to(env('KP_EMAIL'))
                ->cc($user->email)
                ->send(new \App\Mail\PaymentFailed($emailData));
            throw new \Exception("The payment has been failed!");
        }

        // Mark coupon as applied if used
        if ($couponApplied == 1) {
            $coupon->status = true;
            $coupon->reservation_id = $reservation->id;
            $coupon->save();
        }

        // Prepare and return data
        $data['payNow'] = $payNow;
        $data['convertedAmount'] = $convertedAmount;

        return $data;
    }

    private function createApiReservation($payload, $reservationData, $customerData, $location)
    {
        $reservationItems = [
            [
                'type' => $reservationData['type'],
                'from_date' => $reservationData['from'],
                'to_date' => $reservationData['to'],
                'number_of_spots' => $reservationData['spots'],
                'number_of_rooms' => $reservationData['room'],
                'guests_in_rooms' => Helpers::guestsArray($reservationData['room'], $reservationData['guests']),
                'guest_names' => [$customerData['name']],
                'type_id' => $reservationData['type_id'],
            ],
        ];

        $data = [
            'items' => $reservationItems,
            'location_id' => $reservationData['location_id'],
            'reserved_by' => $customerData['email'],
            'reserved_for' => $customerData['name'],
            'email' => $customerData['email'],
            'phone' => $customerData['phone'],
        ];

        // Include credit card details if required by the location
        if ($location->credit_card_required) {
            $data['card_number'] = $payload['card_number'];
            $data['cvc'] = $payload['cvc'];
            $data['expiration_month'] = $payload['expiry_month'];
            $data['expiration_year'] = $payload['expiry_year'];
        }

        // Include extra fields
        foreach ($location->extra_fields as $field) {
            $fieldName = (string) $field->name;
            if (isset($payload[$fieldName])) {
                $data[$fieldName] = $payload[$fieldName];
            }
        }

        // Create reservation via API
        $apiResponse = ApiHelper::createReservation($data);

        // Handle API response
        if (isset($apiResponse->status_code)) {
            $errorMessage = $apiResponse->message ?? 'Unable to create reservation';
            Session::flash('msg', ['error', $errorMessage]);
            Log::info('Create Reservation Error: '.$errorMessage);

            if (! empty($apiResponse->errors)) {
                $firstError = collect($apiResponse->errors)->first()[0] ?? '';
                throw new \Exception($firstError);
            }

            throw new \Exception($errorMessage);
        }

        return $apiResponse;
    }

    private function sendReservationEmail($reservationData, $reservation, $location, $transactionId, $customerData, $chargeCustomer, $apiReservation): bool
    {
        $resType = $reservation->type;
        $emailData = [
            'action' => 'create',
            'transaction_id' => $transactionId,
            'reservation_number' => $apiReservation->reservation_number,
            'sub_total' => $apiReservation->total->$resType->sub_total,
            'pay_now' => $chargeCustomer['payNow'],
            'email' => $customerData['email'],
            'name' => $customerData['name'],
            'phone' => $customerData['phone'],
        ];

        Reservation::where('id', $reservation->id)->update(
            [
                'reservation_number' => $apiReservation->reservation_number,
                'total_price' => $reservationData['grand_total'],
                'paid' => $chargeCustomer['payNow'],
                'paid_usd' => $chargeCustomer['convertedAmount'],
                'transaction_id' => $transactionId,
                'api_data' => json_encode($apiReservation),
                'email_data' => json_encode($emailData),
                'reservation_data' => json_encode($reservationData),
            ]
        );

        Mail::to(env('KP_EMAIL'))
            ->cc($customerData['email'])
            ->send(new \App\Mail\ConfirmReservation($emailData, $location));

        Session::forget('transaction_id');
        Session::forget('reservation');
        Session::flash('reservation_success', 'Reservation Successful!');

        return true;
    }
}
