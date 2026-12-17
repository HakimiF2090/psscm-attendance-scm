<?php

namespace Database\Factories;

use App\Models\HomepageImage;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<HomepageImage>
 */
class HomepageImageFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'image_key' => fake()->unique()->slug(2),
            'title' => fake()->words(3, true),
            'image_path' => 'Image/homepage_uploads/' . fake()->unique()->md5() . '.jpg',
        ];
    }
}
