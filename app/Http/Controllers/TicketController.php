<?php

namespace App\Http\Controllers;

use App\Models\Ticket;
use App\Models\Bezoeker;
use App\Models\Evenement;
use App\Models\Verkoper;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;
use Exception;

/**
 * TicketController - Role-based ticket management
 * 
 * Role logic:
 * - organisator: Sees ALL tickets (admin view)
 * - verkoper: Sees only tickets for their stands/events
 * - bezoeker: Sees only their own purchased tickets
 * 
 * @author Sneakerness Team
 * @version 2.0
 */
class TicketController extends Controller
{
    /**
     * Display tickets based on user role
     * 
     * @return \Illuminate\Contracts\View\View|\Illuminate\Http\RedirectResponse
     */
    public function index()
    {
        try {
            $user = Auth::user();
            Log::info('Tickets index toegang door gebruiker', [
                'user_id' => $user->id,
                'role' => $user->role
            ]);

            // Query builder - role-based filtering
            $query = Ticket::with(['bezoeker', 'evenement'])
                ->where('is_actief', true);

            // ROLE-BASED FILTERING
            if ($user->isVerkoper()) {
                // Verkoper: only tickets for their events/stands
                $verkoper = Verkoper::where('user_id', $user->id)->first();
                
                if ($verkoper) {
                    // Get event IDs from verkoper's stands
                    $eventIds = $verkoper->stands()->pluck('evenement_id')->unique();
                    $query->whereIn('evenement_id', $eventIds);
                } else {
                    // No verkoper record = no tickets
                    $query->whereRaw('1 = 0'); // Returns empty
                }
            } elseif ($user->isBezoeker()) {
                // Bezoeker: only their own tickets (link via email)
                $bezoeker = Bezoeker::where('email', $user->email)->first();
                
                if ($bezoeker) {
                    $query->where('bezoeker_id', $bezoeker->id);
                } else {
                    // No bezoeker record = no tickets yet
                    $query->whereRaw('1 = 0');
                }
            }
            // else: organisator sees ALL tickets (no filter)

            // Search by evenement naam
            if (request('search')) {
                $query->whereHas('evenement', function ($q) {
                    $q->where('naam', 'like', '%' . request('search') . '%');
                });
            }

            // Filter by evenement
            if (request('evenement_id')) {
                $query->where('evenement_id', request('evenement_id'));
            }

            // Filter by status
            if (request('status')) {
                $query->where('status', request('status'));
            }

            // Filter by datum range
            if (request('datum_van')) {
                $query->whereDate('datum_aangemaakt', '>=', request('datum_van'));
            }
            if (request('datum_tot')) {
                $query->whereDate('datum_aangemaakt', '<=', request('datum_tot'));
            }

            $tickets = $query->latest('datum_aangemaakt')->paginate(15);

            // Statistics based on filtered query
            $stats = [
                'total' => (clone $query)->count(),
                'wacht_op_betaling' => (clone $query)->where('status', Ticket::STATUS_WACHT_OP_BETALING)->count(),
                'betaald' => (clone $query)->where('status', Ticket::STATUS_BETAALD)->count(),
                'actief' => (clone $query)->where('status', Ticket::STATUS_ACTIEF)->count(),
                'geannuleerd' => (clone $query)->where('status', Ticket::STATUS_GEANNULEERD)->count(),
                'totale_opbrengst' => (clone $query)->whereIn('status', [Ticket::STATUS_BETAALD, Ticket::STATUS_ACTIEF])->get()->sum('totaal_prijs'),
            ];

            // Evenementen for filter dropdown (based on role)
            if ($user->isOrganisator()) {
                $evenementen = Evenement::where('is_actief', true)->get();
            } elseif ($user->isVerkoper()) {
                $verkoper = Verkoper::where('user_id', $user->id)->first();
                $evenementen = $verkoper ? $verkoper->stands()->with('evenement')->get()->pluck('evenement')->unique('id') : collect();
            } else {
                // Bezoeker: events where they have tickets (link via email)
                $bezoeker = Bezoeker::where('email', $user->email)->first();
                $evenementen = $bezoeker ? Evenement::whereHas('tickets', function ($q) use ($bezoeker) {
                    $q->where('bezoeker_id', $bezoeker->id);
                })->get() : collect();
            }

            return view('tickets.index', compact('tickets', 'stats', 'evenementen'));
            
        } catch (Exception $e) {
            Log::error('Fout bij ophalen tickets index', [
                'error' => $e->getMessage(),
                'user_id' => Auth::id()
            ]);
            return redirect()->route('dashboard')->with('error', 'Er is een fout opgetreden bij het laden van tickets.');
        }
    }

