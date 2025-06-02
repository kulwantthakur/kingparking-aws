<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use Illuminate\Support\Facades\RateLimiter;

class ForgotPasswordTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        RateLimiter::clear('throttle:3,5');
        RateLimiter::clear('throttle:ip,60,1');
    }

    /** @test */
    public function it_validates_email_format()
    {
        $response = $this->postJson('/api/forgot-password', [
            'email' => 'invalid-email'
        ]);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['email']);
    }

    /** @test */
    public function it_validates_email_exists()
    {
        $response = $this->postJson('/api/forgot-password', [
            'email' => 'nonexistent@example.com'
        ]);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['email']);
    }

    /** @test */
    public function it_respects_rate_limiting()
    {
        // Make 4 requests (exceeding the 3 requests per 5 minutes limit)
        for ($i = 0; $i < 4; $i++) {
            $response = $this->postJson('/api/forgot-password', [
                'email' => 'test@example.com'
            ]);
        }

        $response->assertStatus(429); // Too Many Requests
    }

    /** @test */
    public function it_respects_ip_rate_limiting()
    {
        // Make 61 requests (exceeding the 60 requests per minute limit)
        for ($i = 0; $i < 61; $i++) {
            $response = $this->postJson('/api/forgot-password', [
                'email' => 'test@example.com'
            ]);
        }

        $response->assertStatus(429); // Too Many Requests
    }

    /** @test */
    public function it_validates_honeypot_field()
    {
        $response = $this->postJson('/api/forgot-password', [
            'email' => 'test@example.com',
            'website' => 'spam' // Honeypot field
        ]);

        $response->assertStatus(422);
    }

    /** @test */
    public function it_successfully_sends_reset_link_for_valid_email()
    {
        $user = User::factory()->create([
            'first_name' => 'John',
            'last_name' => 'Doe',
            'email' => 'test@example.com',
            'password' => bcrypt('password')
        ]);

        $response = $this->postJson('/api/forgot-password', [
            'email' => 'test@example.com'
        ]);

        $response->assertStatus(302)->assertRedirect('/');
    }

    /** @test */
    public function it_returns_success_response_for_nonexistent_email()
    {
        $response = $this->postJson('/api/forgot-password', [
            'email' => 'nonexistent@example.com'
        ]);

        $response->assertStatus(302)
            ->assertRedirect('/');
    }
} 