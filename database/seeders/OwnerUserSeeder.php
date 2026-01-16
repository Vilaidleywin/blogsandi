<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class OwnerUserSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'vilaid@gmail.com'],
            [
                'name' => 'Owner',
                'password' => Hash::make('masuk123'),
                'is_admin' => true,
            ]
        );
    }
}