    /**
     * Show create form - only for organisator
     */
    public function create()
    {
        try {
            // Only organisator can create tickets manually
            if (!Auth::user()->isOrganisator()) {
                return redirect()->route('tickets.index')->with('error', 'Geen toegang tot deze functie.');
            }

            $bezoekers = Bezoeker::where('is_actief', true)->get();
            $evenementen = Evenement::where('is_actief', true)->get();
            
            return view('tickets.create', compact('bezoekers', 'evenementen'));
            
        } catch (Exception $e) {
            Log::error('Fout bij tickets create', [
                'error' => $e->getMessage(),
                'user_id' => Auth::id()
            ]);
            return redirect()->route('tickets.index')->with('error', 'Er is een fout opgetreden.');
        }
    }

    /**
     * Store new ticket - only for organisator
     */
    public function store(Request $request)
    {
        try {
            if (!Auth::user()->isOrganisator()) {
                return redirect()->route('tickets.index')->with('error', 'Geen toegang tot deze functie.');
            }

            $validated = $request->validate([
                'bezoeker_id' => 'required|exists:bezoekers,id',
                'evenement_id' => 'required|exists:evenements,id',
                'prijs' => 'nullable|numeric|min:0',
                'aantal' => 'required|integer|min:1',
                'status' => 'required|in:wacht_op_betaling,betaald,actief,geannuleerd',
                'tijdslot' => 'nullable|string|max:255',
                'betaling_methode' => 'nullable|string|max:100',
                'transactie_id' => 'nullable|string|max:255',
                'opmerking' => 'nullable|string|max:500',
                'interne_notitie' => 'nullable|string|max:500',
                'verstuur_bevestiging' => 'nullable|boolean',
            ]);

            $validated['datum_aangemaakt'] = now();
            
            // Set betaald_op if status is betaald
            if ($validated['status'] === Ticket::STATUS_BETAALD) {
                $validated['betaald_op'] = now();
            }
            
            $ticket = Ticket::create($validated);

            // TODO: Send confirmation email if requested
            if ($request->verstuur_bevestiging) {
                // Mail::to($ticket->bezoeker->email)->send(new TicketConfirmation($ticket));
                $ticket->update(['bevestigingsmail_verstuurd' => true]);
            }

            Log::info('Ticket handmatig aangemaakt', [
                'ticket_id' => $ticket->id,
                'user_id' => Auth::id(),
                'bezoeker_id' => $ticket->bezoeker_id,
                'evenement_id' => $ticket->evenement_id
            ]);

            return redirect()->route('tickets.index')->with('success', 'Ticket succesvol aangemaakt!');
            
        } catch (Exception $e) {
            Log::error('Fout bij ticket store', [
                'error' => $e->getMessage(),
                'user_id' => Auth::id()
            ]);
            return redirect()->back()->with('error', 'Fout bij aanmaken ticket: ' . $e->getMessage());
        }
    }

    /**
     * Show single ticket - with role-based access check
     */
    public function show(Ticket $ticket)
    {
        try {
            $user = Auth::user();

            // Access control
            if ($user->isVerkoper()) {
                $verkoper = Verkoper::where('user_id', $user->id)->first();
                $eventIds = $verkoper ? $verkoper->stands()->pluck('evenement_id') : collect();
                
                if (!$eventIds->contains($ticket->evenement_id)) {
                    return redirect()->route('tickets.index')->with('error', 'Geen toegang tot dit ticket.');
                }
            } elseif ($user->isBezoeker()) {
                $bezoeker = Bezoeker::where('email', $user->email)->first();
                
                if (!$bezoeker || $ticket->bezoeker_id !== $bezoeker->id) {
                    return redirect()->route('tickets.index')->with('error', 'Geen toegang tot dit ticket.');
                }
            }

            return view('tickets.show', compact('ticket'));
            
        } catch (Exception $e) {
            Log::error('Fout bij ticket show', [
                'error' => $e->getMessage(),
                'ticket_id' => $ticket->id,
                'user_id' => Auth::id()
            ]);
            return redirect()->route('tickets.index')->with('error', 'Er is een fout opgetreden.');
        }
    }

