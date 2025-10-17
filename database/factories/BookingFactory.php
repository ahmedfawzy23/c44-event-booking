<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Booking>
 */
class BookingFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $faker = \Faker\Factory::create();
        return [
            "user_id" => $faker->numberBetween(1, 20),
            "event_id" => $faker->numberBetween(1, 20),
            "status" => $faker->randomElement(['pending', 'confirmed', 'cancelled'])
        ];
    }
}
