<?php
//Senne Fabri - R0987051 & Omer Unlu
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
            ['date' => '2025-03-31'],
            ['date' => '2025-04-02'],
            ['date' => '2025-04-09'],
            ['date' => '2025-04-16'],
            ['date' => '2025-04-21'],
            ['date' => '2025-04-23'],
            ['date' => '2025-04-30'],
            ['date' => '2025-05-05'],
            ['date' => '2025-05-07'],
            ['date' => '2025-05-14'],
            ['date' => '2025-05-19'],
            ['date' => '2025-05-26'],
            ['date' => '2025-05-28'],
            ['date' => '2025-06-04'],
            ['date' => '2025-06-09'],
            ['date' => '2025-06-16'],
            ['date' => '2025-06-18'],
            ['date' => '2025-06-25'],
            ['date' => '2025-06-30'],
            ['date' => '2025-07-02'],
        ]);
    }
}
