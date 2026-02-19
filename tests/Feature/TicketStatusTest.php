<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\User;
use App\Models\Ticket;
use Spatie\Permission\Models\Role;
use Illuminate\Foundation\Testing\RefreshDatabase;

class TicketStatusTest extends TestCase
{
    use RefreshDatabase;

    public function test_manager_can_change_ticket_status(): void
    {
        $role = Role::create(['name' => 'manager']);

        $manager = User::factory()->create();
        $manager->assignRole($role);

        $ticket = Ticket::factory()->create([
            'status' => 'new'
        ]);

        $response = $this->actingAs($manager)->post(
            "/admin/tickets/{$ticket->id}/status",
            ['status' => 'done']
        );

        $response->assertRedirect();

        $this->assertDatabaseHas('tickets', [
            'id' => $ticket->id,
            'status' => 'done',
        ]);
    }
}
