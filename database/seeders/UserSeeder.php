<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $desiredUsers = [
            [
                'email' => 'edweliuc@gmail.com',
                'name' => 'edwel',
                'password' => Hash::make('sety123456789'),
            ],
            [
                'email' => 'brau6074@gmail.com',
                'name' => 'Alexis',
                'password' => Hash::make('sety123456789'),
            ],
        ];

        $allowedEmails = collect($desiredUsers)->pluck('email')->all();

        User::query()
            ->whereNotIn('email', $allowedEmails)
            ->delete();

        foreach ($desiredUsers as $userData) {
            User::updateOrCreate(
                ['email' => $userData['email']],
                [
                    'name' => $userData['name'],
                    'password' => $userData['password'],
                ]
            );
        }
    }
}
