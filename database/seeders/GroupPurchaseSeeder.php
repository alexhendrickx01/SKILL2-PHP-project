<?php
// Alex Hendrickx
namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class GroupPurchaseSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('groups_purchases')->insert([
            ['deadline' => '31-12-2025', 'active' => true],
            ['deadline' => '30-02-2025', 'active' => false],
        ]);
    }
}
