<?php

namespace App\Http\Resources\Api\V1;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class BookingRequestResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'reference' => $this->reference,
            'status' => $this->status,
            'arrival_on' => $this->arrival_on->toDateString(),
            'departure_on' => $this->departure_on->toDateString(),
            'room_type' => $this->whenLoaded('roomType', fn (): string => $this->roomType->name),
        ];
    }
}
