<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SeasonSeeder extends Seeder
{
    // Youssouf Nait Salah - r1011105
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('seasons')->insert([
            [
                'year' => '2015-2016',
                'active' => 0,
                'startDate' => '2015-09-01',
                'endDate' => '2016-06-30',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'year' => '2016-2017',
                'active' => 0,
                'startDate' => '2016-09-01',
                'endDate' => '2017-06-30',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'year' => '2017-2018',
                'active' => 0,
                'startDate' => '2017-09-01',
                'endDate' => '2018-06-30',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'year' => '2018-2019',
                'active' => 0,
                'startDate' => '2018-09-01',
                'endDate' => '2019-06-30',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'year' => '2019-2020',
                'active' => 0,
                'startDate' => '2019-09-01',
                'endDate' => '2020-06-30',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'year' => '2020-2021',
                'active' => 0,
                'startDate' => '2020-09-01',
                'endDate' => '2021-06-30',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'year' => '2021-2022',
                'active' => 0,
                'startDate' => '2021-09-01',
                'endDate' => '2022-06-30',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'year' => '2022-2023',
                'active' => 0,
                'startDate' => '2022-09-01',
                'endDate' => '2023-06-30',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'year' => '2023-2024',
                'active' => 0,
                'startDate' => '2023-09-01',
                'endDate' => '2024-06-30',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'year' => '2024-2025',
                'active' => 1,
                'startDate' => '2024-09-01',
                'endDate' => '2025-06-30',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
