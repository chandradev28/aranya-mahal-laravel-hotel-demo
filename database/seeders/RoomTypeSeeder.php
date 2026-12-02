<?php

namespace Database\Seeders;

use App\Models\RoomType;
use Illuminate\Database\Seeder;

class RoomTypeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $rooms = [
            [
                'name' => 'Maharani Pool Suite',
                'slug' => 'maharani-pool-suite',
                'eyebrow' => 'Private plunge pool',
                'description' => 'A quiet, light-filled suite with carved stone details, a shaded lounge and a private pool just beyond the jharokha doors.',
                'image' => '/images/maharani-pool-suite.jpg',
                'starting_price' => 28500,
                'size_sqft' => 780,
                'max_guests' => 3,
                'inventory_count' => 2,
                'features' => ['King bed', 'Private plunge pool', 'Breakfast for two'],
                'is_featured' => true,
                'is_active' => true,
            ],
            [
                'name' => 'Garden Pavilion',
                'slug' => 'garden-pavilion',
                'eyebrow' => 'A garden-side hideaway',
                'description' => 'A private pavilion wrapped in palms and soft morning light, with an open courtyard and generous indoor-outdoor living.',
                'image' => '/images/garden-pavilion-suite.jpg',
                'starting_price' => 19800,
                'size_sqft' => 620,
                'max_guests' => 2,
                'inventory_count' => 3,
                'features' => ['King bed', 'Courtyard terrace', 'Breakfast for two'],
                'is_featured' => true,
                'is_active' => true,
            ],
            [
                'name' => 'Aravalli Heritage Room',
                'slug' => 'aravalli-heritage-room',
                'eyebrow' => 'A softer kind of grandeur',
                'description' => 'An intimate retreat with hand-finished sandstone, a generous daybed and the stillness of the gardens outside.',
                'image' => '/images/courtyard-dining.jpg',
                'starting_price' => 14900,
                'size_sqft' => 460,
                'max_guests' => 2,
                'inventory_count' => 5,
                'features' => ['King or twin beds', 'Garden views', 'Breakfast for two'],
                'is_featured' => false,
                'is_active' => true,
            ],
        ];

        foreach ($rooms as $room) {
            RoomType::query()->updateOrCreate(['slug' => $room['slug']], $room);
        }
    }
}
