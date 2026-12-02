<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreBookingRequest;
use App\Models\RoomType;
use App\Services\BookingRequestWriter;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class BookingController extends Controller
{
    public function create(Request $request, RoomType $roomType): View
    {
        abort_unless($roomType->is_active, 404);

        return view('booking.create', [
            'roomType' => $roomType,
            'arrival' => $request->query('arrival_on', today()->addDay()->toDateString()),
            'departure' => $request->query('departure_on', today()->addDays(3)->toDateString()),
            'guests' => min(max((int) $request->query('guests', 2), 1), $roomType->max_guests),
        ]);
    }

    public function store(StoreBookingRequest $request, BookingRequestWriter $writer): RedirectResponse
    {
        $bookingRequest = $writer->store($request->validated());

        return redirect()->route('booking.received')->with('booking_reference', $bookingRequest->reference);
    }

    public function received(Request $request): View|RedirectResponse
    {
        $reference = $request->session()->get('booking_reference');

        if (! is_string($reference)) {
            return redirect()->route('home');
        }

        return view('booking.received', ['reference' => $reference]);
    }
}
