<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\UpdateBookingStatusRequest;
use App\Models\BookingRequest;
use App\Models\RoomType;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class BookingRequestController extends Controller
{
    public function index(): View
    {
        $requests = BookingRequest::query()
            ->with('roomType')
            ->latest()
            ->paginate(10);

        return view('admin.bookings', ['requests' => $requests]);
    }

    public function update(UpdateBookingStatusRequest $request, BookingRequest $bookingRequest): RedirectResponse
    {
        $status = $request->validated('status');

        DB::transaction(function () use ($bookingRequest, $status): void {
            $roomType = RoomType::query()->whereKey($bookingRequest->room_type_id)->lockForUpdate()->firstOrFail();

            if ($status === 'confirmed') {
                $alreadyConfirmed = BookingRequest::query()
                    ->where('room_type_id', $roomType->id)
                    ->where('status', 'confirmed')
                    ->where('id', '!=', $bookingRequest->id)
                    ->where('arrival_on', '<', $bookingRequest->departure_on->toDateString())
                    ->where('departure_on', '>', $bookingRequest->arrival_on->toDateString())
                    ->count();

                if ($alreadyConfirmed >= $roomType->inventory_count) {
                    throw ValidationException::withMessages([
                        'status' => 'There are no rooms of this type left for those dates.',
                    ]);
                }
            }

            $bookingRequest->update(['status' => $status]);
        });

        return back()->with('status', 'Request '.$bookingRequest->reference.' updated.');
    }
}
