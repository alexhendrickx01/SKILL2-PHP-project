<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class MailSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('mails')->insert([
            [
                'name' => '1-Account',
                'subject' => 'Bevestiging Account Aanmaken',
                'content' => "Beste [naam],\n\nUw account is succesvol aangemaakt. U kunt nu inloggen op onze website en gebruikmaken van alle functies.\n\nMet vriendelijke groet,\nHet TTC Westel Team"
            ],
            [
                'name' => '1-Inschrijving',
                'subject' => 'Bevestiging Inschrijving',
                'content' => "Beste lid, \nUw inschrijving voor seizoen [jaar] is succesvol ontvangen. U ontvangt later meer details.\n\nMet vriendelijke groet,\nHet TTC Westel Team"
            ]
        ]);
    }
}
