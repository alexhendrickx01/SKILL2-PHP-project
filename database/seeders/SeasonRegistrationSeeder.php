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
            $registrationDate = now()->toDateString();
            $approvalDate = now()->addDay()->toDateString(); // $approvalDate adds 1 day to the current date
        }
        DB::table('season_registrations')->insert([
            'user_id' => 2,
            'season_id' => 2,
            'description' => 'this is dummy code',
            'payment_date' => now()->toDateString(),
            'registration_date' => now()->toDateString(),
            'approval_date' => now()->addDay()->toDateString(),
            'ranking_id' => $rankings->random(),
            'season_type_id' => $season_types->random(),
        ]);
        DB::table('season_registrations')->insert([
            'user_id' => 1,
            'season_id' => 10,
            'description' => 'this is dummy code',
            'payment_date' => now(),
            'registration_date' => now()->toDateString(),
            'approval_date' => now(),
            'ranking_id' => $rankings->random(),
            'season_type_id' => $season_types->random(),
        ]);
        DB::table('season_registrations')->insert([
            'user_id' => 3,
            'season_id' => 10,
            'description' => 'this is dummy code',
            'payment_date' => now()->toDateString(),
            'registration_date' => now()->toDateString(),
            'approval_date' => null,
            'ranking_id' => $rankings->random(),
            'season_type_id' => $season_types->random(),
        ]);

        $registrations = [];

        for ($userId = 8; $userId <= 38; $userId++) {
            $registrations[] = [
                'user_id' => $userId,
                'season_id' => 10,
                'description' => 'current members of TTC Westel',
                'payment_date' => now()->toDateString(),
                'registration_date' => now()->toDateString(),
                'approval_date' => null,
                'ranking_id' => 10, // C2
                'season_type_id' => 3, // competitve
            ];
        }
        DB::table('season_registrations')->insert($registrations);
    }
}
