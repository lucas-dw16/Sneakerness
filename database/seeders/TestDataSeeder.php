<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Evenement;
use App\Models\Bezoeker;
use App\Models\Verkoper;
use App\Models\Stand;
use App\Models\Prijs;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class TestDataSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create an organisator user
        User::create([
            'name' => 'Admin Organisator',
            'email' => 'admin@sneakerness.nl',
            'role' => 'organisator',
            'password' => Hash::make('password'),
            'is_actief' => true,
        ]);

        // Create a bezoeker user
        User::create([
            'name' => 'Test Bezoeker',
            'email' => 'bezoeker@sneakerness.nl',
            'role' => 'bezoeker',
            'password' => Hash::make('password'),
            'is_actief' => true,
        ]);

        // Create a test evenement
        $evenement = Evenement::create([
            'naam' => 'Sneakerness Rotterdam 2025',
            'datum' => '2025-12-15',
            'locatie' => 'Ahoy Rotterdam',
            'aantal_tickets_per_tijdslot' => 500,
            'beschikbare_stands' => 100,
            'is_actief' => true,
            'opmerking' => 'Dit is het grootste sneaker evenement van Nederland',
        ]);

        // Create test bezoekers
        Bezoeker::create([
            'naam' => 'John Doe',
            'email' => 'john@example.com',
            'is_actief' => true,
        ]);

        Bezoeker::create([
            'naam' => 'Jane Smith',
            'email' => 'jane@example.com',
            'is_actief' => true,
        ]);

        // Create test verkopers
        $verkoper1 = Verkoper::create([
            'naam' => 'Sneaker Palace',
            'speciale_status' => true,
            'verkoopt_soort' => 'Sneakers',
            'stand_type' => 'AA+',
            'dagen' => 'Twee',
            'is_actief' => true,
        ]);

        $verkoper2 = Verkoper::create([
            'naam' => 'Food Corner',
            'speciale_status' => false,
            'verkoopt_soort' => 'Eten en Drinken',
            'stand_type' => 'A',
            'dagen' => 'Een',
            'is_actief' => true,
        ]);

        // Create test stands
        Stand::create([
            'verkoper_id' => $verkoper1->id,
            'stand_type' => 'AA+',
            'prijs' => 2500.00,
            'verhuurd_status' => true,
            'is_actief' => true,
        ]);

        Stand::create([
            'verkoper_id' => $verkoper2->id,
            'stand_type' => 'A',
            'prijs' => 1200.00,
            'verhuurd_status' => true,
            'is_actief' => true,
        ]);

        Stand::create([
            'verkoper_id' => null,
            'stand_type' => 'AA',
            'prijs' => 1800.00,
            'verhuurd_status' => false,
            'is_actief' => true,
        ]);

        // Create test prijzen (ticket prices)
        Prijs::create([
            'datum' => '2025-12-15',
            'tijdslot' => '11:00:00',
            'tarief' => 25.00,
            'is_actief' => true,
        ]);

        Prijs::create([
            'datum' => '2025-12-15',
            'tijdslot' => '14:00:00',
            'tarief' => 25.00,
            'is_actief' => true,
        ]);

        Prijs::create([
            'datum' => '2025-12-15',
            'tijdslot' => '17:00:00',
            'tarief' => 30.00,
            'is_actief' => true,
            'opmerking' => 'Avond tarief - hoger tarief',
        ]);
    }
}

