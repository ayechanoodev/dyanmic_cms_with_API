<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\GoodToKnow>
 */
class GoodToKnowFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $titleEn = $this->faker->unique()->words(3, true);

        return [
            'cover_title_en' => $titleEn,
            'cover_title_mm' => $this->faker->optional()->words(3, true),
            'cover_desc_en'  => $this->faker->realText(),
            'cover_desc_mm'  => $this->faker->optional()->realText(),

            'main_title_en' => $titleEn,
            'main_title_mm' => $this->faker->optional()->words(3, true),
            'main_desc_en'  => $this->faker->realText(),
            'main_desc_mm'  => $this->faker->optional()->realText(),

            'slug'      => Str::slug($titleEn),
            'image'     => $this->faker->optional()->imageUrl(),
            'is_active' => $this->faker->boolean(),
        ];
    }
}
