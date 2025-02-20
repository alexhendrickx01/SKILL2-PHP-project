<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PlayWeekSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('play_weeks')->insert([
            [
                'play_week_id' => 1,
                'name' => 'Speelweek 1',
                'start_date' => '2025-01-01',
                'end_date' => '2025-01-07',
            ],
            [
                'play_week_id' => 2,
                'name' => 'Speelweek 2',
                'start_date' => '2025-01-08',
                'end_date' => '2025-01-14',
            ],
            [
                'play_week_id' => 3,
                'name' => 'Speelweek 3',
                'start_date' => '2025-01-15',
                'end_date' => '2025-01-21',
            ],
            [
                'play_week_id' => 4,
                'name' => 'Speelweek 4',
                'start_date' => '2025-01-22',
                'end_date' => '2025-01-28',
            ],
            [
                'play_week_id' => 5,
                'name' => 'Speelweek 5',
                'start_date' => '2025-01-29',
                'end_date' => '2025-02-04',
            ],
            [
                'play_week_id' => 6,
                'name' => 'Speelweek 6',
                'start_date' => '2025-02-05',
                'end_date' => '2025-02-11',
            ],
            [
                'play_week_id' => 7,
                'name' => 'Speelweek 7',
                'start_date' => '2025-02-12',
                'end_date' => '2025-02-18',
            ],
            [
                'play_week_id' => 8,
                'name' => 'Speelweek 8',
                'start_date' => '2025-02-19',
                'end_date' => '2025-02-25',
            ],
            [
                'play_week_id' => 9,
                'name' => 'Speelweek 9',
                'start_date' => '2025-02-26',
                'end_date' => '2025-03-04',
            ],
            [
                'play_week_id' => 10,
                'name' => 'Speelweek 10',
                'start_date' => '2025-03-05',
                'end_date' => '2025-03-11',
            ],
        ]);
    }
}
