<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Gebruiker;

class GebruikersTableSeeder extends Seeder
{
    public function run()
    {
        Gebruiker::updateOrCreate(
            ['gebruikersnaam' => '1'],
            [
                'wachtwoord' => 'test',
                'rol' => 1,
                'aangemaakt_op' => now(),
                'gewijzigd_op' => now(),
            ]
        );
    }
}
