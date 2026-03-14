<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class PostFactory extends Factory {

    public function definition(): array{
        return [
            'title' => $this->faker->sentence(6),
            'author' => $this->faker->name,
            'status' => $this->faker->randomElement(['published', 'draft', 'pending']),
            'category_id' => $this->faker->numberBetween(1, 5),
            'image' => null,
            'description' => $this->faker->paragraphs(3, true),
        ];
    }
}
