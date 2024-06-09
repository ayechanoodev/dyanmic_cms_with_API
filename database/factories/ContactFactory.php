<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Contact>
 */
class ContactFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'title_en'     => $this->faker->sentence,
            'title_mm'     => $this->faker->sentence,
            'address_en'   => $this->faker->address,
            'address_mm'   => $this->faker->address,
            'phone'        => $this->faker->phoneNumber,
            'email'        => $this->faker->unique()->safeEmail,
            'opening_time' => '8:00-9:00',
            'link'         => $this->faker->url,
            'image'        => $this->faker->optional()->imageUrl(),
        ];
    }
}
