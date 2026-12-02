<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Resources\Api\V1\RoomTypeResource;
use App\Models\RoomType;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class RoomTypeController extends Controller
{
    public function index(): AnonymousResourceCollection
    {
        return RoomTypeResource::collection(
            RoomType::query()->where('is_active', true)->orderBy('starting_price')->paginate(12),
        );
    }
}
