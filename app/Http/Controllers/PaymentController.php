<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use App\Models\Evenement;
use App\Models\Ticket;
use App\Models\Bezoeker;
use App\Models\Stand;
use App\Models\Verkoper;

class PaymentController extends Controller
{
    /**
     * Toon betaalpagina voor een evenement
     */
    public function showPaymentPage(Request $request, $evenementId)
    {
        $evenement = Evenement::findOrFail($evenementId);
        $aantal = $request->input('aantal', 1);
        
        // Valideer aantal
        if ($aantal < 1 || $aantal > 10) {
            return redirect()->route('events.show', $evenement->id)
                ->with('error', 'Ongeldig aantal tickets (min: 1, max: 10)');
        }
        
        $prijsPerTicket = $evenement->ticket_prijs;
        $totaalPrijs = $prijsPerTicket * $aantal;
        
        return view('payment.checkout', compact('evenement', 'aantal', 'prijsPerTicket', 'totaalPrijs'));
    }
    
    /**
     * Verwerk gesimuleerde betaling
     */
    public function processPayment(Request $request, $evenementId)
    {
        $request->validate([
            'aantal' => 'required|integer|min:1|max:10',
            'payment_method' => 'required|in:ideal,creditcard,paypal',
        ]);
        
        $evenement = Evenement::findOrFail($evenementId);
        $aantal = $request->aantal;
        
        // Simuleer betaling (2 seconden vertraging voor realisme)
        sleep(2);
        
        // Simuleer willekeurige fout (10% kans voor demo doeleinden)
        if (rand(1, 10) === 1) {
            return redirect()->route('payment.checkout', ['evenement' => $evenementId, 'aantal' => $aantal])
                ->with('error', 'Betaling mislukt. Probeer het opnieuw.');
        }
        
        // Zorg dat user een bezoeker profiel heeft
        $user = Auth::user();
        // Link via email instead of user_id
        $bezoeker = Bezoeker::where('email', $user->email)->first();
        
        if (!$bezoeker) {
            // Maak bezoeker aan als deze nog niet bestaat
            $bezoeker = Bezoeker::create([
                'naam' => $user->name,
                'email' => $user->email,
                'is_actief' => true,
            ]);
        }
        
        // Bereken prijs
        $prijsPerTicket = $evenement->ticket_prijs;
        $totaalPrijs = $prijsPerTicket * $aantal;
        
        // Maak ticket aan met STATUS_BETAALD
        $ticket = Ticket::create([
            'evenement_id' => $evenement->id,
            'bezoeker_id' => $bezoeker->id,
            'aantal' => $aantal,
            'prijs' => $prijsPerTicket,
            'totaal_prijs' => $totaalPrijs,
            'status' => Ticket::STATUS_BETAALD,
            'betaald_op' => now(),
            'interne_notitie' => 'Betaald via ' . $request->payment_method . ' (simulatie) - Totaal: €' . number_format($totaalPrijs, 2),
        ]);
        
        // Redirect naar success pagina
        return redirect()->route('payment.success', $ticket->id)
            ->with('success', 'Betaling succesvol! Je tickets zijn nu actief.');
    }
    
    /**
     * Toon success pagina
     */
    public function success($ticketId)
    {
        $ticket = Ticket::with('evenement')->findOrFail($ticketId);
        
        // Zorg dat user een bezoeker heeft (link via email)
        $user = Auth::user();
        $bezoeker = Bezoeker::where('email', $user->email)->first();
        
        if (!$bezoeker) {
            abort(403, 'Geen bezoeker profiel gevonden');
        }
        
        // Controleer of ticket van ingelogde gebruiker is
        if ($ticket->bezoeker_id !== $bezoeker->id) {
            abort(403);
        }
        
        return view('payment.success', compact('ticket'));
    }

