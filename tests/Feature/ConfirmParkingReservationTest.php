<?php

namespace Tests\Feature;

use Tests\TestCase;


use App\Models\User;
use App\Models\Reservation;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Log;
use Mockery;

class ConfirmParkingReservationTest extends TestCase
{
    //use RefreshDatabase;

    public function setUp(): void
    {
        parent::setUp();

        // Set up necessary session variables
        Session::put('booking', [
            'location' => (object)['id' => 71, 'currency_code' => 'USD'],
            'from' => now(),
            'to' => now()->addDays(1),
            'grand_total' => 100,
            'spots' => 1,
            'service_fee' => 10,
            'sub_total' => 90,
            'number_of_days' => 1,
        ]);

        // Mock the IP service response
        $this->mockIpDetails();
    }

    /**
     * Test confirming a reservation with authenticated user
     */
    public function testConfirmReservationAuthenticatedUser()
    {
        // Create a user and authenticate
        $user = User::factory()->create();
        Auth::login($user);

        // Mock external services
        $this->mockAuthorizeNetServices();
        Mail::fake();

        // Mock card details
        $requestData = [
            'card_number' => '4111111111111111',
            'expiry_month' => '12',
            'expiry_year' => '2030',
            'cvc' => '123',
            'agree' => true,
            'plate_number' => '123ABC',
            'vehicle_model' => 'Toyota',
            'vehicle_color' => 'Red',
        ];

        // Act: Submit reservation confirmation request
        $response = $this->post(route('reservation.confirm-booking'), $requestData);

        // Assert response is a redirect to thank you page
        $response->assertRedirect(route('thankyou'));

        // Assert reservation was created in the database
        $this->assertDatabaseHas('reservations', [
            'user_id' => $user->id,
            'paid' => '100', // Assumes grand_total is 100
            'reservation_number' => 'RKP',
        ]);

        // Assert email was sent
        Mail::assertSent(\App\Mail\ConfirmParking::class);
    }

    /**
     * Test confirming reservation for a guest user.
     */
    public function testConfirmReservationGuestUser()
{
    // Mock external services
    $this->mockAuthorizeNetServices();
    Mail::fake();

    // Guest user request data
    $requestData = [
        'name' => 'Usman Test',
        'email' => 'usman7pro@gmail.com',
        'phone' => '123456789',
        'zip_code' => '12345',
        'plate_number' => '123ABC',
        'vehicle_model' => 'Toyota',
        'vehicle_color' => 'Red',
        'agree' => true,
        'card_number' => '4111111111111111',
        'expiry_month' => '12',
        'expiry_year' => '2030',
        'cvc' => '123',
    ];

    // Act: Submit reservation confirmation request
    $response = $this->post(route('reservation.confirm-booking'), $requestData);

    // Assert response is a redirect to thank you page
    //$response->assertRedirect(route('thankyou'));

    // Assert reservation was created for guest user
    $this->assertDatabaseHas('reservations', [
        'user_id' => 9
    ]);

    // Assert email was sent
    Mail::assertSent(\App\Mail\ConfirmParking::class, function ($mail) use ($requestData) {
        return $mail->hasTo($requestData['email']);
    });
}

    protected function mockAuthorizeNetServices()
    {
        // You can mock your external payment services here
        // Mock the customer profile and charge requests
        $this->mock(YourAuthorizeService::class, function ($mock) {
            $mock->shouldReceive('authorizeCreateCustomerProfile')->andReturn(
                (object)['getMessages' => (object)['getResultCode' => 'Ok'], 'getCustomerPaymentProfileIdList' => ['12345']]
            );
            $mock->shouldReceive('chargeCustomer')->andReturn('');
        });
    }

    protected function mockIpDetails()
    {
        // Mock the IP details service
        $this->mock('ipinfo', function ($mock) {
            $mock->shouldReceive('get')->andReturn(['country' => 'US']);
        });
    }
}
