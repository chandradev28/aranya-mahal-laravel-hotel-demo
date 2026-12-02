<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call(RoomTypeSeeder::class);

        if (filled(config('demo.admin_email')) && filled(config('demo.admin_password'))) {
            User::query()->updateOrCreate(
                ['email' => config('demo.admin_email')],
                [
                    'name' => 'Aranya Mahal Stay Desk',
                    'password' => config('demo.admin_password'),
                    'is_admin' => true,
                ],
            );
        }
    }
}