    /**
     * 🏬 STAND BETALING - Toon checkout pagina voor stand reservering
     */
    public function createStandPayment($standId)
    {
        $stand = Stand::with('evenement')->findOrFail($standId);
        
        // Check of stand nog beschikbaar is
        if ($stand->verkoper_id !== null || !$stand->is_actief || $stand->verhuurd_status) {
            return redirect()->route('stands.beschikbaar')
                ->with('error', 'Deze stand is niet meer beschikbaar.');
        }

        // Haal reservering info uit sessie
        $reservering = session('stand_reservering');
        if (!$reservering || $reservering['stand_id'] != $stand->id) {
            return redirect()->route('stands.beschikbaar')
                ->with('error', 'Sessie verlopen. Begin opnieuw met reserveren.');
        }

        $verkoper = Verkoper::findOrFail($reservering['verkoper_id']);
        
        return view('payment.stand-checkout', compact('stand', 'verkoper', 'reservering'));
    }

    /**
     * 🏬 STAND BETALING - Verwerk betaling voor stand
     */
    public function processStandPayment(Request $request, $standId)
    {
        $request->validate([
            'payment_method' => 'required|in:ideal,creditcard,paypal',
        ]);

        $stand = Stand::with('evenement')->findOrFail($standId);

        // Check of stand nog beschikbaar is
        if ($stand->verkoper_id !== null || !$stand->is_actief || $stand->verhuurd_status) {
            return redirect()->route('stands.beschikbaar')
                ->with('error', 'Deze stand is niet meer beschikbaar.');
        }

        // Haal reservering info uit sessie
        $reservering = session('stand_reservering');
        if (!$reservering || $reservering['stand_id'] != $stand->id) {
            return redirect()->route('stands.beschikbaar')
                ->with('error', 'Sessie verlopen. Begin opnieuw met reserveren.');
        }

        $verkoper = Verkoper::findOrFail($reservering['verkoper_id']);

        // Simuleer betaling (2 seconden vertraging voor realisme)
        sleep(2);

        // Simuleer willekeurige fout (5% kans)
        if (rand(1, 20) === 1) {
            return redirect()->route('payment.stand.create', ['stand' => $standId])
                ->with('error', 'Betaling mislukt. Probeer het opnieuw.');
        }

        // Update stand: link aan verkoper en markeer als verhuurd
        $stand->update([
            'verkoper_id' => $verkoper->id,
            'verhuurd_status' => true,
            'opmerking' => ($stand->opmerking ? $stand->opmerking . "\n\n" : '') . 
                          '--- GERESERVEERD ---' . "\n" .
                          'Datum: ' . now()->format('d-m-Y H:i') . "\n" .
                          'Verkoper: ' . $verkoper->naam . "\n" .
                          'Betaalmethode: ' . $request->payment_method . "\n" .
                          'Bedrag: €' . number_format((float)$stand->prijs, 2)
        ]);

        // Verwijder reservering uit sessie
        session()->forget('stand_reservering');

        Log::info('Stand succesvol gereserveerd en betaald', [
            'stand_id' => $stand->id,
            'verkoper_id' => $verkoper->id,
            'prijs' => $stand->prijs,
            'payment_method' => $request->payment_method
        ]);

        // Redirect naar success pagina
        return redirect()->route('payment.stand.success', $stand->id)
            ->with('success', 'Stand succesvol gereserveerd en betaald!');
    }

    /**
     * 🏬 STAND BETALING - Success pagina
     */
    public function standPaymentSuccess($standId)
    {
        $stand = Stand::with('evenement', 'verkoper')->findOrFail($standId);
        $user = Auth::user();
        
        // Check of deze verkoper eigenaar is van de stand
        $verkoper = Verkoper::where('user_id', $user->id)->first();
        if (!$verkoper || $stand->verkoper_id !== $verkoper->id) {
            abort(403, 'Deze stand is niet van jou.');
        }

        return view('payment.stand-success', compact('stand'));
    }
}
