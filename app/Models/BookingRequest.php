<?php

namespace App\Models;

use Database\Factories\BookingRequestFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'reference',
    'room_type_id',
    'arrival_on',
    'departure_on',
    'adults',
    'children',
    'guest_name',
    'email',
    'phone',
    'notes',
    'status',
])]
class BookingRequest extends Model
{
    /** @use HasFactory<BookingRequestFactory> */
    use HasFactory;

    protected function casts(): array
    {
        return [
            'arrival_on' => 'date',
            'departure_on' => 'date',
        ];
    }

    public function roomType(): BelongsTo
    {
        return $this->belongsTo(RoomType::class);
    }
}
