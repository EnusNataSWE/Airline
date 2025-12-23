<?php

namespace Database\Factories;

use App\Models\Flight;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Ticket>
 */
class TicketFactory extends Factory
{
    public function withFaker()
    {
        return \Faker\Factory::create('pt_BR');
    }

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'number' => $this->faker->unique()->numberBetween(1,50),
            'seat_number' => $this->faker->unique()->numberBetween(1,30),
            'class' => $this->faker->randomElement(['A','B','C']),
            'price' => 10.00,
            'user_id' => User::factory(),
            'flight_id' => Flight::factory()
        ];
    }
}