    /**
     * Edit ticket - only for organisator
     */
    public function edit(Ticket $ticket)
    {
        try {
            if (!Auth::user()->isOrganisator()) {
                return redirect()->route('tickets.index')->with('error', 'Geen toegang tot deze functie.');
            }

            $bezoekers = Bezoeker::where('is_actief', true)->get();
            $evenementen = Evenement::where('is_actief', true)->get();
            
            return view('tickets.edit', compact('ticket', 'bezoekers', 'evenementen'));
            
        } catch (Exception $e) {
            Log::error('Fout bij ticket edit', [
                'error' => $e->getMessage(),
                'ticket_id' => $ticket->id,
                'user_id' => Auth::id()
            ]);
            return redirect()->route('tickets.index')->with('error', 'Er is een fout opgetreden.');
        }
    }

    /**
     * Update ticket - only for organisator
     */
    public function update(Request $request, Ticket $ticket)
    {
        try {
            if (!Auth::user()->isOrganisator()) {
                return redirect()->route('tickets.index')->with('error', 'Geen toegang tot deze functie.');
            }

            $validated = $request->validate([
                'bezoeker_id' => 'required|exists:bezoekers,id',
                'evenement_id' => 'required|exists:evenements,id',
                'prijs' => 'nullable|numeric|min:0',
                'aantal' => 'required|integer|min:1',
                'status' => 'required|in:wacht_op_betaling,betaald,actief,geannuleerd',
                'tijdslot' => 'nullable|string|max:255',
                'betaling_methode' => 'nullable|string|max:100',
                'transactie_id' => 'nullable|string|max:255',
                'is_actief' => 'boolean',
                'opmerking' => 'nullable|string|max:500',
                'interne_notitie' => 'nullable|string|max:500',
            ]);

            // Set betaald_op if status changes to betaald
            if ($validated['status'] === Ticket::STATUS_BETAALD && $ticket->status !== Ticket::STATUS_BETAALD) {
                $validated['betaald_op'] = now();
            }

            $ticket->update($validated);

            Log::info('Ticket bijgewerkt', [
                'ticket_id' => $ticket->id,
                'user_id' => Auth::id(),
                'changes' => $validated
            ]);

            return redirect()->route('tickets.index')->with('success', 'Ticket succesvol bijgewerkt!');
            
        } catch (Exception $e) {
            Log::error('Fout bij ticket update', [
                'error' => $e->getMessage(),
                'ticket_id' => $ticket->id,
                'user_id' => Auth::id()
            ]);
            return redirect()->back()->with('error', 'Fout bij bijwerken ticket: ' . $e->getMessage());
        }
    }

    /**
     * Soft delete ticket - only for organisator
     */
    public function destroy(Ticket $ticket)
    {
        try {
            if (!Auth::user()->isOrganisator()) {
                return redirect()->route('tickets.index')->with('error', 'Geen toegang tot deze functie.');
            }

            $ticket->update(['is_actief' => false]);

            Log::info('Ticket gedeactiveerd', [
                'ticket_id' => $ticket->id,
                'user_id' => Auth::id()
            ]);

            return redirect()->route('tickets.index')->with('success', 'Ticket succesvol gedeactiveerd!');
            
        } catch (Exception $e) {
            Log::error('Fout bij ticket destroy', [
                'error' => $e->getMessage(),
                'ticket_id' => $ticket->id,
                'user_id' => Auth::id()
            ]);
            return redirect()->back()->with('error', 'Fout bij verwijderen ticket: ' . $e->getMessage());
        }
    }

