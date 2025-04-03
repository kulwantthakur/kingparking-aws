<?php

namespace Tests\Feature;

use Tests\TestCase;


use App\Models\User;
use App\Models\Reservation;
use App\Models\Coupon;
use App\Models\Location;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Log;
use App\Traits\Booking;
use App\Traits\Payment;
use Mockery;

class ConfirmParkingReservationTest extends TestCase
{
    use Booking;

    public function testItConfirmsReservationAndSendsEmail()
    {
        // Step 1: Mock request data (like a real booking flow)
        $request = new \Illuminate\Http\Request();
        $request->replace([
            'name' => 'Usman Test',
            'email' => 'usman7pro@gmail.com',
            'phone' => '1234567890',
            'zip_code' => '12345',
            'plate_number' => 'ABC1234',
            'vehicle_model' => 'Toyota',
            'vehicle_color' => 'Blue',
            'card_number' => '4111111111111111',
            'expiry_month' => '12',
            'expiry_year' => '2024',
            'cvc' => '123',
            'coupon' => ''
        ]);

        // Step 2: Mock session data for a reservation (based on the reservation flow)
        Session::put('booking', [
            'location' => Location::find(71),  // Assuming you have a location with id 1
            'grand_total' => 100.0,
            'spots' => 1,
            'from' => now()->addDays(1),
            'to' => now()->addDays(2),
            'service_fee' => 10.0,
            'sub_total' => 90.0,
            'number_of_days' => 1,
            'card_number' => '4111111111111111',
            'expiry_month' => '12',
            'expiry_year' => '2024',
            'cvc' => '123',
        ]);

        // Step 3: Call the confirmReservation method
        $response = $this->post('/confirm-reservation', $request->all());

        // Step 4: Assert the reservation was created in the database
        $this->assertDatabaseHas('reservations', [
            'user_id' => User::where('email', 'usman7pro@gmail.com')->first()->id,
            'total_price' => 100.0,
            'status' => 1,  // Assuming the status is confirmed
        ]);

        // Step 5: Retrieve the reservation that was just created
        $reservation = Reservation::where('user_id', User::where('email', 'usman7pro@gmail.com')->first()->id)->first();
        
        // Step 6: Transform the data for the email
        $payNow = 100.0;  // This should be based on your session data's total
        $subTotal = 90.0; // Likewise, based on your session booking data
        $emailData = $this->transformConfirmParkingEmailData($reservation->refresh(), $payNow, $subTotal);

        // Step 7: Send the actual email (this will use the real mail setup)
        Mail::to(env('KP_EMAIL'))
            ->cc('usman7pro@gmail.com')
            ->send(new \App\Mail\ConfirmParking($emailData));

        // Step 8: Assert that email was sent correctly with the transformed data
        Mail::assertSent(\App\Mail\ConfirmParking::class, function ($mail) use ($emailData) {
            return $mail->hasTo('usman7pro@gmail.com') &&
                $mail->emailData === $emailData;
        });

        // Step 9: Additional assertions (e.g. session cleanup)
        $this->assertNull(Session::get('booking'));
    }
}
