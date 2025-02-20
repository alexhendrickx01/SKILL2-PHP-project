<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class TeamSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('teams')->insert([
            [
                'team_id' => 1,
                'name' => 'A',
            ],
            [
                'team_id' => 2,
                'name' => 'B',
            ],
            [
                'team_id' => 3,
                'name' => 'C',
            ],
            [
                'team_id' => 4,
                'name' => 'D',
            ],
            [
                'team_id' => 5,
                'name' => 'E',
            ],
        ]);
    }
}
