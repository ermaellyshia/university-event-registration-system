<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class StudentSeeder extends Seeder
{
    public function run(): void
    {
        $password = Hash::make('password123');
        $emailDomain = '@university.edu.my'; // tukar jika team guna domain lain

        $students = [
            ['name' => 'Ahmad Danial bin Hakim', 'username' => 'D20261108962'],
            ['name' => 'Nurul Izzati binti Rahman', 'username' => 'D20261108963'],
            ['name' => 'Muhammad Hakim bin Ismail', 'username' => 'D20261108964'],
            ['name' => 'Siti Aisyah binti Yusof', 'username' => 'D20261108965'],
            ['name' => 'Amirul Ashraf bin Zulkifli', 'username' => 'D20261108966'],
            ['name' => 'Nur Farah Nadia binti Aziz', 'username' => 'D20261108967'],
            ['name' => 'Daniel Tan Wei Ming', 'username' => 'D20261108968'],
            ['name' => 'Kavitha a/p Subramaniam', 'username' => 'D20261108969'],
            ['name' => 'Wan Muhammad Syafiq bin Wan Rosli', 'username' => 'D20261108970'],
            ['name' => 'Putri Balqis binti Kamarudin', 'username' => 'D20261108971'],
            ['name' => 'Hafizuddin bin Razak', 'username' => 'D20261108972'],
            ['name' => 'Chloe Lim Jia Hui', 'username' => 'D20261108973'],
            ['name' => 'Muhammad Aiman bin Mohd Noor', 'username' => 'D20261108974'],
            ['name' => 'Nurin Sofea binti Ahmad', 'username' => 'D20261108975'],
            ['name' => 'Praveen a/l Rajendran', 'username' => 'D20261108976'],
            ['name' => 'Aina Maisarah binti Kassim', 'username' => 'D20261108977'],
            ['name' => 'Firdaus bin Abdullah', 'username' => 'D20261108978'],
            ['name' => 'Jason Wong Jun Jie', 'username' => 'D20261108979'],
            ['name' => 'Sharifah Hana binti Syed Ali', 'username' => 'D20261108980'],
            ['name' => 'Nik Azfar bin Nik Hassan', 'username' => 'D20261108981'],
        ];

        foreach ($students as $student) {
            $user = User::updateOrCreate(
                ['username' => $student['username']],
                [
                    'name' => $student['name'],
                    'email' => strtolower($student['username']) . $emailDomain,
                    'password' => $password,
                    'role' => 'student',
                ]
            );

            if (! $user->email_verified_at) {
                $user->forceFill(['email_verified_at' => now()])->save();
            }
        }
    }
}
