<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PriceSeeder extends Seeder
{
    // Youssouf Nait Salah - r1011105
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('prices')->insert([
            // Season 1
            [
                'season_type_id' => 1,
                'seasonId' => 1,
                'price' => 50.0,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'season_type_id' => 2,
                'seasonId' => 1,
                'price' => 75.0,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'season_type_id' => 3,
                'seasonId' => 1,
                'price' => 100.0,
                'created_at' => now(),
                'updated_at' => now(),
            ],

            // Season 2
            [
                'season_type_id' => 1,
                'seasonId' => 2,
                'price' => 55.0,  // Slight increase
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'season_type_id' => 2,
                'seasonId' => 2,
                'price' => 80.0,  // Slight increase
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'season_type_id' => 3,
                'seasonId' => 2,
                'price' => 110.0, // Slight increase
                'created_at' => now(),
                'updated_at' => now(),
            ],

            // Season 3
            [
                'season_type_id' => 1,
                'seasonId' => 3,
                'price' => 53.0,  // Small increase
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'season_type_id' => 2,
                'seasonId' => 3,
                'price' => 77.0,  // Small decrease
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'season_type_id' => 3,
                'seasonId' => 3,
                'price' => 95.0,  // Small decrease
                'created_at' => now(),
                'updated_at' => now(),
            ],

            // Season 4
            [
                'season_type_id' => 1,
                'seasonId' => 4,
                'price' => 57.0,  // Small increase
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'season_type_id' => 2,
                'seasonId' => 4,
                'price' => 79.0,  // Small decrease
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'season_type_id' => 3,
                'seasonId' => 4,
                'price' => 105.0, // Slight increase
                'created_at' => now(),
                'updated_at' => now(),
            ],

            // Season 5
            [
                'season_type_id' => 1,
                'seasonId' => 5,
                'price' => 50.0,  // No change
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'season_type_id' => 2,
                'seasonId' => 5,
                'price' => 85.0,  // Slight increase
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'season_type_id' => 3,
                'seasonId' => 5,
                'price' => 95.0,  // Slight decrease
                'created_at' => now(),
                'updated_at' => now(),
            ],

            // Season 6
            [
                'season_type_id' => 1,
                'seasonId' => 6,
                'price' => 58.0,  // Slight increase
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'season_type_id' => 2,
                'seasonId' => 6,
                'price' => 82.0,  // Small increase
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'season_type_id' => 3,
                'seasonId' => 6,
                'price' => 103.0, // Small decrease
                'created_at' => now(),
                'updated_at' => now(),
            ],

            // Season 7
            [
                'season_type_id' => 1,
                'seasonId' => 7,
                'price' => 52.0,  // Small decrease
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'season_type_id' => 2,
                'seasonId' => 7,
                'price' => 79.0,  // No change
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'season_type_id' => 3,
                'seasonId' => 7,
                'price' => 98.0,  // Small decrease
                'created_at' => now(),
                'updated_at' => now(),
            ],

            // Season 8
            [
                'season_type_id' => 1,
                'seasonId' => 8,
                'price' => 55.0,  // Small increase
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'season_type_id' => 2,
                'seasonId' => 8,
                'price' => 80.0,  // Small increase
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'season_type_id' => 3,
                'seasonId' => 8,
                'price' => 105.0, // Slight increase
                'created_at' => now(),
                'updated_at' => now(),
            ],

            // Season 9
            [
                'season_type_id' => 1,
                'seasonId' => 9,
                'price' => 50.0,  // No change
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'season_type_id' => 2,
                'seasonId' => 9,
                'price' => 78.0,  // Small decrease
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'season_type_id' => 3,
                'seasonId' => 9,
                'price' => 99.0,  // Small decrease
                'created_at' => now(),
                'updated_at' => now(),
            ],

            // Season 10
            [
                'season_type_id' => 1,
                'seasonId' => 10,
                'price' => 60.0,  // Slight increase
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'season_type_id' => 2,
                'seasonId' => 10,
                'price' => 85.0,  // Slight increase
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'season_type_id' => 3,
                'seasonId' => 10,
                'price' => 110.0, // Slight increase
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
