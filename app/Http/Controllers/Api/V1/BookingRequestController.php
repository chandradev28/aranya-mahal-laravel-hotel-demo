<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreBookingRequest;
use App\Http\Resources\Api\V1\BookingRequestResource;
use App\Services\BookingRequestWriter;

class BookingRequestController extends Controller
{
    public function store(StoreBookingRequest $request, BookingRequestWriter $writer): BookingRequestResource
    {
        $bookingRequest = $writer->store($request->validated())->load('roomType');

        return new BookingRequestResource($bookingRequest);
    }
}
