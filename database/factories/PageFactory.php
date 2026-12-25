<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Page>
 */
class PageFactory extends Factory
{
    public function definition(): array
    {
        return [
            'key' => fake()->unique()->randomElement(['hero', 'sambutan', 'visi_misi'])
                .'-'.fake()->unique()->numberBetween(100, 999),
            'title' => fake()->sentence(4),
            'body' => fake()->paragraphs(3, true),
            'image_path' => null,
        ];
    }
}
