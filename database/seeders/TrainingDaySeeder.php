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
        DB::table('training_days')->insert(
            [
                ['date' => '30/03/2025'],
                ['date' => '02/04/2025'],
                ['date' => '10/04/2025'],
                ['date' => '15/04/2025'],
                ['date' => '20/04/2025'],
                ['date' => '25/04/2025'],
                ['date' => '01/05/2025'],
                ['date' => '05/05/2025'],
                ['date' => '10/05/2025'],
                ['date' => '15/05/2025'],
                ['date' => '20/05/2025'],
                ['date' => '25/05/2025'],
                ['date' => '30/05/2025'],
                ['date' => '05/06/2025'],
                ['date' => '10/06/2025'],
                ['date' => '15/06/2025'],
                ['date' => '20/06/2025'],
                ['date' => '25/06/2025'],
                ['date' => '30/06/2025'],
                ['date' => '05/07/2025']
            ]);
    }
}
