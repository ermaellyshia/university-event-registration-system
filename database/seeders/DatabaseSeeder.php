<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::firstOrCreate(
            ['username' => 'student1'],
            [
                'name' => 'Demo Student One',
                'email' => 'student1@example.com',
                'password' => Hash::make('Student@123'),
                'role' => 'student',
            ]
        );

        User::firstOrCreate(
            ['username' => 'admin1'],
            [
                'name' => 'Event Administrator',
                'email' => 'admin1@example.com',
                'password' => Hash::make('Admin@123'),
                'role' => 'admin',
            ]
        );

        $this->call([
            StudentSeeder::class,
        ]);

    }
}
