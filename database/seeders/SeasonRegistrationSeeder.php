<?php

namespace Database\Seeders;

use App\Models\Season;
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



        /*
         * Insert +30 records, so current members of TTC Westel have correct ranking
         * instead of all ranking_id = 10
         */
        $registrations = [];
        $activeSeasonId = Season::getActiveSeasonId();

        // Define the rank mapping
        $rankMapping = [
            ['range' => range(8, 9), 'ranking_id' => 10], // C2
            ['range' => range(10, 15), 'ranking_id' => 13], // D0
            ['range' => range(16, 18), 'ranking_id' => 14], // D2
            ['range' => [19], 'ranking_id' => 15], // D4
            ['range' => [20], 'ranking_id' => 16], // D6
            ['range' => [21], 'ranking_id' => 17], // E0
            ['range' => range(22, 24), 'ranking_id' => 18], // E2
            ['range' => range(25, 29), 'ranking_id' => 19], // E4
            ['range' => range(30, 34), 'ranking_id' => 20], // E6
            ['range' => range(35, 39), 'ranking_id' => 21], // NG
        ];

        // Loop through users and assign correct rank
        for ($userId = 8; $userId <= 39; $userId++) {
            $rankingId = null;

            // Find the correct ranking_id for the user
            foreach ($rankMapping as $rank) {
                if (in_array($userId, $rank['range'])) {
                    $rankingId = $rank['ranking_id'];
                    break;
                }
            }
            $registrations[] = [
                'user_id' => $userId,
                'season_id' => $activeSeasonId, // Use the dynamically retrieved active season ID
                'description' => 'current members of TTC Westel',
                'payment_date' => null,
                'registration_date' => now()->toDateString(),
                'approval_date' => now()->toDateString(),
                'ranking_id' => $rankingId,
                'season_type_id' => 3, // competitive
            ];
        }
        DB::table('season_registrations')->insert($registrations);
    }
}