    /**
     * Cancel ticket - set status to geannuleerd
     */
    public function cancel(Request $request, Ticket $ticket)
    {
        try {
            if (!Auth::user()->isOrganisator()) {
                return redirect()->route('tickets.index')->with('error', 'Geen toegang tot deze functie.');
            }

            $validated = $request->validate([
                'annulering_reden' => 'required|string|max:500',
                'verstuur_refund_mail' => 'nullable|boolean',
            ]);

            $ticket->update([
                'status' => Ticket::STATUS_GEANNULEERD,
                'interne_notitie' => ($ticket->interne_notitie ?? '') . "\n\n[ANNULERING " . now()->format('d-m-Y H:i') . "]\n" . $validated['annulering_reden']
            ]);

            // TODO: Send refund email if requested
            if ($request->verstuur_refund_mail) {
                // Mail::to($ticket->bezoeker->email)->send(new TicketRefund($ticket));
            }

            Log::info('Ticket geannuleerd', [
                'ticket_id' => $ticket->id,
                'user_id' => Auth::id(),
                'reden' => $validated['annulering_reden']
            ]);

            return redirect()->route('tickets.index')->with('success', 'Ticket succesvol geannuleerd!');
            
        } catch (Exception $e) {
            Log::error('Fout bij ticket annuleren', [
                'error' => $e->getMessage(),
                'ticket_id' => $ticket->id,
                'user_id' => Auth::id()
            ]);
            return redirect()->back()->with('error', 'Fout bij annuleren ticket: ' . $e->getMessage());
        }
    }

    /**
     * Bezoeker ticket aankoop (vanaf event detail pagina)
     */
    public function purchase(Request $request, Evenement $evenement)
    {
        try {
            if (!Auth::user()->isBezoeker()) {
                return redirect()->back()->with('error', 'Alleen bezoekers kunnen tickets kopen.');
            }

            // Find or create bezoeker (link via email)
            $user = Auth::user();
            $bezoeker = Bezoeker::where('email', $user->email)->first();
            
            if (!$bezoeker) {
                // Maak bezoeker aan als deze nog niet bestaat
                $bezoeker = Bezoeker::create([
                    'naam' => $user->name,
                    'email' => $user->email,
                    'is_actief' => true,
                ]);
            }

            $validated = $request->validate([
                'aantal' => 'required|integer|min:1|max:10',
            ]);

            // Bereken totaalprijs
            $prijs_per_ticket = $evenement->ticket_prijs ?? 0.00;
            $totaal_prijs = $prijs_per_ticket * $validated['aantal'];

            // Create ticket met status "betaald" (direct payment)
            $ticket = Ticket::create([
                'bezoeker_id' => $bezoeker->id,
                'evenement_id' => $evenement->id,
                'aantal' => $validated['aantal'],
                'prijs' => $prijs_per_ticket,
                'status' => Ticket::STATUS_BETAALD,
                'betaald_op' => now(),
                'datum_aangemaakt' => now(),
                'is_actief' => true,
                'interne_notitie' => 'Direct gekocht via website op ' . now()->format('d-m-Y H:i') . ' - Totaal: €' . number_format($totaal_prijs, 2),
                'bevestigingsmail_verstuurd' => false,
            ]);

            Log::info('Ticket gekocht door bezoeker', [
                'ticket_id' => $ticket->id,
                'bezoeker_id' => $bezoeker->id,
                'evenement_id' => $evenement->id,
                'aantal' => $validated['aantal'],
                'totaal_prijs' => $totaal_prijs
            ]);

            // TODO: Verstuur bevestigingsmail
            // TODO: Integreer betaling via Mollie/Stripe

            return redirect()->route('tickets.my-tickets')
                ->with('success', 'Tickets succesvol gekocht! Je ontvangt een bevestigingsmail.');
            
        } catch (Exception $e) {
            Log::error('Fout bij ticket aankoop', [
                'error' => $e->getMessage(),
                'user_id' => Auth::id()
            ]);
            return redirect()->back()->with('error', 'Fout bij kopen ticket: ' . $e->getMessage());
        }
    }

