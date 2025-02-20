<?php

namespace Database\Seeders;

use App\Models\Opponent;
use App\Models\PlayWeek;
use App\Models\SeasonRegistration;
use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            TypeSeeder::class,
            UserSeeder::class,

            SeasonTypeSeeder::class,
            SeasonSeeder::class,
            RankingSeeder::class,
            SeasonRegistrationSeeder::class,
            PriceSeeder::class,

            MaterialSeeder::class,
            GroupPurchaseSeeder::class,
            PersonGroupPurchaseSeeder::class,

            TrainingTypeSeeder::class,
            TrainingDaySeeder::class,
            TrainingSeeder::class,
            TrainingAttendanceSeeder::class,

            PlayWeekSeeder::class,
            TeamSeeder::class,
            OpponentSeeder::class,
            PlayWeekTeamSeeder::class,
            OpponentPersonSeeder::class,
            SelectionSeeder::class,
            GameAttendanceSeeder::class,
            GameSeeder::class,

            MailSeeder::class,
            ParameterSeeder::class,
        ]);
    }
}
