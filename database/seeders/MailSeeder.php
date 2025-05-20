<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class MailSeeder extends Seeder
{
    // Youssouf Nait Salah - r1011105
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
            ],
            [
                'name' => '2-Account',
                'subject' => 'Wachtwoord veranderen',
                'content' => "Beste lid,\nWe hebben een verzoek ontvangen om het wachtwoord van uw TTC Westel-account te resetten. Als u dit verzoek niet heeft ingediend, kunt u deze e-mail negeren.\nUw resetcode: [XXXX]\nDeze code is 24 uur geldig en kan slechts één keer worden gebruikt. Voer de code in op de wachtwoord-resetpagina van onze website om een nieuw wachtwoord in te stellen.\n\nMet vriendelijke groet,\nHet TTC Westel Team"
            ],
            [
                'name' => '1-Materiaal',
                'subject' => 'Materiaal Aangekocht',
                'content' => "Beste lid,\n\nUw bestelling van het materiaal: [beschrijving] is succesvol verwerkt. Gelieve de terugbetaling zo snel mogelijk te doen als dit lukt.\n\nMet vriendelijke groet,\nHet TTC Westel Team"
            ],
            [
                'name' => '1-Training',
                'subject' => 'Geplande Training',
                'content' => "Beste lid,\n\nWij willen u graag informeren dat er een nieuwe training is ingepland en dat u hierbij bent ingedeeld.\n\n📅 Datum: [datum]\n🕒 Tijd: [begintijd] - [eindtijd]\n\nZorg ervoor dat u op tijd aanwezig bent en het nodige materiaal bij u heeft.\n\nWij kijken ernaar uit om u tijdens de training te zien!\n\nMet vriendelijke groet,\nHet TTC Westel Team"
            ],
            [
                'name' => '2-Inschrijving',
                'subject' => 'Goedkeuring inschrijving',
                'content' => "Beste lid,\n\nUw inschrijving voor het seizoen [jaar] is officieel goedgekeurd. Wij kijken ernaar uit om u binnenkort te verwelkomen!\n\nWat u moet weten:\n📅 Begin datum: [beginDatum], Eind datum [eindDatum]\n\nVoor verdere updates of wijzigingen ontvangt u nog een aparte e-mail.\n\nMet vriendelijke groet,\nHet TTC Westel Team"
            ],
            [
                'name' => '1-Ploeg opstelling',
                'subject' => 'Ploeg Verdeling',
                'content' => "Beste lid,\n\nDe ploeg selectie voor [wedstrijd] is afgerond. U zit in de ploeg [ploegnaam].\n\nMet vriendelijke groet,\nHet TTC Westel Team"
            ]
        ]);
    }
}
