<?php
// Alex Hendrickx
namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PersonGroupPurchaseSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('person_groups_purchases')->insert([
            ['person_id' => 1, 'group_purchase_id' => 1, 'material_id' => 1, 'quantity' => 1, 'paid' => false, 'price' => 30.00],
            ['person_id' => 2, 'group_purchase_id' => 2, 'material_id' => 2, 'quantity' => 1, 'paid' => true, 'price' => 15.00],
        ]);
    }
}
