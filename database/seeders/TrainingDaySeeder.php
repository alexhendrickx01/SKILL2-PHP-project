<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class TrainingDaySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('training_days')->insert([
            ['date' => '2025-03-30'],
            ['date' => '2025-04-02'],
            ['date' => '2025-04-10'],
            ['date' => '2025-04-15'],
            ['date' => '2025-04-20'],
            ['date' => '2025-04-25'],
            ['date' => '2025-05-01'],
            ['date' => '2025-05-05'],
            ['date' => '2025-05-10'],
            ['date' => '2025-05-15'],
            ['date' => '2025-05-20'],
            ['date' => '2025-05-25'],
            ['date' => '2025-05-30'],
            ['date' => '2025-06-05'],
            ['date' => '2025-06-10'],
            ['date' => '2025-06-15'],
            ['date' => '2025-06-20'],
            ['date' => '2025-06-25'],
            ['date' => '2025-06-30'],
            ['date' => '2025-07-05'],
        ]);
    }
}
