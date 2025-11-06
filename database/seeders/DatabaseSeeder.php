<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Bezoeker;
use App\Models\Verkoper;
use App\Models\Evenement;
use App\Models\Stand;
use App\Models\Ticket;
use App\Models\Contactpersoon;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // ==== USERS ====
        // Bezoeker
        $bezoekerUser = User::create([
            'name' => 'Test Bezoeker',
            'email' => 'bezoeker@sneakerness.nl',
            'password' => Hash::make('password'),
            'role' => 'bezoeker',
        ]);

        // Verkoper
        $verkoperUser = User::create([
            'name' => 'Test Verkoper',
            'email' => 'verkoper@sneakerness.nl',
            'password' => Hash::make('password'),
            'role' => 'verkoper',
        ]);

        // Organisator
        $organisatorUser = User::create([
            'name' => 'Test Organisator',
            'email' => 'organisator@sneakerness.nl',
            'password' => Hash::make('password'),
            'role' => 'organisator',
        ]);

        // Extra users
        $extraBezoeker = User::create([
            'name' => 'Jan Jansen',
            'email' => 'jan@example.nl',
            'password' => Hash::make('password'),
            'role' => 'bezoeker',
        ]);

        $extraVerkoper = User::create([
            'name' => 'Piet Pietersen',
            'email' => 'piet@example.nl',
            'password' => Hash::make('password'),
            'role' => 'verkoper',
        ]);

        // ==== BEZOEKERS ====
        $bezoeker1 = Bezoeker::create([
            'naam' => 'Test Bezoeker',
            'email' => 'bezoeker@sneakerness.nl',
            'is_actief' => true,
        ]);

        $bezoeker2 = Bezoeker::create([
            'naam' => 'Jan Jansen',
            'email' => 'jan@example.nl',
            'is_actief' => true,
        ]);

        $bezoeker3 = Bezoeker::create([
            'naam' => 'Marie de Vries',
            'email' => 'marie@example.nl',
            'is_actief' => true,
        ]);

        // ==== EVENEMENTEN ====
        // 1. Evenement dat NU bezig is (voor testen van validaties)
        $eventVandaag = Evenement::create([
            'naam' => 'Sneakerness Live - Nu Bezig!',
            'datum' => now()->toDateString(),
            'starttijd' => '09:00:00',
            'eindtijd' => '18:00:00',
            'einddatum' => now()->toDateString(),
            'ticket_prijs' => 20.00,
            'locatie' => 'Amsterdam RAI',
            'aantal_tickets_per_tijdslot' => 200,
            'beschikbare_stands' => 20,
            'is_actief' => true,
            'opmerking' => 'Event is vandaag bezig - voor testen',
        ]);

        // 2. Leeg toekomstig evenement - GEEN tickets, GEEN stands (voor happy delete/edit)
        $eventLeeg = Evenement::create([
            'naam' => 'Leeg Toekomstig Event',
            'datum' => now()->addDays(25),
            'starttijd' => '10:00:00',
            'eindtijd' => '18:00:00',
            'einddatum' => now()->addDays(25),
            'ticket_prijs' => 15.00,
            'locatie' => 'Test Locatie',
            'aantal_tickets_per_tijdslot' => 100,
            'beschikbare_stands' => 10,
            'is_actief' => true,
            'opmerking' => 'Geen tickets of stands - kan worden gewijzigd/verwijderd',
        ]);

        // 3. Event met actieve tickets (voor unhappy edit/delete)
        $eventMetTickets = Evenement::create([
            'naam' => 'Event met Actieve Tickets',
            'datum' => now()->addDays(45),
            'starttijd' => '11:00:00',
            'eindtijd' => '19:00:00',
            'einddatum' => now()->addDays(45),
            'ticket_prijs' => 18.00,
            'locatie' => 'Rotterdam Ahoy',
            'aantal_tickets_per_tijdslot' => 300,
            'beschikbare_stands' => 25,
            'is_actief' => true,
            'opmerking' => 'Heeft actieve tickets - kan NIET worden gewijzigd/verwijderd',
        ]);

        // 4. Regulier toekomstig event (Amsterdam)
        $event1 = Evenement::create([
            'naam' => 'Sneakerness Amsterdam 2025',
            'datum' => now()->addDays(30),
            'starttijd' => '10:00:00',
            'eindtijd' => '18:00:00',
            'einddatum' => now()->addDays(30),
            'ticket_prijs' => 15.00,
            'locatie' => 'RAI Amsterdam',
            'aantal_tickets_per_tijdslot' => 500,
            'beschikbare_stands' => 50,
            'is_actief' => true,
            'opmerking' => 'Grootste sneaker event van Nederland!',
        ]);

        // 5. Event Rotterdam
        $event2 = Evenement::create([
            'naam' => 'Sneakerness Rotterdam 2025',
            'datum' => now()->addDays(60),
            'starttijd' => '11:00:00',
            'eindtijd' => '19:00:00',
            'einddatum' => now()->addDays(60),
            'ticket_prijs' => 12.50,
            'locatie' => 'Ahoy Rotterdam',
            'aantal_tickets_per_tijdslot' => 300,
            'beschikbare_stands' => 30,
            'is_actief' => true,
            'opmerking' => 'Eerste keer in Rotterdam!',
        ]);

        // 6. Event Utrecht
        $event3 = Evenement::create([
            'naam' => 'Sneakerness Utrecht 2025',
            'datum' => now()->addDays(90),
            'starttijd' => '09:00:00',
            'eindtijd' => '17:00:00',
            'einddatum' => now()->addDays(90),
            'ticket_prijs' => 10.00,
            'locatie' => 'Jaarbeurs Utrecht',
            'aantal_tickets_per_tijdslot' => 400,
            'beschikbare_stands' => 40,
            'is_actief' => true,
        ]);

        // 7. Weekend Festival
        $event4 = Evenement::create([
            'naam' => 'Sneakerness Weekend Festival',
            'datum' => now()->addDays(120),
            'starttijd' => '10:00:00',
            'eindtijd' => '22:00:00',
            'einddatum' => now()->addDays(122), // 3 dagen event
            'ticket_prijs' => 25.00,
            'locatie' => 'Strand Zandvoort',
            'aantal_tickets_per_tijdslot' => 1000,
            'beschikbare_stands' => 75,
            'is_actief' => true,
            'opmerking' => 'Eerste weekend festival editie!',
        ]);

        // 8. Afgelopen event (voor unhappy edit)
        $eventAfgelopen = Evenement::create([
            'naam' => 'Afgelopen Event 2024',
            'datum' => now()->subDays(30),
            'starttijd' => '10:00:00',
            'eindtijd' => '18:00:00',
            'einddatum' => now()->subDays(30),
            'ticket_prijs' => 20.00,
            'locatie' => 'Amsterdam',
            'aantal_tickets_per_tijdslot' => 200,
            'beschikbare_stands' => 15,
            'is_actief' => false,
            'opmerking' => 'Dit event is al geweest - kan NIET worden gewijzigd',
        ]);

        // ==== VERKOPERS ====
        $verkoper1 = Verkoper::create([
            'user_id' => $verkoperUser->id,
            'naam' => 'Nike Store Amsterdam',
            'verkoopt_soort' => 'Nike sneakers en sportkleding',
            'stand_type' => 'AA+',
            'is_actief' => true,
            'opmerking' => 'Officiële Nike dealer',
        ]);

        $verkoper2 = Verkoper::create([
            'user_id' => $extraVerkoper->id,
            'naam' => 'Adidas Outlet Rotterdam',
            'verkoopt_soort' => 'Adidas sportschoenen',
            'stand_type' => 'AA',
            'is_actief' => true,
            'opmerking' => 'Adidas premium reseller',
        ]);

        $verkoper3 = Verkoper::create([
            'user_id' => null,
            'naam' => 'Puma Shop Utrecht',
            'verkoopt_soort' => 'Puma collectie',
            'stand_type' => 'A',
            'is_actief' => true,
        ]);

        $verkoper4 = Verkoper::create([
            'user_id' => null,
            'naam' => 'New Balance Store',
            'verkoopt_soort' => 'New Balance lifestyle en running',
            'stand_type' => 'AA',
            'is_actief' => true,
        ]);

        // ==== CONTACTPERSONEN ====
        $contact1 = Contactpersoon::create([
            'naam' => 'Lisa van der Berg',
            'email' => 'lisa@nike-amsterdam.nl',
            'telefoonnummer' => '+31 6 12345678',
            'is_actief' => true,
            'opmerking' => 'Sales Manager - Primair contactpersoon Nike Store',
        ]);

        $contact2 = Contactpersoon::create([
            'naam' => 'Mark de Jong',
            'email' => 'mark@adidas-outlet.nl',
            'telefoonnummer' => '06-87654321',
            'is_actief' => true,
            'opmerking' => 'Event Coordinator',
        ]);

        $contact3 = Contactpersoon::create([
            'naam' => 'Sarah Bakker',
            'email' => 'sarah@puma-shop.nl',
            'telefoonnummer' => '(030) 123-4567',
            'is_actief' => true,
            'opmerking' => 'Marketing Director',
        ]);

        $contact4 = Contactpersoon::create([
            'naam' => 'Tom Hendriks',
            'email' => 'tom@newbalance.nl',
            'telefoonnummer' => '0612349876',
            'is_actief' => true,
            'opmerking' => 'Store Manager',
        ]);

        // Koppel contactpersonen aan verkopers
        $verkoper1->contactpersonen()->attach($contact1->id, [
            'is_actief' => true,
            'opmerking' => 'Hoofdcontact voor Nike',
        ]);

        $verkoper1->contactpersonen()->attach($contact2->id, [
            'is_actief' => true,
            'opmerking' => 'Backup contact',
        ]);

        $verkoper2->contactpersonen()->attach($contact2->id, [
            'is_actief' => true,
            'opmerking' => 'Primair contact Adidas',
        ]);

        $verkoper3->contactpersonen()->attach($contact3->id, [
            'is_actief' => true,
        ]);

        $verkoper4->contactpersonen()->attach($contact4->id, [
            'is_actief' => true,
        ]);

        // ==== STANDS ====
        // Stand voor eventVandaag (NU bezig) - Test verkoper kan deze NIET wijzigen
        $standVandaag = Stand::create([
            'evenement_id' => $eventVandaag->id,
            'verkoper_id' => $verkoper1->id, // Test verkoper (verkoper@sneakerness.nl)
            'stand_type' => 'AA+',
            'prijs' => 500.00,
            'verhuurd_status' => true,
            'is_actief' => true,
            'opmerking' => 'Event is bezig - wijzigen niet mogelijk',
        ]);

        // Stands voor eventMetTickets (heeft ook verhuurde stands)
        $standMetTickets1 = Stand::create([
            'evenement_id' => $eventMetTickets->id,
            'verkoper_id' => $verkoper2->id,
            'stand_type' => 'AA',
            'prijs' => 450.00,
            'verhuurd_status' => true,
            'is_actief' => true,
            'opmerking' => 'Verhuurd - event kan niet worden verwijderd',
        ]);

        $standMetTickets2 = Stand::create([
            'evenement_id' => $eventMetTickets->id,
            'verkoper_id' => $verkoper3->id,
            'stand_type' => 'A',
            'prijs' => 400.00,
            'verhuurd_status' => true,
            'is_actief' => true,
            'opmerking' => 'Verhuurd - event kan niet worden verwijderd',
        ]);

        // Event 1 (Amsterdam) - Mix van gereserveerd en beschikbaar
        // Stand voor Test Verkoper op toekomstig event - KAN WEL gewijzigd worden
        $stand1 = Stand::create([
            'evenement_id' => $event1->id,
            'verkoper_id' => $verkoper1->id, // Test verkoper (verkoper@sneakerness.nl)
            'stand_type' => 'AA+',
            'prijs' => 500.00,
            'verhuurd_status' => true,
            'is_actief' => true,
            'opmerking' => 'Premium locatie bij ingang - kan nog gewijzigd worden',
        ]);

        $stand2 = Stand::create([
            'evenement_id' => $event1->id,
            'verkoper_id' => $verkoper2->id,
            'stand_type' => 'AA',
            'prijs' => 450.00,
            'verhuurd_status' => true,
            'is_actief' => true,
            'opmerking' => 'Hoek stand met extra ruimte',
        ]);

        $stand3 = Stand::create([
            'evenement_id' => $event1->id,
            'verkoper_id' => null,
            'stand_type' => 'AA',
            'prijs' => 400.00,
            'verhuurd_status' => false,
            'is_actief' => true,
        ]);

        $stand4 = Stand::create([
            'evenement_id' => $event1->id,
            'verkoper_id' => null,
            'stand_type' => 'A',
            'prijs' => 400.00,
            'verhuurd_status' => false,
            'is_actief' => true,
        ]);

        $stand5 = Stand::create([
            'evenement_id' => $event1->id,
            'verkoper_id' => null,
            'stand_type' => 'A',
            'prijs' => 350.00,
            'verhuurd_status' => false,
            'is_actief' => true,
        ]);

        // Event 2 (Rotterdam)
        $stand6 = Stand::create([
            'evenement_id' => $event2->id,
            'verkoper_id' => $verkoper3->id,
            'stand_type' => 'A',
            'prijs' => 400.00,
            'verhuurd_status' => true,
            'is_actief' => true,
        ]);

        $stand7 = Stand::create([
            'evenement_id' => $event2->id,
            'verkoper_id' => null,
            'stand_type' => 'AA',
            'prijs' => 350.00,
            'verhuurd_status' => false,
            'is_actief' => true,
        ]);

        $stand8 = Stand::create([
            'evenement_id' => $event2->id,
            'verkoper_id' => null,
            'stand_type' => 'A',
            'prijs' => 350.00,
            'verhuurd_status' => false,
            'is_actief' => true,
        ]);

        // Event 3 (Utrecht)
        $stand9 = Stand::create([
            'evenement_id' => $event3->id,
            'verkoper_id' => null,
            'stand_type' => 'AA',
            'prijs' => 300.00,
            'verhuurd_status' => false,
            'is_actief' => true,
        ]);

        $stand10 = Stand::create([
            'evenement_id' => $event3->id,
            'verkoper_id' => null,
            'stand_type' => 'A',
            'prijs' => 300.00,
            'verhuurd_status' => false,
            'is_actief' => true,
        ]);

        // ==== TICKETS ====
        // Ticket voor evenement dat NU bezig is (kan niet meer gewijzigd/geannuleerd worden)
        $ticketVandaag = Ticket::create([
            'bezoeker_id' => $bezoeker1->id,
            'evenement_id' => $eventVandaag->id,
            'aantal' => 2,
            'prijs' => 20.00,
            'totaal_prijs' => 40.00,
            'status' => 'actief',
            'tijdslot' => '09:00-18:00',
            'bevestigingsmail_verstuurd' => true,
        ]);

        // Tickets voor eventMetTickets (event kan NIET worden verwijderd/gewijzigd)
        $ticketMetTickets1 = Ticket::create([
            'bezoeker_id' => $bezoeker1->id,
            'evenement_id' => $eventMetTickets->id,
            'aantal' => 3,
            'prijs' => 18.00,
            'totaal_prijs' => 54.00,
            'status' => 'betaald',
            'tijdslot' => '11:00-13:00',
            'bevestigingsmail_verstuurd' => true,
        ]);

        $ticketMetTickets2 = Ticket::create([
            'bezoeker_id' => $bezoeker2->id,
            'evenement_id' => $eventMetTickets->id,
            'aantal' => 2,
            'prijs' => 18.00,
            'totaal_prijs' => 36.00,
            'status' => 'actief',
            'tijdslot' => '13:00-15:00',
            'bevestigingsmail_verstuurd' => true,
        ]);

        $ticketMetTickets3 = Ticket::create([
            'bezoeker_id' => $bezoeker3->id,
            'evenement_id' => $eventMetTickets->id,
            'aantal' => 4,
            'prijs' => 18.00,
            'totaal_prijs' => 72.00,
            'status' => 'betaald',
            'tijdslot' => '15:00-17:00',
            'bevestigingsmail_verstuurd' => true,
        ]);

        // Tickets voor bezoeker1 (test bezoeker) - verschillende statussen voor testen
        $ticket1 = Ticket::create([
            'bezoeker_id' => $bezoeker1->id,
            'evenement_id' => $event1->id,
            'aantal' => 2,
            'prijs' => 15.00,
            'totaal_prijs' => 30.00,
            'status' => 'betaald',
            'tijdslot' => '10:00-12:00',
            'bevestigingsmail_verstuurd' => true,
        ]);

        $ticket2 = Ticket::create([
            'bezoeker_id' => $bezoeker1->id,
            'evenement_id' => $event2->id,
            'aantal' => 3,
            'prijs' => 12.50,
            'totaal_prijs' => 37.50,
            'status' => 'actief',
            'tijdslot' => '11:00-13:00',
            'bevestigingsmail_verstuurd' => true,
        ]);

        $ticket3 = Ticket::create([
            'bezoeker_id' => $bezoeker1->id,
            'evenement_id' => $event3->id,
            'aantal' => 1,
            'prijs' => 10.00,
            'totaal_prijs' => 10.00,
            'status' => 'wacht_op_betaling',
            'tijdslot' => '09:00-11:00',
            'bevestigingsmail_verstuurd' => false,
        ]);

        $ticket4 = Ticket::create([
            'bezoeker_id' => $bezoeker1->id,
            'evenement_id' => $event4->id,
            'aantal' => 4,
            'prijs' => 25.00,
            'totaal_prijs' => 100.00,
            'status' => 'betaald',
            'tijdslot' => '10:00-22:00',
            'bevestigingsmail_verstuurd' => true,
        ]);

        // Tickets voor andere bezoekers
        $ticket5 = Ticket::create([
            'bezoeker_id' => $bezoeker2->id,
            'evenement_id' => $event1->id,
            'aantal' => 5,
            'prijs' => 15.00,
            'totaal_prijs' => 75.00,
            'status' => 'betaald',
            'tijdslot' => '12:00-14:00',
            'bevestigingsmail_verstuurd' => true,
        ]);

        $ticket6 = Ticket::create([
            'bezoeker_id' => $bezoeker2->id,
            'evenement_id' => $event2->id,
            'aantal' => 2,
            'prijs' => 12.50,
            'totaal_prijs' => 25.00,
            'status' => 'actief',
            'tijdslot' => '13:00-15:00',
            'bevestigingsmail_verstuurd' => true,
        ]);

        $ticket7 = Ticket::create([
            'bezoeker_id' => $bezoeker3->id,
            'evenement_id' => $event1->id,
            'aantal' => 1,
            'prijs' => 15.00,
            'totaal_prijs' => 15.00,
            'status' => 'geannuleerd',
            'tijdslot' => '14:00-16:00',
            'annulering_reden' => 'Kan helaas niet meer op die datum',
            'geannuleerd_op' => now()->subDays(5),
            'bevestigingsmail_verstuurd' => true,
        ]);

        $ticket8 = Ticket::create([
            'bezoeker_id' => $bezoeker3->id,
            'evenement_id' => $event3->id,
            'aantal' => 3,
            'prijs' => 10.00,
            'totaal_prijs' => 30.00,
            'status' => 'betaald',
            'tijdslot' => '11:00-13:00',
            'bevestigingsmail_verstuurd' => true,
        ]);

        $this->command->info('✅ Database succesvol gevuld met testdata!');
        $this->command->info('');
        $this->command->info('🔐 Login gegevens (wachtwoord voor alle: password):');
        $this->command->info('   Bezoeker: bezoeker@sneakerness.nl');
        $this->command->info('   Verkoper: verkoper@sneakerness.nl');
        $this->command->info('   Organisator: organisator@sneakerness.nl');
        $this->command->info('');
        $this->command->info('📋 Test Scenario Evenementen:');
        $this->command->info('   ✅ "Leeg Toekomstig Event" - Kan worden gewijzigd/verwijderd (geen relaties)');
        $this->command->info('   ❌ "Event met Actieve Tickets" - Kan NIET worden gewijzigd/verwijderd (9 tickets + 2 stands)');
        $this->command->info('   ❌ "Sneakerness Live - Nu Bezig!" - Lopend event, kan NIET worden gewijzigd');
        $this->command->info('   ❌ "Afgelopen Event 2024" - Afgelopen, kan NIET worden gewijzigd');
    }
}
