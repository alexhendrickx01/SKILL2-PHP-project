<?php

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
            ['training_day_id' => 1, 'training_type_id' => 1, 'user_id' => 1, 'startTime' => '08:00:00', 'endTime' => '10:00:00'],
            ['training_day_id' => 2, 'training_type_id' => 2, 'user_id' => 2, 'startTime' => '09:00:00', 'endTime' => '11:00:00'],
            ['training_day_id' => 3, 'training_type_id' => 1, 'user_id' => 3, 'startTime' => '10:00:00', 'endTime' => '12:00:00'],
            ['training_day_id' => 4, 'training_type_id' => 2, 'user_id' => 4, 'startTime' => '11:00:00', 'endTime' => '13:00:00'],
            ['training_day_id' => 5, 'training_type_id' => 1, 'user_id' => 5, 'startTime' => '12:00:00', 'endTime' => '14:00:00'],
            ['training_day_id' => 6, 'training_type_id' => 2, 'user_id' => 6, 'startTime' => '13:00:00', 'endTime' => '15:00:00'],
            ['training_day_id' => 7, 'training_type_id' => 1, 'user_id' => 7, 'startTime' => '14:00:00', 'endTime' => '16:00:00'],
            ['training_day_id' => 8, 'training_type_id' => 2, 'user_id' => 8, 'startTime' => '15:00:00', 'endTime' => '17:00:00'],
            ['training_day_id' => 9, 'training_type_id' => 1, 'user_id' => 9, 'startTime' => '16:00:00', 'endTime' => '18:00:00'],
            ['training_day_id' => 10, 'training_type_id' => 2, 'user_id' => 10, 'startTime' => '17:00:00', 'endTime' => '19:00:00'],
            ['training_day_id' => 11, 'training_type_id' => 1, 'user_id' => 11, 'startTime' => '18:00:00', 'endTime' => '20:00:00'],
            ['training_day_id' => 12, 'training_type_id' => 2, 'user_id' => 12, 'startTime' => '19:00:00', 'endTime' => '21:00:00'],
            ['training_day_id' => 13, 'training_type_id' => 1, 'user_id' => 13, 'startTime' => '20:00:00', 'endTime' => '22:00:00'],
            ['training_day_id' => 14, 'training_type_id' => 2, 'user_id' => 14, 'startTime' => '21:00:00', 'endTime' => '23:00:00'],
            ['training_day_id' => 15, 'training_type_id' => 1, 'user_id' => 15, 'startTime' => '22:00:00', 'endTime' => '00:00:00'],
        ]);
    }

}
