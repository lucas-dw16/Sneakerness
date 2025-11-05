<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use App\Models\User;
use App\Models\Bezoeker;
use App\Models\Evenement;
use App\Models\Ticket;

class TestTicketsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Zoek de test evenementen
        $testEvents = Evenement::where('naam', 'LIKE', 'Test Event%')->get();
        
        if ($testEvents->isEmpty()) {
            $this->command->error('❌ Geen test evenementen gevonden. Run eerst TestEventsSeeder!');
            return;
        }

        // Zoek of maak een test gebruiker
        $user = User::where('email', 'test@bezoeker.nl')->first();
        
        if (!$user) {
            $user = User::create([
                'name' => 'Test Bezoeker',
                'email' => 'test@bezoeker.nl',
                'password' => bcrypt('password'),
                'role' => 'bezoeker',
            ]);
            
            $this->command->info('✅ Test gebruiker aangemaakt: test@bezoeker.nl / password');
        }

        // Zoek of maak een bezoeker record
        $bezoeker = Bezoeker::where('email', 'test@bezoeker.nl')->first();
        
        if (!$bezoeker) {
            $bezoeker = Bezoeker::create([
                'naam' => 'Test Bezoeker',
                'email' => 'test@bezoeker.nl',
                'is_actief' => true,
            ]);
        }

        // Verwijder oude test tickets
        Ticket::where('bezoeker_id', $bezoeker->id)->delete();

        $ticketsCreated = 0;

        // Maak voor elk test evenement een ticket aan
        foreach ($testEvents as $event) {
            $ticket = Ticket::create([
                'bezoeker_id' => $bezoeker->id,
                'evenement_id' => $event->id,
                'aantal' => 2,
                'prijs' => $event->ticket_prijs,
                'totaal_prijs' => $event->ticket_prijs * 2,
                'status' => Ticket::STATUS_BETAALD,
                'betaling_methode' => 'iDEAL',
                'transactie_id' => 'TEST-' . strtoupper(substr(md5($event->naam . $bezoeker->id . time()), 0, 12)),
                'betaald_op' => now(),
                'is_actief' => true,
            ]);

            $hoursUntil = now()->diffInHours($event->datum, false);
            $canModify = $hoursUntil >= 24 ? '✅ JA' : '❌ NEE';
            
            $this->command->info("✅ Ticket aangemaakt voor: {$event->naam}");
            $this->command->info("   - Aantal: 2 tickets");
            $this->command->info("   - Totaal: €" . number_format($event->ticket_prijs * 2, 2));
            $this->command->info("   - Uren tot event: {$hoursUntil}");
            $this->command->info("   - Wijzigen/Annuleren mogelijk: {$canModify}");
            $this->command->info('');
            
            $ticketsCreated++;
        }

        $this->command->info("🎫 {$ticketsCreated} test tickets aangemaakt voor test@bezoeker.nl");
        $this->command->info("💡 Log in met: test@bezoeker.nl / password");
    }
}
