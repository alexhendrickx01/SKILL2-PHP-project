<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SeasonTypeSeeder extends Seeder
{
    // Youssouf Nait Salah - r1011105
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('season_types')->insert([
            [
                'id' => 1,
                'name' => 'Recreatief',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id' => 2,
                'name' => 'Reservecompetitie',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id' => 3,
                'name' => 'Competitie',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
