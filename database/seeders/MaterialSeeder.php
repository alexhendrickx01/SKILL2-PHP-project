<?php
// Alex Hendrickx
namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class MaterialSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('materials')->insert([
            ['description' => 'Pingpong palet A klasse'],
            ['description' => 'pingpong balletjes 20'],
            ['description' => 'pingpong balletjes 20'],
        ]);
    }
}