    /**
     * Mijn Tickets - voor bezoekers
     */
    public function myTickets()
    {
        try {
            if (!Auth::user()->isBezoeker()) {
                return redirect()->route('dashboard')->with('error', 'Deze pagina is alleen voor bezoekers.');
            }

            // Link via email instead of user_id
            $bezoeker = Bezoeker::where('email', Auth::user()->email)->first();
            
            if (!$bezoeker) {
                return redirect()->route('dashboard')->with('error', 'Geen bezoeker profiel gevonden.');
            }

            $tickets = Ticket::where('bezoeker_id', $bezoeker->id)
                ->with('evenement')
                ->orderBy('datum_aangemaakt', 'desc')
                ->paginate(15);

            $stats = [
                'totaal' => $tickets->total(),
                'wacht_op_betaling' => Ticket::where('bezoeker_id', $bezoeker->id)->where('status', Ticket::STATUS_WACHT_OP_BETALING)->count(),
                'betaald' => Ticket::where('bezoeker_id', $bezoeker->id)->where('status', Ticket::STATUS_BETAALD)->count(),
                'actief' => Ticket::where('bezoeker_id', $bezoeker->id)->where('status', Ticket::STATUS_ACTIEF)->count(),
                'geannuleerd' => Ticket::where('bezoeker_id', $bezoeker->id)->where('status', Ticket::STATUS_GEANNULEERD)->count(),
            ];

            return view('tickets.my-tickets', compact('tickets', 'stats', 'bezoeker'));
            
        } catch (Exception $e) {
            Log::error('Fout bij ophalen mijn tickets', [
                'error' => $e->getMessage(),
                'user_id' => Auth::id()
            ]);
            return redirect()->route('dashboard')->with('error', 'Fout bij ophalen tickets.');
        }
    }

    /**
     * Bezoeker annuleert eigen ticket
     */
    public function cancelOwn(Request $request, Ticket $ticket)
    {
        try {
            $user = Auth::user();
            
            if (!$user->isBezoeker()) {
                return redirect()->back()->with('error', 'Alleen bezoekers kunnen tickets annuleren.');
            }

            // Link via email instead of user_id
            $bezoeker = Bezoeker::where('email', $user->email)->first();
            
            if (!$bezoeker || $ticket->bezoeker_id !== $bezoeker->id) {
                return redirect()->back()->with('error', 'Dit is niet jouw ticket.');
            }

            // Check of ticket al geannuleerd is
            if ($ticket->status === Ticket::STATUS_GEANNULEERD) {
                return redirect()->back()->with('error', 'Dit ticket is al geannuleerd.');
            }

            // Check of evenement binnen 24 uur is (annuleren niet meer mogelijk)
            $evenement = $ticket->evenement;
            $eventDate = $evenement ? \Carbon\Carbon::parse($evenement->datum) : null;
            
            if ($eventDate && $eventDate->isFuture() && now()->diffInHours($eventDate, false) < 24) {
                return redirect()->back()->with('error', 'Annuleren niet meer mogelijk. Het evenement is binnen 24 uur.');
            }

            // Check of evenement al geweest is
            if ($eventDate && $eventDate->isPast()) {
                return redirect()->back()->with('error', 'Dit evenement is al geweest. Annuleren niet mogelijk.');
            }

            $validated = $request->validate([
                'annulering_reden' => 'nullable|string|max:500',
            ]);

            $ticket->update([
                'status' => Ticket::STATUS_GEANNULEERD,
                'annulering_reden' => $validated['annulering_reden'] ?? 'Geannuleerd door bezoeker',
                'geannuleerd_op' => now(),
            ]);

            Log::info('Ticket geannuleerd door bezoeker', [
                'ticket_id' => $ticket->id,
                'bezoeker_id' => $bezoeker->id,
                'user_id' => $user->id
            ]);

            // TODO: Verstuur annuleringsbevestiging email

            return redirect()->route('tickets.my-tickets')
                ->with('success', 'Ticket succesvol geannuleerd! Je ontvangt een bevestiging per email.');
            
        } catch (Exception $e) {
            Log::error('Fout bij annuleren ticket', [
                'error' => $e->getMessage(),
                'ticket_id' => $ticket->id,
                'user_id' => Auth::id()
            ]);
            return redirect()->back()->with('error', 'Fout bij annuleren ticket: ' . $e->getMessage());
        }
    }

    /**
     * Toon edit form voor bezoeker om ticket te wijzigen
     */
    public function editOwn(Ticket $ticket)
    {
        try {
            $user = Auth::user();
            
            if (!$user->isBezoeker()) {
                return redirect()->back()->with('error', 'Alleen bezoekers kunnen tickets wijzigen.');
            }

            // Link via email instead of user_id
            $bezoeker = Bezoeker::where('email', $user->email)->first();
            
            if (!$bezoeker || $ticket->bezoeker_id !== $bezoeker->id) {
                return redirect()->back()->with('error', 'Dit is niet jouw ticket.');
            }

            // Check of ticket geannuleerd is
            if ($ticket->status === Ticket::STATUS_GEANNULEERD) {
                return redirect()->back()->with('error', 'Geannuleerde tickets kunnen niet worden gewijzigd.');
            }

            // Check of evenement binnen 24 uur is
            $evenement = $ticket->evenement;
            $eventDate = $evenement ? \Carbon\Carbon::parse($evenement->datum) : null;
            
            if ($eventDate && $eventDate->isFuture() && now()->diffInHours($eventDate, false) < 24) {
                return redirect()->back()->with('error', 'Wijzigen niet meer mogelijk. Het evenement is binnen 24 uur.');
            }

            return view('tickets.edit-own', compact('ticket'));
            
        } catch (Exception $e) {
            Log::error('Fout bij ticket edit form', [
                'error' => $e->getMessage(),
                'ticket_id' => $ticket->id,
                'user_id' => Auth::id()
            ]);
            return redirect()->back()->with('error', 'Fout bij ophalen ticket.');
        }
    }

