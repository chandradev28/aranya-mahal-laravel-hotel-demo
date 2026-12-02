<?php

namespace Database\Factories;

use App\Models\BookingRequest;
use App\Models\RoomType;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<BookingRequest>
 */
class BookingRequestFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'reference' => 'AM-'.Str::upper(Str::random(8)),
            'room_type_id' => RoomType::factory(),
            'arrival_on' => today()->addDays(10),
            'departure_on' => today()->addDays(13),
            'adults' => 2,
            'children' => 0,
            'guest_name' => fake()->name(),
            'email' => fake()->safeEmail(),
            'phone' => '+91 90000 00000',
            'notes' => null,
            'status' => 'pending',
        ];
    }
}
