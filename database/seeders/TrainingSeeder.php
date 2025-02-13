<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class TrainingSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('trainings')->insert([
            ['trainings_dag_id' => 1, 'trainings_type_id' => 1, 'persoon_id' => 1, 'begintijd' => '08:00:00', 'eindtijd' => '10:00:00'],
            ['trainings_dag_id' => 2, 'trainings_type_id' => 2, 'persoon_id' => 2, 'begintijd' => '09:00:00', 'eindtijd' => '11:00:00'],
            ['trainings_dag_id' => 3, 'trainings_type_id' => 1, 'persoon_id' => 3, 'begintijd' => '10:00:00', 'eindtijd' => '12:00:00'],
            ['trainings_dag_id' => 4, 'trainings_type_id' => 2, 'persoon_id' => 4, 'begintijd' => '11:00:00', 'eindtijd' => '13:00:00'],
            ['trainings_dag_id' => 5, 'trainings_type_id' => 1, 'persoon_id' => 5, 'begintijd' => '12:00:00', 'eindtijd' => '14:00:00'],
            ['trainings_dag_id' => 6, 'trainings_type_id' => 2, 'persoon_id' => 6, 'begintijd' => '13:00:00', 'eindtijd' => '15:00:00'],
            ['trainings_dag_id' => 7, 'trainings_type_id' => 1, 'persoon_id' => 7, 'begintijd' => '14:00:00', 'eindtijd' => '16:00:00'],
            ['trainings_dag_id' => 8, 'trainings_type_id' => 2, 'persoon_id' => 8, 'begintijd' => '15:00:00', 'eindtijd' => '17:00:00'],
            ['trainings_dag_id' => 9, 'trainings_type_id' => 1, 'persoon_id' => 9, 'begintijd' => '16:00:00', 'eindtijd' => '18:00:00'],
            ['trainings_dag_id' => 10, 'trainings_type_id' => 2, 'persoon_id' => 10, 'begintijd' => '17:00:00', 'eindtijd' => '19:00:00'],
            ['trainings_dag_id' => 11, 'trainings_type_id' => 1, 'persoon_id' => 11, 'begintijd' => '18:00:00', 'eindtijd' => '20:00:00'],
            ['trainings_dag_id' => 12, 'trainings_type_id' => 2, 'persoon_id' => 12, 'begintijd' => '19:00:00', 'eindtijd' => '21:00:00'],
            ['trainings_dag_id' => 13, 'trainings_type_id' => 1, 'persoon_id' => 13, 'begintijd' => '20:00:00', 'eindtijd' => '22:00:00'],
            ['trainings_dag_id' => 14, 'trainings_type_id' => 2, 'persoon_id' => 14, 'begintijd' => '21:00:00', 'eindtijd' => '23:00:00'],
            ['trainings_dag_id' => 15, 'trainings_type_id' => 1, 'persoon_id' => 15, 'begintijd' => '22:00:00', 'eindtijd' => '00:00:00'],
        ]);
    }
}
