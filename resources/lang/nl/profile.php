<?php

return [
    'title' => 'Account Instellingen',
    'sections' => [
        'profile_information' => [
            'title' => 'Profielinformatie',
            'description' => 'Werk je profielgegevens bij.',
            'form' => [
                'name' => 'Naam',
                'email' => 'E-mailadres',
                'photo' => 'Profielfoto',
                'photo_helper' => 'Kies een nieuwe foto die je huidige foto zal vervangen.',
                'remove_photo' => 'Verwijder foto'
            ]
        ],
        // Andere secties kunnen hier worden toegevoegd
    ],
    'buttons' => [
        'save' => 'Opslaan',
        'saved' => 'Opgeslagen',
        'cancel' => 'Annuleren'
    ]
];
