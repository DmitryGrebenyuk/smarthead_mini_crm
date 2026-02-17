<?php

namespace Database\Factories;

use App\Models\Customer;
use App\Models\Ticket;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Ticket>
 */
class TicketFactory extends Factory
{
    protected $model = Ticket::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $statuses = ['new', 'in_progress', 'done'];

        return [
            'customer_id'        => Customer::inRandomOrder()->first()->id,
            'subject'            => $this->faker->sentence(4),
            'message'            => $this->faker->paragraph(2),
            'status'             => $this->faker->randomElement($statuses),
            'manager_replied_at' => $this->faker->optional()->dateTimeBetween('-10 days', 'now'),
        ];
    }
}
