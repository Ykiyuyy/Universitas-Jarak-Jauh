<?php

namespace Database\Factories;

use App\Models\FaqCategory;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Faq>
 */
class FaqFactory extends Factory
{
    public function definition(): array
    {
        $question = fake()->unique()->sentence(6).'?';

        return [
            'faq_category_id' => FaqCategory::factory(),
            'question' => rtrim($question, '?').'?',
            'slug' => Str::slug($question).'-'.fake()->unique()->numberBetween(1000, 9999),
            'answer' => fake()->paragraph(),
            'is_published' => true,
            'sort_order' => fake()->numberBetween(0, 20),
        ];
    }

    public function draft(): static
    {
        return $this->state(fn (array $attributes) => [
            'is_published' => false,
        ]);
    }
}
