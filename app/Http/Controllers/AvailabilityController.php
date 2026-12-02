<?php

namespace App\Http\Controllers;

use App\Http\Requests\SearchAvailabilityRequest;
use App\Models\RoomType;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;

class AvailabilityController extends Controller
{
    public function __invoke(SearchAvailabilityRequest $request): View
    {
        $dates = $request->validated();
        $arrival = $dates['arrival_on'];
        $departure = $dates['departure_on'];

        $rooms = RoomType::query()
            ->where('is_active', true)
            ->where('max_guests', '>=', $dates['guests'])
            ->withCount(['bookingRequests as confirmed_bookings_count' => function (Builder $query) use ($arrival, $departure): void {
                $query->where('status', 'confirmed')
                    ->where('arrival_on', '<', $departure)
                    ->where('departure_on', '>', $arrival);
            }])
            ->orderBy('starting_price')
            ->get()
            ->filter(fn (RoomType $room): bool => $room->confirmed_bookings_count < $room->inventory_count);

        return view('availability', [
            'rooms' => $rooms,
            'arrival' => $arrival,
            'departure' => $departure,
            'guests' => (int) $dates['guests'],
        ]);
    }
}