    /**
     * Update ticket door bezoeker
     */
    public function updateOwn(Request $request, Ticket $ticket)
    {
        try {
            $user = Auth::user();
            
            if (!$user->isBezoeker()) {
                return redirect()->back()->with('error', 'Alleen bezoekers kunnen tickets wijzigen.');
            }

            // Link via email instead of user_id
            $bezoeker = Bezoeker::where('email', $user->email)->first();
            
            if (!$bezoeker || $ticket->bezoeker_id !== $bezoeker->id) {
                return redirect()->back()->with('error', 'Dit is niet jouw ticket.');
            }

            // Check of ticket geannuleerd is
            if ($ticket->status === Ticket::STATUS_GEANNULEERD) {
                return redirect()->back()->with('error', 'Geannuleerde tickets kunnen niet worden gewijzigd.');
            }

            // Check of evenement binnen 24 uur is
            $evenement = $ticket->evenement;
            $eventDate = $evenement ? \Carbon\Carbon::parse($evenement->datum) : null;
            
            if ($eventDate && $eventDate->isFuture() && now()->diffInHours($eventDate, false) < 24) {
                return redirect()->back()->with('error', 'Wijzigen niet meer mogelijk. Het evenement is binnen 24 uur.');
            }

            $validated = $request->validate([
                'aantal' => 'required|integer|min:1|max:10',
            ]);

            // Check beschikbaarheid als aantal wordt verhoogd
            if ($validated['aantal'] > $ticket->aantal) {
                $extraTickets = $validated['aantal'] - $ticket->aantal;
                $verkochteTickets = Ticket::where('evenement_id', $evenement->id)
                    ->whereIn('status', [Ticket::STATUS_BETAALD, Ticket::STATUS_ACTIEF])
                    ->sum('aantal');
                
                if ($evenement->max_bezoekers && ($verkochteTickets + $extraTickets) > $evenement->max_bezoekers) {
                    return redirect()->back()->with('error', 'Geen tickets meer beschikbaar voor het gewenste aantal.');
                }
            }

            // Herbereken prijs
            $oudAantal = $ticket->aantal;
            $nieuwAantal = $validated['aantal'];
            $prijsPerTicket = $ticket->prijs;
            $nieuweTotaalPrijs = $prijsPerTicket * $nieuwAantal;

            $ticket->update([
                'aantal' => $nieuwAantal,
                'totaal_prijs' => $nieuweTotaalPrijs,
                'interne_notitie' => ($ticket->interne_notitie ?? '') . ' | Gewijzigd: ' . $oudAantal . 'x -> ' . $nieuwAantal . 'x op ' . now()->format('d-m-Y H:i'),
            ]);

            Log::info('Ticket gewijzigd door bezoeker', [
                'ticket_id' => $ticket->id,
                'bezoeker_id' => $bezoeker->id,
                'oud_aantal' => $oudAantal,
                'nieuw_aantal' => $nieuwAantal
            ]);

            // TODO: Verstuur wijzigingsbevestiging email

            return redirect()->route('tickets.my-tickets')
                ->with('success', 'Ticket succesvol gewijzigd! Je ontvangt een bevestiging per email met de nieuwe gegevens.');
            
        } catch (Exception $e) {
            Log::error('Fout bij wijzigen ticket', [
                'error' => $e->getMessage(),
                'ticket_id' => $ticket->id,
                'user_id' => Auth::id()
            ]);
            return redirect()->back()->with('error', 'Fout bij wijzigen ticket: ' . $e->getMessage());
        }
    }
}


