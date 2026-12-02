<?php

namespace Database\Factories;

use App\Models\RoomType;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<RoomType>
 */
class RoomTypeFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $name = fake()->unique()->words(2, true);

        return [
            'name' => Str::title($name),
            'slug' => Str::slug($name),
            'eyebrow' => 'A private retreat',
            'description' => fake()->sentence(16),
            'image' => '/images/maharani-pool-suite.jpg',
            'starting_price' => fake()->numberBetween(14000, 32000),
            'size_sqft' => fake()->numberBetween(350, 900),
            'max_guests' => 2,
            'inventory_count' => 2,
            'features' => ['King bed', 'Breakfast for two'],
            'is_featured' => false,
            'is_active' => true,
        ];
    }
}
