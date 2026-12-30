<?php

declare(strict_types=1);

namespace Database\Factories;

use App\MenuDesign;
use App\MenuLayout;
use App\Models\MenuScreen;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<MenuScreen>
 */
class MenuScreenFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => $this->faker->unique()->words(2, true),
            'layout' => MenuLayout::List,
            'design' => MenuDesign::Classic,
            'duration_seconds' => 15,
            'is_in_rotation' => true,
            'position' => 0,
        ];
    }
}
