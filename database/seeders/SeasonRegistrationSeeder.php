<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class SeasonRegistrationSeeder extends Seeder
{
    public function run(): void
    {
        $users = DB::table('users')->pluck('id');
        $seasons = DB::table('seasons')->pluck('id');
        $rankings = DB::table('rankings')->pluck('id');
        $season_types = DB::table('season_types')->pluck('id');

        foreach (range(1, 10) as $index) {
            $registrationDate = now();
            $approvalDate = now()->addDay(); // $approvalDate adds 1 day to the current date

            DB::table('season_registrations')->insert([
                'user_id' => $users->random(),
                'season_id' => $seasons->random(),
                'description' => Str::random(10),
                'paymentDate' => true,
                'registrationDate' =>$registrationDate,
                'approvalDate' => $approvalDate,
                'ranking_id' => $rankings->random(),
                'seasonType_id' => $season_types->random(),
                'created_at' => now(),
            ]);
        }
    }
}
