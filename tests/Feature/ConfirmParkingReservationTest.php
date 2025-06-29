<?php

namespace Tests\Feature;

use Tests\TestCase;

use App\Models\User;
use App\Models\Reservation;
use App\Models\Location;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Session;
use Mockery;
use App\Http\Controllers\ReservationController;

class ConfirmParkingReservationTest extends TestCase
{
    public function testItConfirmsReservationAndSendsEmail()
    {
        Mail::fake();

        $location = Location::find(71);
        $user = User::where('email', 'usman7pro@gmail.com')->first();

        $this->assertNotNull($location, 'Location 71 must exist');
        $this->assertNotNull($user, 'User usman7pro@gmail.com must exist');

        Session::put('booking', [
            'location' => $location,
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

        Session::put('transaction_id', 123456);

        $requestData = [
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
            'coupon' => '',
            'agree' => '1',
        ];

        // This mocks the chargeCustomer method on the actual controller instance
        $this->partialMock(ReservationController::class, function ($mock) {
            $mock->shouldReceive('chargeCustomer')->andReturn('');
        });

        $response = $this->followingRedirects()->post('reservation/confirm-booking', $requestData);

        $response->assertStatus(200);

        $reservation = Reservation::where('user_id', $user->id)->latest()->first();

        $this->assertNotNull($reservation);
        $this->assertEquals($user->id, $reservation->user_id);
        $this->assertEquals(Reservation::CONFIRMED, $reservation->status);

        $payNow = $reservation->total_price;
        $subTotal = $reservation->sub_total;

        $emailData = $this->transformConfirmParkingEmailData($reservation->refresh(), $payNow, $subTotal);

        Mail::assertSent(\App\Mail\ConfirmParking::class, function ($mail) use ($emailData) {
            return $mail->hasTo('usman7pro@gmail.com') &&
                   $mail->emailData === $emailData;
        });
    }
}
