<?php

namespace Database\Seeders;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('users')->insert(
            [
                [
                    'firstname' => 'Gebruiker',
                    'lastname' => 'Test',
                    'email' => 'gebruiker@test.com',
                    'telephonenumber' => '+32411111111',
                    'password' => Hash::make('1234'),
                    'type_id' => 1,
                    'active' => True,
                    'created_at' => now(),
                ],
                [
                    'firstname' => 'Lid',
                    'lastname' => 'Test',
                    'email' => 'lid@test.com',
                    'password' => Hash::make('1234'),
                    'telephonenumber' => '+32422222222',
                    'type_id' => 2,
                    'active' => True,
                    'created_at' => now(),
                ],
                [
                    'firstname' => 'Trainer',
                    'lastname' => 'Test',
                    'email' => 'trainer@test.com',
                    'telephonenumber' => '+32433333333',
                    'password' => Hash::make('1234'),
                    'type_id' => 3,
                    'active' => True,
                    'created_at' => now(),
                ],
                [
                    'firstname' => 'Interclubleider',
                    'lastname' => 'Test',
                    'email' => 'leider@test.com',
                    'telephonenumber' => '+32444444444',
                    'password' => Hash::make('1234'),
                    'type_id' => 4,
                    'active' => True,
                    'created_at' => now(),
                ],
                [
                    'firstname' => 'Bestuurslid',
                    'lastname' => 'Test',
                    'email' => 'bestuurslid@test.com',
                    'telephonenumber' => '+32455555555',
                    'password' => Hash::make('1234'),
                    'type_id' => 5,
                    'active' => True,
                    'created_at' => now(),
                ],
                [
                    'firstname' => 'Voorzitter',
                    'lastname' => 'Test',
                    'email' => 'voorzitter@test.com',
                    'telephonenumber' => '+32466666666',
                    'password' => Hash::make('1234'),
                    'type_id' => 6,
                    'active' => True,
                    'created_at' => now(),
                ],
            ]
        );

        // Add 10 dummy users inside a loop
        for ($i = 0; $i <= 10; $i++) {
            DB::table('users')->insert(
                [
                    'firstname' => "User $i",
                    'lastname' => 'Test',
                    'email' => "user$i@example.com",
                    'telephonenumber' => "+324999999$i",
                    'password' => Hash::make("1234"),
                    'type_id' => 1,
                    'active' => True,
                    'created_at' => now(),
                ]
            );
        }
    }
}
