<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class OpponentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('opponents')->insert([
            [
                'opponent_id' => 1,
                'name' => 'Geel A',
            ],
            [
                'opponent_id' => 2,
                'name' => 'Geel B',
            ],
            [
                'opponent_id' => 3,
                'name' => 'Geel C',
            ],
            [
                'opponent_id' => 4,
                'name' => 'Geel D',
            ],
            [
                'opponent_id' => 5,
                'name' => 'Geel E',
            ],
            [
                'opponent_id' => 6,
                'name' => 'Lommel A',
            ],
            [
                'opponent_id' => 7,
                'name' => 'Lommel B',
            ],
            [
                'opponent_id' => 8,
                'name' => 'Lommel C',
            ],
            [
                'opponent_id' => 9,
                'name' => 'Lommel D',
            ],
            [
                'opponent_id' => 10,
                'name' => 'Lommel E',
            ],
        ]);
    }
}
