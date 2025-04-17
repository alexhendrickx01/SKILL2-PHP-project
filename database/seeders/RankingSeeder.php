<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class RankingSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('rankings')->insert(
            [
                ['name' => 'A0',    'player_index'=> 0 ,      'created_at' => now()],
                ['name' => 'A2',    'player_index'=> 0 ,      'created_at' => now()],
                ['name' => 'A4',    'player_index'=> 0 ,      'created_at' => now()],
                ['name' => 'A6',    'player_index'=> 0 ,      'created_at' => now()],
                ['name' => 'B0',    'player_index'=> 0 ,      'created_at' => now()],
                ['name' => 'B2',    'player_index'=> 0 ,      'created_at' => now()],
                ['name' => 'B4',    'player_index'=> 0 ,      'created_at' => now()],
                ['name' => 'B6',    'player_index'=> 0 ,      'created_at' => now()],
                ['name' => 'C0',    'player_index'=> 0 ,      'created_at' => now()],
                ['name' => 'C2',    'player_index'=> 2 ,      'created_at' => now()],
                ['name' => 'C4',    'player_index'=> 0 ,      'created_at' => now()],
                ['name' => 'C6',    'player_index'=> 0 ,      'created_at' => now()],
                ['name' => 'D0',    'player_index'=> 8 ,      'created_at' => now()],
                ['name' => 'D2',    'player_index'=> 11 ,      'created_at' => now()],
                ['name' => 'D4',    'player_index'=> 12 ,      'created_at' => now()],
                ['name' => 'D6',    'player_index'=> 13 ,      'created_at' => now()],
                ['name' => 'E0',    'player_index'=> 14 ,      'created_at' => now()],
                ['name' => 'E2',    'player_index'=> 17 ,      'created_at' => now()],
                ['name' => 'E4',    'player_index'=> 22 ,      'created_at' => now()],
                ['name' => 'E6',    'player_index'=> 27 ,      'created_at' => now()],
                ['name' => 'NG',    'player_index'=> 32 ,      'created_at' => now()],
            ]
        );
    }
}
