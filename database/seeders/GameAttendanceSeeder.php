<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class GameAttendanceSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('game_attendances')->insert([
            [
                'user_id' => 6,
                'team_id' => 1,
                'play_week_id' => 1,
                 'attendance' => true,
                'remark' => 'Ik kan woensdag niet maar wel zaterdag',
            ],[
                'user_id' => 7,
                'team_id' => 2,
                'play_week_id' => 2,
                'attendance' => true,
                'remark' => '',
            ],[
                'user_id' => 8,
                'team_id' => 1,
                'play_week_id' => 2,
                'attendance' => true,
                'remark' => 'Ik kan zaterdag niet',
            ],[
                'user_id' => 9,
                'team_id' => 3,
                'play_week_id' => 3,
                'attendance' => true,
                'remark' => '',
            ],[
                'user_id' => 10,
                'team_id' => 3,
                'play_week_id' => 3,
                'attendance' => true,
                'remark' => '',
            ],[
                'user_id' =>11,
                'team_id' => 4,
                'play_week_id' => 4,
                'attendance' => true,
                'remark' => '',
            ],[
                'user_id' => 12,
                'team_id' => 4,
                'play_week_id' => 4,
                'attendance' => true,
                'remark' => '',
            ],
        ]);
    }
}
