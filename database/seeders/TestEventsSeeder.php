<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Evenement;
use Carbon\Carbon;

class TestEventsSeeder extends Seeder
{
    public function run(): void
    {
        // Event ver in de toekomst (> 24 uur) - buttons ZOUDEN moeten werken
        Evenement::create([
            'naam' => 'Test Event Ver in Toekomst (30 dagen)',
            'datum' => Carbon::now()->addDays(30),
            'locatie' => 'Test Locatie Amsterdam',
            'aantal_tickets_per_tijdslot' => 100,
            'beschikbare_stands' => 20,
            'ticket_prijs' => 25.00,
            'is_actief' => true,
        ]);

        // Event binnen 24 uur - buttons NIET mogelijk
        Evenement::create([
            'naam' => 'Test Event Binnen 24u (12 uur)',
            'datum' => Carbon::now()->addHours(12),
            'locatie' => 'Test Locatie Rotterdam',
            'aantal_tickets_per_tijdslot' => 50,
            'beschikbare_stands' => 10,
            'ticket_prijs' => 15.00,
            'is_actief' => true,
        ]);

        // Event binnen 6 uur - buttons NIET mogelijk
        Evenement::create([
            'naam' => 'Test Event Binnen 6u',
            'datum' => Carbon::now()->addHours(6),
            'locatie' => 'Test Locatie Utrecht',
            'aantal_tickets_per_tijdslot' => 75,
            'beschikbare_stands' => 15,
            'ticket_prijs' => 20.00,
            'is_actief' => true,
        ]);

        echo "✅ 3 test evenementen aangemaakt!\n";
        echo "- Event over 30 dagen (annuleren/wijzigen MOGELIJK)\n";
        echo "- Event over 12 uur (annuleren NIET mogelijk)\n";
        echo "- Event over 6 uur (annuleren NIET mogelijk)\n";
    }
}
