<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Models\MenuItem;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<MenuItem>
 */
class MenuItemFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => $this->faker->unique()->words(3, true),
            'description' => null,
            'price_cents' => $this->faker->numberBetween(100, 2000),
            'bun_price_cents' => null,
            'is_vegetarian' => false,
            'is_new' => false,
            'is_available' => true,
        ];
    }
}
