<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PlayWeekTeamSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('play_week_teams')->insert([
            [
                'play_week_id' => 1,
                'team_id' => 1,
                'play_day' => '2025-01-10',
                'play_hour' => '20:00:00',
                'home' => false,
                'opponent_id' => 1,
            ],
            [
                'play_week_id' => 1,
                'team_id' => 2,
                'play_day' => '2025-01-11',
                'play_hour' => '19:00:00',
                'home' => false,
                'opponent_id' => 2,
            ],
            [
                'play_week_id' => 2,
                'team_id' => 3,
                'play_day' => '2025-01-17',
                'play_hour' => '20:00:00',
                'home' => true,
                'opponent_id' => 3,
            ],
            [
                'play_week_id' => 2,
                'team_id' => 4,
                'play_day' => '2025-01-18',
                'play_hour' => '19:00:00',
                'home' => false,
                'opponent_id' => 4,
            ],
            [
                'play_week_id' => 3,
                'team_id' => 2,
                'play_day' => '2025-01-24',
                'play_hour' => '20:00:00',
                'home' => false,
                'opponent_id' => 5,
            ],
            [
                'play_week_id' => 5,
                'team_id' => 5,
                'play_day' => '2025-02-07',
                'play_hour' => '20:00:00',
                'home' => false,
                'opponent_id' => 10,
            ],
            [
                'play_week_id' => 5,
                'team_id' => 1,
                'play_day' => '2025-02-08',
                'play_hour' => '19:00:00',
                'home' => false,
                'opponent_id' => 6,
            ],
            [
                'play_week_id' => 6,
                'team_id' => 4,
                'play_day' => '2025-02-14',
                'play_hour' => '20:00:00',
                'home' => true,
                'opponent_id' => 9,
            ],
            [
                'play_week_id' => 6,
                'team_id' => 2,
                'play_day' => '2025-02-15',
                'play_hour' => '19:00:00',
                'home' => true,
                'opponent_id' => 7,
            ],
            [
                'play_week_id' =>7,
                'team_id' => 3,
                'play_day' => '2025-02-21',
                'play_hour' => '20:00:00',
                'home' => false,
                'opponent_id' => 3,
            ],
            [
                'play_week_id' => 7,
                'team_id' => 4,
                'play_day' => '2025-02-22',
                'play_hour' => '19:00:00',
                'home' => false,
                'opponent_id' => 8,
            ],
            [
                'play_week_id' => 9,
                'team_id' => 2,
                'play_day' => '2025-03-07',
                'play_hour' => '20:00:00',
                'home' => true,
                'opponent_id' => 3,
            ],
            [
                'play_week_id' => 9,
                'team_id' => 1,
                'play_day' => '2025-03-08',
                'play_hour' => '19:00:00',
                'home' => true,
                'opponent_id' => 10,
            ],
            [
                'play_week_id' =>10,
                'team_id' => 1,
                'play_day' => '2025-03-14',
                'play_hour' => '20:00:00',
                'home' => false,
                'opponent_id' => 1,
            ],
            [
                'play_week_id' => 10,
                'team_id' => 5,
                'play_day' => '2025-03-15',
                'play_hour' => '19:00:00',
                'home' => false,
                'opponent_id' => 2,
            ],
            [
                'play_week_id' => 11,
                'team_id' => 4,
                'play_day' => '2025-03-22',
                'play_hour' => '19:00:00',
                'home' => false,
                'opponent_id' => 9,
            ],
            [
                'play_week_id' => 12,
                'team_id' => 5,
                'play_day' => '2025-03-28',
                'play_hour' => '20:00:00',
                'home' => true,
                'opponent_id' => 10,
            ],
            [
                'play_week_id' => 12,
                'team_id' => 1,
                'play_day' => '2025-03-29',
                'play_hour' => '19:00:00',
                'home' => false,
                'opponent_id' => 5,
            ],
            [
                'play_week_id' => 13,
                'team_id' => 2,
                'play_day' => '2025-04-04',
                'play_hour' => '20:00:00',
                'home' => false,
                'opponent_id' => 3,
            ],
            [
                'play_week_id' => 13,
                'team_id' => 3,
                'play_day' => '2025-04-05',
                'play_hour' => '19:00:00',
                'home' => false,
                'opponent_id' => 4,
            ],
            [
                'play_week_id' => 14,
                'team_id' => 3,
                'play_day' => '2025-04-11',
                'play_hour' => '20:00:00',
                'home' => false,
                'opponent_id' => 3,
            ],
            [
                'play_week_id' => 14,
                'team_id' => 4,
                'play_day' => '2025-04-12',
                'play_hour' => '19:00:00',
                'home' => false,
                'opponent_id' => 6,
            ],
        ]);
    }
}
