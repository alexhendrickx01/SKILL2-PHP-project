<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class OpponentPersonSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('opponent_people')->insert([
            [
                'opponent_person_id' => 1,
                'first_name' => 'Jhon',
                'last_name' => 'Doe',
                'opponent_id' => 1,
            ],[
                'opponent_person_id' => 2,
                'first_name' => 'Alex',
                'last_name' => 'Carter',
                'opponent_id' => 1,
            ],[
                'opponent_person_id' => 3,
                'first_name' => 'Emily',
                'last_name' => 'Harrison',
                'opponent_id' => 1,
            ],[
                'opponent_person_id' => 4,
                'first_name' => 'Levi',
                'last_name' => 'Ackerman',
                'opponent_id' => 2,
            ],[
                'opponent_person_id' => 5,
                'first_name' => 'George',
                'last_name' => 'Mitchell',
                'opponent_id' => 2,
            ],[
                'opponent_person_id' => 6,
                'first_name' => 'Jacob',
                'last_name' => 'Mitchell',
                'opponent_id' => 2,
            ],[
                'opponent_person_id' => 7,
                'first_name' => 'Robert',
                'last_name' => 'Robertson',
                'opponent_id' => 2,
            ],[
                'opponent_person_id' => 8,
                'first_name' => 'Bob',
                'last_name' => 'Marley',
                'opponent_id' => 3,
            ],[
                'opponent_person_id' => 9,
                'first_name' => 'Cole',
                'last_name' => 'Markman',
                'opponent_id' => 3,
            ],[
                'opponent_person_id' => 10,
                'first_name' => 'Peter',
                'last_name' => 'Lan',
                'opponent_id' => 3,
            ],
        ]);
    }
}
