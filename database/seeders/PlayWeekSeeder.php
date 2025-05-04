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
                'id' => 1,
                'name' => 'Speelweek 1',
                'start_date' => '2025-01-06',
                'end_date' => '2025-01-12',
            ],
            [
                'id' => 2,
                'name' => 'Speelweek 2',
                'start_date' => '2025-01-13',
                'end_date' => '2025-01-19',
            ],
            [
                'id' => 3,
                'name' => 'Speelweek 3',
                'start_date' => '2025-01-20',
                'end_date' => '2025-01-26',
            ],
            [
                'id' => 4,
                'name' => 'Speelweek 4',
                'start_date' => '2025-01-27',
                'end_date' => '2025-02-02',
            ],
            [
                'id' => 5,
                'name' => 'Speelweek 5',
                'start_date' => '2025-02-03',
                'end_date' => '2025-02-09',
            ],
            [
                'id' => 6,
                'name' => 'Speelweek 6',
                'start_date' => '2025-02-10',
                'end_date' => '2025-02-16',
            ],
            [
                'id' => 7,
                'name' => 'Speelweek 7',
                'start_date' => '2025-02-17',
                'end_date' => '2025-02-23',
            ],
            [
                'id' => 8,
                'name' => 'Speelweek 8',
                'start_date' => '2025-02-24',
                'end_date' => '2025-03-02',
            ],
            [
                'id' => 9,
                'name' => 'Speelweek 9',
                'start_date' => '2025-03-03',
                'end_date' => '2025-03-09',
            ],
            [
                'id' => 10,
                'name' => 'Speelweek 10',
                'start_date' => '2025-03-10',
                'end_date' => '2025-03-16',
            ],
            [
                'id' => 11,
                'name' => 'Speelweek 11',
                'start_date' => '2025-03-17',
                'end_date' => '2025-03-23',
            ],
            [
                'id' => 12,
                'name' => 'Speelweek 12',
                'start_date' => '2025-03-24',
                'end_date' => '2025-03-30',
            ],
            [
                'id' => 13,
                'name' => 'Speelweek 13',
                'start_date' => '2025-03-31',
                'end_date' => '2025-04-06',
            ],
            [
                'id' => 14,
                'name' => 'Speelweek 14',
                'start_date' => '2025-04-07',
                'end_date' => '2025-04-13',
            ],
            [
                'id' => 15,
                'name' => 'Speelweek 15',
                'start_date' => '2025-04-14',
                'end_date' => '2025-04-20',
            ],
            [
                'id' => 16,
                'name' => 'Speelweek 16',
                'start_date' => '2025-04-21',
                'end_date' => '2025-04-27',
            ],
            [
                'id' => 17,
                'name' => 'Speelweek 17',
                'start_date' => '2025-04-28',
                'end_date' => '2025-05-04',
            ],
            [
                'id' => 18,
                'name' => 'Speelweek 18',
                'start_date' => '2025-05-05',
                'end_date' => '2025-05-11',
            ],
            [
                'id' => 19,
                'name' => 'Speelweek 19',
                'start_date' => '2025-05-12',
                'end_date' => '2025-05-18',
            ],
            [
                'id' => 20,
                'name' => 'Speelweek 20',
                'start_date' => '2025-05-19',
                'end_date' => '2025-05-25',
            ],
            [
                'id' => 21,
                'name' => 'Speelweek 21',
                'start_date' => '2025-05-26',
                'end_date' => '2025-06-01',
            ],
            [
                'id' => 22,
                'name' => 'Speelweek 22',
                'start_date' => '2025-06-02',
                'end_date' => '2025-06-08',
            ],
            [
                'id' => 23,
                'name' => 'Speelweek 23',
                'start_date' => '2025-06-09',
                'end_date' => '2025-06-15',
            ],
            [
                'id' => 24,
                'name' => 'Speelweek 24',
                'start_date' => '2025-06-16',
                'end_date' => '2025-06-22',
            ],
            [
                'id' => 25,
                'name' => 'Speelweek 25',
                'start_date' => '2025-06-23',
                'end_date' => '2025-06-29',
            ],
            [
                'id' => 26,
                'name' => 'Speelweek 26',
                'start_date' => '2025-06-30',
                'end_date' => '2025-07-06',
            ],
            [
                'id' => 27,
                'name' => 'Speelweek 27',
                'start_date' => '2025-07-07',
                'end_date' => '2025-07-13',
            ],
            [
                'id' => 28,
                'name' => 'Speelweek 28',
                'start_date' => '2025-07-14',
                'end_date' => '2025-07-20',
            ],
            [
                'id' => 29,
                'name' => 'Speelweek 29',
                'start_date' => '2025-07-21',
                'end_date' => '2025-07-27',
            ],
            [
                'id' => 30,
                'name' => 'Speelweek 30',
                'start_date' => '2025-07-28',
                'end_date' => '2025-08-03',
            ],
            [
                'id' => 31,
                'name' => 'Speelweek 31',
                'start_date' => '2025-08-04',
                'end_date' => '2025-08-10',
            ],
            [
                'id' => 32,
                'name' => 'Speelweek 32',
                'start_date' => '2025-08-11',
                'end_date' => '2025-08-17',
            ],
            [
                'id' => 33,
                'name' => 'Speelweek 33',
                'start_date' => '2025-08-18',
                'end_date' => '2025-08-24',
            ],
            [
                'id' => 34,
                'name' => 'Speelweek 34',
                'start_date' => '2025-08-25',
                'end_date' => '2025-08-31',
            ],
            [
                'id' => 35,
                'name' => 'Speelweek 35',
                'start_date' => '2025-09-01',
                'end_date' => '2025-09-07',
            ],
            [
                'id' => 36,
                'name' => 'Speelweek 36',
                'start_date' => '2025-09-08',
                'end_date' => '2025-09-14',
            ],
            [
                'id' => 37,
                'name' => 'Speelweek 37',
                'start_date' => '2025-09-15',
                'end_date' => '2025-09-21',
            ],
            [
                'id' => 38,
                'name' => 'Speelweek 38',
                'start_date' => '2025-09-22',
                'end_date' => '2025-09-28',
            ],
            [
                'id' => 39,
                'name' => 'Speelweek 39',
                'start_date' => '2025-09-29',
                'end_date' => '2025-10-05',
            ],
            [
                'id' => 40,
                'name' => 'Speelweek 40',
                'start_date' => '2025-10-06',
                'end_date' => '2025-10-12',
            ],
            [
                'id' => 41,
                'name' => 'Speelweek 41',
                'start_date' => '2025-10-13',
                'end_date' => '2025-10-19',
            ],
            [
                'id' => 42,
                'name' => 'Speelweek 42',
                'start_date' => '2025-10-20',
                'end_date' => '2025-10-26',
            ],
            [
                'id' => 43,
                'name' => 'Speelweek 43',
                'start_date' => '2025-10-27',
                'end_date' => '2025-11-02',
            ],
            [
                'id' => 44,
                'name' => 'Speelweek 44',
                'start_date' => '2025-11-03',
                'end_date' => '2025-11-09',
            ],
            [
                'id' => 45,
                'name' => 'Speelweek 45',
                'start_date' => '2025-11-10',
                'end_date' => '2025-11-16',
            ],
            [
                'id' => 46,
                'name' => 'Speelweek 46',
                'start_date' => '2025-11-17',
                'end_date' => '2025-11-23',
            ],
            [
                'id' => 47,
                'name' => 'Speelweek 47',
                'start_date' => '2025-11-24',
                'end_date' => '2025-11-30',
            ],
            [
                'id' => 48,
                'name' => 'Speelweek 48',
                'start_date' => '2025-12-01',
                'end_date' => '2025-12-07',
            ],
            [
                'id' => 49,
                'name' => 'Speelweek 49',
                'start_date' => '2025-12-08',
                'end_date' => '2025-12-14',
            ],
            [
                'id' => 50,
                'name' => 'Speelweek 50',
                'start_date' => '2025-12-15',
                'end_date' => '2025-12-21',
            ],
            [
                'id' => 51,
                'name' => 'Speelweek 51',
                'start_date' => '2025-12-22',
                'end_date' => '2025-12-28',
            ],
            [
                'id' => 52,
                'name' => 'Speelweek 52',
                'start_date' => '2025-12-29',
                'end_date' => '2026-01-04',
            ],
        ]);
    }
}
