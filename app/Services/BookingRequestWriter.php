<?php

namespace App\Services;

use App\Models\BookingRequest;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class BookingRequestWriter
{
    /** @param array<string, mixed> $attributes */
    public function store(array $attributes): BookingRequest
    {
        return DB::transaction(function () use ($attributes): BookingRequest {
            return BookingRequest::query()->create([
                ...$attributes,
                'reference' => 'AM-'.Str::upper(Str::random(8)),
                'status' => 'pending',
            ]);
        });
    }
}
