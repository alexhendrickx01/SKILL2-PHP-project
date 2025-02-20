<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SelectionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('selections')->insert([
            [
                'selection_id' => 1,
                'user_id' => 1,
                'team_id' => 1,
                'play_week_id' => 1,
            ],[
                'selection_id' => 2,
                'user_id' => 2,
                'team_id' => 2,
                'play_week_id' => 2,
            ],[
                'selection_id' => 3,
                'user_id' => 3,
                'team_id' => 3,
                'play_week_id' => 3,
            ],[
                'selection_id' => 4,
                'user_id' => 4,
                'team_id' => 4,
                'play_week_id' => 4,
            ],[
                'selection_id' => 5,
                'user_id' => 5,
                'team_id' => 5,
                'play_week_id' => 5,
            ],
        ]);
    }
}
