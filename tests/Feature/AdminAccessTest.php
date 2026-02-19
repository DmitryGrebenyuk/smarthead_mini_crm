<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use Spatie\Permission\Models\Role;


class AdminAccessTest extends TestCase
{
    use RefreshDatabase;

    public function test_manager_can_access_admin(): void
    {
        Role::create(['name' => 'manager']);
        $manager = User::factory()->create();
        $manager->assignRole('manager');

        $this->actingAs($manager)
            ->get('/admin/tickets')
            ->assertStatus(200);
    }

    public function test_regular_user_cannot_access_admin(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->get('/admin/tickets')
            ->assertRedirect('/widget');
    }

    public function test_guest_redirected_to_login(): void
    {
        $this->get('/admin/tickets')
            ->assertRedirect('/login');
    }
}
