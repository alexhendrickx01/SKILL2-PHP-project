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
                    'first_name' => 'Geen trainer',
                    'last_name' => 'Test',
                    'email' => 'gebruiker@test.com',
                    'telephone_number' => '+32411111111',
                    'password' => Hash::make('1234'),
                    'type_id' => 3,
                    'active' => True,
                    'created_at' => now(),
                ],
                [
                    'first_name' => 'Lid',
                    'last_name' => 'Test',
                    'email' => 'lid@test.com',
                    'password' => Hash::make('1234'),
                    'telephone_number' => '+32422222222',
                    'type_id' => 2,
                    'active' => False,
                    'created_at' => now(),
                ],
                [
                    'first_name' => 'Trainer',
                    'last_name' => 'Test',
                    'email' => 'trainer@test.com',
                    'telephone_number' => '+32433333333',
                    'password' => Hash::make('1234'),
                    'type_id' => 3,
                    'active' => True,
                    'created_at' => now(),
                ],
                [
                    'first_name' => 'Interclubleider',
                    'last_name' => 'Test',
                    'email' => 'leider@test.com',
                    'telephone_number' => '+32444444444',
                    'password' => Hash::make('1234'),
                    'type_id' => 4,
                    'active' => True,
                    'created_at' => now(),
                ],
                [
                    'first_name' => 'Basje',
                    'last_name' => 'Test',
                    'email' => 'basje@test.com',
                    'telephone_number' => '+32411111112',
                    'password' => Hash::make('1234'),
                    'type_id' => 3,
                    'active' => True,
                    'created_at' => now(),
                ],
                [
                    'first_name' => 'Bestuurslid',
                    'last_name' => 'Test',
                    'email' => 'bestuurslid@test.com',
                    'telephone_number' => '+32455555555',
                    'password' => Hash::make('1234'),
                    'type_id' => 5,
                    'active' => True,
                    'created_at' => now(),
                ],
                [
                    'first_name' => 'Voorzitter',
                    'last_name' => 'Test',
                    'email' => 'voorzitter@test.com',
                    'telephone_number' => '+32466666666',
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
                    'first_name' => "User $i",
                    'last_name' => 'Test',
                    'email' => "user$i@example.com",
                    'telephone_number' => "+324999999$i",
                    'password' => Hash::make("1234"),
                    'type_id' => 1,
                    'active' => True,
                    'created_at' => now(),
                ]
            );
        }
    }
}
