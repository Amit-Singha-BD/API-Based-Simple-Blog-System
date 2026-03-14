<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class ContactFactory extends Factory {

    public function definition(): array{
        return [
            'user_name' => $this->faker->name(),
            'email' => $this->faker->unique()->safeEmail(),
            'subject' => $this->faker->sentence(4),
            'message' => $this->faker->paragraph(2),
            'status' => $this->faker->randomElement(['read', 'unread']),
            'created_at' => now(),
            'updated_at' => now(),
        ];
    }
}
