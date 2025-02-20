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
                ['name' => 'A*',      'created_at' => now()],
                ['name' => 'A0',      'created_at' => now()],
                ['name' => 'A2',      'created_at' => now()],
                ['name' => 'A4',      'created_at' => now()],
                ['name' => 'A6',      'created_at' => now()],
                ['name' => 'B*',      'created_at' => now()],
                ['name' => 'B0',      'created_at' => now()],
                ['name' => 'B2',      'created_at' => now()],
                ['name' => 'B4',      'created_at' => now()],
                ['name' => 'B6',      'created_at' => now()],
                ['name' => 'C*',      'created_at' => now()],
                ['name' => 'C0',      'created_at' => now()],
                ['name' => 'C2',      'created_at' => now()],
                ['name' => 'C4',      'created_at' => now()],
                ['name' => 'C6',      'created_at' => now()],
                ['name' => 'D*',      'created_at' => now()],
                ['name' => 'D0',      'created_at' => now()],
                ['name' => 'D2',      'created_at' => now()],
                ['name' => 'D4',      'created_at' => now()],
                ['name' => 'D6',      'created_at' => now()],
                ['name' => 'E*',      'created_at' => now()],
                ['name' => 'E0',      'created_at' => now()],
                ['name' => 'E2',      'created_at' => now()],
                ['name' => 'E4',      'created_at' => now()],
                ['name' => 'E6',      'created_at' => now()],
            ]
        );
    }
}
