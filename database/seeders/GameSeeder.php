<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class GameSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('games')->insert([
            [
                'game_id' => 1,
                'selection_id' => 1,
                'away_score' => 3,
                'home_score' => 6,
                'order' => 2,
                'opponent_person_id' => 1,
            ],[
                'game_id' => 2,
                'selection_id' => 2,
                'away_score' => 8,
                'home_score' => 2,
                'order' => 3,
                'opponent_person_id' => 2,
            ],[
                'game_id' => 3,
                'selection_id' => 3,
                'away_score' => 10,
                'home_score' => 4,
                'order' => 1,
                'opponent_person_id' => 3,
            ],[
                'game_id' => 4,
                'selection_id' => 4,
                'away_score' => 8,
                'home_score' => 4,
                'order' => 6,
                'opponent_person_id' => 4,
            ],[
                'game_id' => 5,
                'selection_id' => 5,
                'away_score' => 12,
                'home_score' => 16,
                'order' => 5,
                'opponent_person_id' => 5,
            ],
        ]);
    }
}
