<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Event>
 */
class EventFactory extends Factory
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
            "title" => $faker->name(),
            "description" => $faker->text(),
            "location" => $faker->address(),
            "date" => $faker->date(),
            "available_seats" => $faker->randomNumber(),
            "category_id" => $faker->numberBetween(1, 20)
        ];
    }
}
