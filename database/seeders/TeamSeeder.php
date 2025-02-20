<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class TeamSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('teams')->insert([
            [
                'id' => 1,
                'name' => 'A',
            ],
            [
                'id' => 2,
                'name' => 'B',
            ],
            [
                'id' => 3,
                'name' => 'C',
            ],
            [
                'id' => 4,
                'name' => 'D',
            ],
            [
                'id' => 5,
                'name' => 'E',
            ],
        ]);
    }
}
