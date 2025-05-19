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
                'play_day' => '2025-05-10',
                'play_hour' => '18:00:00',
                'home' => true,
                'opponent_id' => 1,
            ],
            [
                'play_week_id' => 1,
                'team_id' => 2,
                'play_day' => '2025-05-10',
                'play_hour' => '19:00:00',
                'home' => true,
                'opponent_id' => 1,
            ],
            [
                'play_week_id' => 2,
                'team_id' => 3,
                'play_day' => '2025-01-09',
                'play_hour' => '20:00:00',
                'home' => false,
                'opponent_id' => 3,
            ],
            [
                'play_week_id' => 3,
                'team_id' => 2,
                'play_day' => '2025-01-16',
                'play_hour' => '19:30:00',
                'home' => true,
                'opponent_id' => 7,
            ],
            [
                'play_week_id' => 4,
                'team_id' => 5,
                'play_day' => '2025-01-23',
                'play_hour' => '17:45:00',
                'home' => false,
                'opponent_id' => 10,
            ],
            [
                'play_week_id' => 5,
                'team_id' => 4,
                'play_day' => '2025-01-30',
                'play_hour' => '21:15:00',
                'home' => true,
                'opponent_id' => 9,
            ],
            [
                'play_week_id' => 5,
                'team_id' => 3,
                'play_day' => '2025-01-30',
                'play_hour' => '21:15:00',
                'home' => true,
                'opponent_id' => 3,
            ],
        ]);
    }
}
