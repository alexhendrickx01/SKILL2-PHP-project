<?php
//Senne Fabri - R0987051 & Omer Unlu
namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class TrainingTypeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('training_types')->insert(
            [
                ['name' => 'geleide training'],
                ['name' => 'vrije training']
            ]
        );
    }

}
