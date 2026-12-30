<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Models\MenuScreen;
use App\Models\MenuSection;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<MenuSection>
 */
class MenuSectionFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'menu_screen_id' => MenuScreen::factory(),
            'name' => $this->faker->word(),
            'position' => 0,
        ];
    }
}
