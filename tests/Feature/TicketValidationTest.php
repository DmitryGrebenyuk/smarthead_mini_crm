<?php

namespace Tests\Feature;

use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;

class TicketValidationTest extends TestCase
{
    use RefreshDatabase;

    public function test_ticket_validation_errors(): void
    {
        $response = $this->postJson('/api/tickets', []);

        $response->assertStatus(422);
        $response->assertJsonValidationErrors([
            'customer_name',
            'customer_email',
            'customer_phone',
            'subject',
            'message',
        ]);
    }
}
