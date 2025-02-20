<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class TrainingAttendanceSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('training_attendances')->insert([
            ['training_day_id' => 1, 'user_id' => 1, 'training_type_id' => 1, 'comment' => 'Goede training!'],
            ['training_day_id' => 1, 'user_id' => 3, 'training_type_id' => 2, 'comment' => 'Zware sessie'],
            ['training_day_id' => 1, 'user_id' => 5, 'training_type_id' => 1, 'comment' => null],
            ['training_day_id' => 1, 'user_id' => 7, 'training_type_id' => 2, 'comment' => 'Leuke sfeer!'],
            ['training_day_id' => 1, 'user_id' => 9, 'training_type_id' => 1, 'comment' => 'Veel geleerd'],

            ['training_day_id' => 2, 'user_id' => 2, 'training_type_id' => 2, 'comment' => null],
            ['training_day_id' => 2, 'user_id' => 4, 'training_type_id' => 1, 'comment' => 'Goede feedback gekregen'],
            ['training_day_id' => 2, 'user_id' => 6, 'training_type_id' => 2, 'comment' => 'Intens maar nuttig'],
            ['training_day_id' => 2, 'user_id' => 8, 'training_type_id' => 1, 'comment' => null],
            ['training_day_id' => 2, 'user_id' => 10, 'training_type_id' => 2, 'comment' => 'Veel cardio vandaag'],

            ['training_day_id' => 3, 'user_id' => 11, 'training_type_id' => 1, 'comment' => 'Volgende keer zwaarder!'],
            ['training_day_id' => 3, 'user_id' => 12, 'training_type_id' => 2, 'comment' => null],
            ['training_day_id' => 3, 'user_id' => 13, 'training_type_id' => 1, 'comment' => 'Toptrainer'],
            ['training_day_id' => 3, 'user_id' => 14, 'training_type_id' => 2, 'comment' => 'Pittig, maar goed!'],
            ['training_day_id' => 3, 'user_id' => 15, 'training_type_id' => 1, 'comment' => 'Voelde me sterk'],
        ]);
    }
}
