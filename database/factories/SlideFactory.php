<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Slide>
 */
class SlideFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        static $index = 1;
        return [
            'title' => fake()->sentence(3),
            'description' => fake()->paragraph(),
            'button_text' => fake()->optional()->word(),
            'button_link' => fake()->optional()->url(),
            'image' => 'slides/slide' . (($index++ - 1) % 3 + 1) . '.jpg',
        ];
    }
}
