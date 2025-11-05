<?php

namespace App\Http\Controllers;

use App\Models\Evenement;
use App\Models\Ticket;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class EventController extends Controller
{
    /**
     * Toon alle evenementen (public toegang voor bezoekers)
     */
    public function index(Request $request)
    {
        $query = Evenement::where('is_actief', true);

        // Zoeken op naam
        if ($request->filled('search')) {
            $query->where('naam', 'like', '%' . $request->search . '%');
        }

        // Filter op datum (aankomend of afgelopen)
        if ($request->filled('filter')) {
            if ($request->filter === 'aankomend') {
                $query->where('datum', '>=', now());
            } elseif ($request->filter === 'afgelopen') {
                $query->where('datum', '<', now());
            }
        }

        // Filter op locatie
        if ($request->filled('locatie')) {
            $query->where('locatie', 'like', '%' . $request->locatie . '%');
        }

        $evenementen = $query->orderBy('datum', 'desc')->paginate(12);

        return view('events.index', compact('evenementen'));
    }

    /**
     * Toon details van een evenement
     */
    public function show(Evenement $evenement)
    {
        // Check of evenement actief is
        if (!$evenement->is_actief) {
            return redirect()->route('events.index')
                ->with('error', 'Dit evenement is niet beschikbaar.');
        }

        // Tel aantal verkochte tickets voor dit evenement
        $verkochte_tickets = Ticket::where('evenement_id', $evenement->id)
            ->where('status', '!=', 'geannuleerd')
            ->sum('aantal');

        // Beschikbare tickets (als er een limiet is)
        $beschikbare_tickets = $evenement->aantal_tickets_per_tijdslot 
            ? max(0, $evenement->aantal_tickets_per_tijdslot - $verkochte_tickets)
            : null; // Onbeperkt als niet ingesteld

        return view('events.show', compact('evenement', 'verkochte_tickets', 'beschikbare_tickets'));
    }
}
