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
                'id' => 1,
                'name' => 'Geel A',
            ],
            [
                'id' => 2,
                'name' => 'Geel B',
            ],
            [
                'id' => 3,
                'name' => 'Geel C',
            ],
            [
                'id' => 4,
                'name' => 'Geel D',
            ],
            [
                'id' => 5,
                'name' => 'Geel E',
            ],
            [
                'id' => 6,
                'name' => 'Lommel A',
            ],
            [
                'id' => 7,
                'name' => 'Lommel B',
            ],
            [
                'id' => 8,
                'name' => 'Lommel C',
            ],
            [
                'id' => 9,
                'name' => 'Lommel D',
            ],
            [
                'id' => 10,
                'name' => 'Lommel E',
            ],
        ]);
    }
}
