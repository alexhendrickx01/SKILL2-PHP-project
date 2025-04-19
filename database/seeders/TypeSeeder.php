<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class TypeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('types')->insert(
            [
                ['name' => 'gebruiker',      'created_at' => now()],
                ['name' => 'kandidaatlid', 'created_at' => now()],
                ['name' => 'lid',      'created_at' => now()],
                ['name' => 'trainer',      'created_at' => now()],
                ['name' => 'interclubleider',      'created_at' => now()],
                ['name' => 'bestuurslid',      'created_at' => now()],
                ['name' => 'voorzitter',      'created_at' => now()],
            ]
        );
    }
}
