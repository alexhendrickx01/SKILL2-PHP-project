<?php
//Senne Fabri - R0987051 & Omer Unlu
namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class TrainingSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('trainings')->insert([
            ['training_day_id' => 1, 'training_type_id' => 1, 'user_id' => 3, 'startTime' => '18:30', 'endTime' => '20:00'],
            ['training_day_id' => 2, 'training_type_id' => 2, 'user_id' => 3, 'startTime' => '18:30', 'endTime' => '20:00'],
            ['training_day_id' => 3, 'training_type_id' => 1, 'user_id' => 3, 'startTime' => '18:30', 'endTime' => '20:00'],
            ['training_day_id' => 4, 'training_type_id' => 2, 'user_id' => 5, 'startTime' => '18:30', 'endTime' => '20:00'],
            ['training_day_id' => 5, 'training_type_id' => 1, 'user_id' => 3, 'startTime' => '18:30', 'endTime' => '20:00'],
            ['training_day_id' => 6, 'training_type_id' => 2, 'user_id' => 3, 'startTime' => '18:30', 'endTime' => '20:00'],
            ['training_day_id' => 7, 'training_type_id' => 1, 'user_id' => 5, 'startTime' => '18:30', 'endTime' => '20:00'],
            ['training_day_id' => 8, 'training_type_id' => 2, 'user_id' => 3, 'startTime' => '18:30', 'endTime' => '20:00'],
            ['training_day_id' => 9, 'training_type_id' => 1, 'user_id' => 3, 'startTime' => '18:30', 'endTime' => '20:00'],
            ['training_day_id' => 10, 'training_type_id' => 2, 'user_id' => 3, 'startTime' => '18:30', 'endTime' => '20:00'],
            ['training_day_id' => 11, 'training_type_id' => 1, 'user_id' => 3, 'startTime' => '18:30', 'endTime' => '20:00'],
            ['training_day_id' => 12, 'training_type_id' => 2, 'user_id' => 5, 'startTime' => '18:30', 'endTime' => '20:00'],
            ['training_day_id' => 13, 'training_type_id' => 1, 'user_id' => 3, 'startTime' => '18:30', 'endTime' => '20:00'],
            ['training_day_id' => 14, 'training_type_id' => 2, 'user_id' => 3, 'startTime' => '18:30', 'endTime' => '20:00'],
            ['training_day_id' => 15, 'training_type_id' => 1, 'user_id' => 5, 'startTime' => '18:30', 'endTime' => '20:00'],
        ]);
    }

}
