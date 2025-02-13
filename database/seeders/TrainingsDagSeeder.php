<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class TrainingsDagSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('trainings_dags')->insert(
            [
                ['datum' => '30/03/2025'],
                ['datum' => '02/04/2025'],
                ['datum' => '10/04/2025'],
                ['datum' => '15/04/2025'],
                ['datum' => '20/04/2025'],
                ['datum' => '25/04/2025'],
                ['datum' => '01/05/2025'],
                ['datum' => '05/05/2025'],
                ['datum' => '10/05/2025'],
                ['datum' => '15/05/2025'],
                ['datum' => '20/05/2025'],
                ['datum' => '25/05/2025'],
                ['datum' => '30/05/2025'],
                ['datum' => '05/06/2025'],
                ['datum' => '10/06/2025'],
                ['datum' => '15/06/2025'],
                ['datum' => '20/06/2025'],
                ['datum' => '25/06/2025'],
                ['datum' => '30/06/2025'],
                ['datum' => '05/07/2025'],
            ]
        );
    }
}
