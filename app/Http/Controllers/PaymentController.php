<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Evenement;
use App\Models\Ticket;
use App\Models\Bezoeker;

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
        $user = auth()->user();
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
        
        // Zorg dat user een bezoeker heeft
        $user = auth()->user();
        $bezoeker = $user->bezoeker;
        
        if (!$bezoeker) {
            abort(403, 'Geen bezoeker profiel gevonden');
        }
        
        // Controleer of ticket van ingelogde gebruiker is
        if ($ticket->bezoeker_id !== $bezoeker->id) {
            abort(403);
        }
        
        return view('payment.success', compact('ticket'));
    }
}
