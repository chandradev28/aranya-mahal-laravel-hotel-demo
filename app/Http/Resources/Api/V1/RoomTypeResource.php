<?php

namespace App\Http\Resources\Api\V1;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class RoomTypeResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'slug' => $this->slug,
            'eyebrow' => $this->eyebrow,
            'description' => $this->description,
            'image' => asset($this->image),
            'starting_price' => $this->starting_price,
            'currency' => 'INR',
            'size_sqft' => $this->size_sqft,
            'max_guests' => $this->max_guests,
            'features' => $this->features ?? [],
        ];
    }
}
