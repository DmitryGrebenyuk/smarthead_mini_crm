<?php

namespace Tests\Feature;

use App\Models\Customer;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TicketApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_can_create_ticket(): void
    {
        $payload = [
            'customer_name'  => 'Test Customer',
            'customer_email' => 'test@example.com',
            'customer_phone' => '+380501234567',
            'subject'        => 'Test subject',
            'message'        => 'Test message',
        ];

        $response = $this->postJson('/api/tickets', $payload);

        $response->assertStatus(201)
            ->assertJsonFragment([
                'subject' => 'Test subject',
                'message' => 'Test message',
            ]);

        $this->assertDatabaseHas('customers', [
            'email' => 'test@example.com'
        ]);

        $this->assertDatabaseHas('tickets', [
            'subject' => 'Test subject'
        ]);
    }

    public function test_cannot_create_ticket_twice_in_a_day(): void
    {
        $customer = Customer::factory()->create([
            'email' => 'repeat@example.com'
        ]);

        $this->postJson('/api/tickets', [
            'customer_name' => $customer->name,
            'customer_email' => $customer->email,
            'customer_phone' => $customer->phone,
            'subject' => 'First ticket',
            'message' => 'Message 1',
        ])->assertStatus(201);

        $response = $this->postJson('/api/tickets', [
            'customer_name' => $customer->name,
            'customer_email' => $customer->email,
            'customer_phone' => $customer->phone,
            'subject' => 'Second ticket',
            'message' => 'Message 2',
        ]);

        $response->assertStatus(400)
            ->assertJsonFragment(['message' => 'You can submit only one ticket per day.']);
    }

    public function test_ticket_statistics(): void
    {
        $response = $this->getJson('/api/tickets/statistics');

        $response->assertStatus(200)
            ->assertJsonStructure([
                'today',
                'week',
                'month'
            ]);
    }
}
