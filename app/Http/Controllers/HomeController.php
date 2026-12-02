<?php

namespace App\Http\Controllers;

use App\Models\RoomType;
use Illuminate\Contracts\View\View;

class HomeController extends Controller
{
    public function __invoke(): View
    {
        $featuredRooms = RoomType::query()
            ->where('is_active', true)
            ->where('is_featured', true)
            ->orderBy('starting_price')
            ->get();

        return view('home', ['featuredRooms' => $featuredRooms]);
    }
}
