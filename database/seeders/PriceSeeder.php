<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PriceSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('prices')->insert([
            // Season 1
            [
                'seasonTypeId' => 1,
                'seasonId' => 1,
                'price' => 50.0,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'seasonTypeId' => 2,
                'seasonId' => 1,
                'price' => 75.0,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'seasonTypeId' => 3,
                'seasonId' => 1,
                'price' => 100.0,
                'created_at' => now(),
                'updated_at' => now(),
            ],

            // Season 2
            [
                'seasonTypeId' => 1,
                'seasonId' => 2,
                'price' => 55.0,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'seasonTypeId' => 2,
                'seasonId' => 2,
                'price' => 80.0,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'seasonTypeId' => 3,
                'seasonId' => 2,
                'price' => 110.0,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
