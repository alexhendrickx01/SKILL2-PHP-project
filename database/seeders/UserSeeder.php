<?php

namespace Database\Seeders;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('users')->insert(
            [
                [
                    'first_name' => 'Geen trainer',
                    'last_name' => 'Test',
                    'email' => 'gebruiker@test.com',
                    'telephone_number' => '+32411111111',
                    'password' => Hash::make('1234'),
                    'type_id' => 1,
                    'active' => True,
                    'created_at' => now(),
                ],
                [
                    'first_name' => 'Lid',
                    'last_name' => 'Test',
                    'email' => 'lid@test.com',
                    'password' => Hash::make('1234'),
                    'telephone_number' => '+32422222222',
                    'type_id' => 3,
                    'active' => False,
                    'created_at' => now(),
                ],
                [
                    'first_name' => 'Trainer',
                    'last_name' => 'Test',
                    'email' => 'trainer@test.com',
                    'telephone_number' => '+32433333333',
                    'password' => Hash::make('1234'),
                    'type_id' => 4,
                    'active' => True,
                    'created_at' => now(),
                ],
                [
                    'first_name' => 'Interclubleider',
                    'last_name' => 'Test',
                    'email' => 'leider@test.com',
                    'telephone_number' => '+32444444444',
                    'password' => Hash::make('1234'),
                    'type_id' => 5,
                    'active' => True,
                    'created_at' => now(),
                ],
                [
                    'first_name' => 'Basje',
                    'last_name' => 'Test',
                    'email' => 'basje@test.com',
                    'telephone_number' => '+32411111112',
                    'password' => Hash::make('1234'),
                    'type_id' => 4,
                    'active' => True,
                    'created_at' => now(),
                ],
                [
                    'first_name' => 'Bestuurslid',
                    'last_name' => 'Test',
                    'email' => 'bestuurslid@test.com',
                    'telephone_number' => '+32455555555',
                    'password' => Hash::make('1234'),
                    'type_id' => 6,
                    'active' => True,
                    'created_at' => now(),
                ],
                [
                    'first_name' => 'Voorzitter',
                    'last_name' => 'Test',
                    'email' => 'voorzitter@test.com',
                    'telephone_number' => '+32466666666',
                    'password' => Hash::make('1234'),
                    'type_id' => 7,
                    'active' => True,
                    'created_at' => now(),
                ],

                [ 'first_name' => 'Jan', 'last_name' => 'Veris', 'email' => 'jan@test.com', 'telephone_number' => '+32400000001', 'password' => Hash::make('1234'), 'type_id' => 3, 'active' => true, 'created_at' => now() ],
                [ 'first_name' => 'Tommy', 'last_name' => 'Voet', 'email' => 'tommy@test.com', 'telephone_number' => '+32400000002', 'password' => Hash::make('1234'), 'type_id' => 3, 'active' => true, 'created_at' => now() ],
                [ 'first_name' => 'Martijn', 'last_name' => 'Claes', 'email' => 'martijn@test.com', 'telephone_number' => '+32400000003', 'password' => Hash::make('1234'), 'type_id' => 3, 'active' => true, 'created_at' => now() ],
                [ 'first_name' => 'Hans', 'last_name' => 'Derboven', 'email' => 'hans@test.com', 'telephone_number' => '+32400000004', 'password' => Hash::make('1234'), 'type_id' => 3, 'active' => true, 'created_at' => now() ],
                [ 'first_name' => 'Stefan', 'last_name' => 'Hermans', 'email' => 'stefan@test.com', 'telephone_number' => '+32400000005', 'password' => Hash::make('1234'), 'type_id' => 3, 'active' => true, 'created_at' => now() ],
                [ 'first_name' => 'Michiel', 'last_name' => 'Huygens', 'email' => 'michiel@test.com', 'telephone_number' => '+32400000006', 'password' => Hash::make('1234'), 'type_id' => 3, 'active' => true, 'created_at' => now() ],
                [ 'first_name' => 'Kristof', 'last_name' => 'Sels', 'email' => 'kristof@test.com', 'telephone_number' => '+32400000007', 'password' => Hash::make('1234'), 'type_id' => 3, 'active' => true, 'created_at' => now() ],
                [ 'first_name' => 'Jean', 'last_name' => 'Vangrieken', 'email' => 'jean@test.com', 'telephone_number' => '+32400000008', 'password' => Hash::make('1234'), 'type_id' => 3, 'active' => true, 'created_at' => now() ],
                [ 'first_name' => 'Guy', 'last_name' => 'De Peuter', 'email' => 'guy@test.com', 'telephone_number' => '+32400000009', 'password' => Hash::make('1234'), 'type_id' => 3, 'active' => true, 'created_at' => now() ],
                [ 'first_name' => 'Geert', 'last_name' => 'De Roover', 'email' => 'geert@test.com', 'telephone_number' => '+32400000010', 'password' => Hash::make('1234'), 'type_id' => 3, 'active' => true, 'created_at' => now() ],
                [ 'first_name' => 'Kevin', 'last_name' => 'Vanbrabant', 'email' => 'kevin@test.com', 'telephone_number' => '+32400000011', 'password' => Hash::make('1234'), 'type_id' => 3, 'active' => true, 'created_at' => now() ],
                [ 'first_name' => 'Tess', 'last_name' => 'Gaethofs', 'email' => 'tess@test.com', 'telephone_number' => '+32400000012', 'password' => Hash::make('1234'), 'type_id' => 3, 'active' => true, 'created_at' => now() ],
                [ 'first_name' => 'Gunther', 'last_name' => 'De Praitere', 'email' => 'gunther@test.com', 'telephone_number' => '+32400000013', 'password' => Hash::make('1234'), 'type_id' => 3, 'active' => true, 'created_at' => now() ],
                [ 'first_name' => 'Patrick', 'last_name' => 'Luyten', 'email' => 'patrick@test.com', 'telephone_number' => '+32400000014', 'password' => Hash::make('1234'), 'type_id' => 3, 'active' => true, 'created_at' => now() ],
                [ 'first_name' => 'Michaël', 'last_name' => 'Cloots', 'email' => 'michaël@test.com', 'telephone_number' => '+32400000015', 'password' => Hash::make('1234'), 'type_id' => 3, 'active' => true, 'created_at' => now() ],
                [ 'first_name' => 'Cas', 'last_name' => 'Smits', 'email' => 'cas@test.com', 'telephone_number' => '+32400000016', 'password' => Hash::make('1234'), 'type_id' => 3, 'active' => true, 'created_at' => now() ],
                [ 'first_name' => 'Hans', 'last_name' => 'Van Campfort', 'email' => 'hans2@test.com', 'telephone_number' => '+32400000017', 'password' => Hash::make('1234'), 'type_id' => 3, 'active' => true, 'created_at' => now() ],
                [ 'first_name' => 'Joachim', 'last_name' => 'Jansen', 'email' => 'joachim@test.com', 'telephone_number' => '+32400000018', 'password' => Hash::make('1234'), 'type_id' => 3, 'active' => true, 'created_at' => now() ],
                [ 'first_name' => 'Johan', 'last_name' => 'Kenis', 'email' => 'johan@test.com', 'telephone_number' => '+32400000019', 'password' => Hash::make('1234'), 'type_id' => 3, 'active' => true, 'created_at' => now() ],
                [ 'first_name' => 'Philippe', 'last_name' => 'Mattys', 'email' => 'philippe@test.com', 'telephone_number' => '+32400000020', 'password' => Hash::make('1234'), 'type_id' => 3, 'active' => true, 'created_at' => now() ],
                [ 'first_name' => 'Dieter', 'last_name' => 'Pauwels', 'email' => 'dieter@test.com', 'telephone_number' => '+32400000021', 'password' => Hash::make('1234'), 'type_id' => 3, 'active' => true, 'created_at' => now() ],
                [ 'first_name' => 'Simon', 'last_name' => 'Smeets', 'email' => 'simon@test.com', 'telephone_number' => '+32400000022', 'password' => Hash::make('1234'), 'type_id' => 3, 'active' => true, 'created_at' => now() ],
                [ 'first_name' => 'Luc', 'last_name' => 'Pauwels', 'email' => 'luc@test.com', 'telephone_number' => '+32400000023', 'password' => Hash::make('1234'), 'type_id' => 3, 'active' => true, 'created_at' => now() ],
                [ 'first_name' => 'Armand', 'last_name' => 'Van De Ven', 'email' => 'armand@test.com', 'telephone_number' => '+32400000024', 'password' => Hash::make('1234'), 'type_id' => 3, 'active' => true, 'created_at' => now() ],
                [ 'first_name' => 'Walter', 'last_name' => 'Van Lommel', 'email' => 'walter@test.com', 'telephone_number' => '+32400000025', 'password' => Hash::make('1234'), 'type_id' => 3, 'active' => true, 'created_at' => now() ],
                [ 'first_name' => 'Wouter', 'last_name' => 'Van Wesemael', 'email' => 'wouter@test.com', 'telephone_number' => '+32400000026', 'password' => Hash::make('1234'), 'type_id' => 3, 'active' => true, 'created_at' => now() ],
                [ 'first_name' => 'Jan', 'last_name' => 'Verwimp', 'email' => 'jan2@test.com', 'telephone_number' => '+32400000027', 'password' => Hash::make('1234'), 'type_id' => 3, 'active' => true, 'created_at' => now() ],
                [ 'first_name' => 'Hélène', 'last_name' => 'Behiels', 'email' => 'hélène@test.com', 'telephone_number' => '+32400000028', 'password' => Hash::make('1234'), 'type_id' => 3, 'active' => true, 'created_at' => now() ],
                [ 'first_name' => 'Betty', 'last_name' => 'Bruers', 'email' => 'betty@test.com', 'telephone_number' => '+32400000029', 'password' => Hash::make('1234'), 'type_id' => 3, 'active' => true, 'created_at' => now() ],
                [ 'first_name' => 'Kevin', 'last_name' => 'Engelen', 'email' => 'kevin2@test.com', 'telephone_number' => '+32400000030', 'password' => Hash::make('1234'), 'type_id' => 3, 'active' => true, 'created_at' => now() ],
                [ 'first_name' => 'Liese', 'last_name' => 'Everts', 'email' => 'liese@test.com', 'telephone_number' => '+32400000032', 'password' => Hash::make('1234'), 'type_id' => 3, 'active' => true, 'created_at' => now() ],
                [ 'first_name' => 'Sem', 'last_name' => 'Van De Kerckhof', 'email' => 'sem@test.com', 'telephone_number' => '+32400000031', 'password' => Hash::make('1234'), 'type_id' => 3, 'active' => true, 'created_at' => now() ],
            ]
        );
    }
}
