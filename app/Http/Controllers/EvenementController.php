<?php

namespace App\Http\Controllers;

use App\Models\Evenement;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;
use Exception;

/**
 * EvenementController - Beheer evenementen
 * 
 * Functionaliteit:
 * - CRUD operaties voor evenementen
 * - Search en filter functionaliteit
 * - Statistics voor dashboard
 * - Comprehensive error handling
 * - Technical logging
 * - Flash messages voor user feedback
 * 
 * @author Sneakerness Team
 * @version 1.0
 */
class EvenementController extends Controller
{
    /**
     * Display a listing of evenementen met search, filters en statistics
     * 
     * Features:
     * - Search op naam en locatie
     * - Filter op status (actief/inactief) en datum (upcoming/past)
     * - Statistics: totaal, actief, upcoming, beschikbare stands
     * - Pagination
     * 
     * @param Request $request
     * @return \Illuminate\View\View|\Illuminate\Http\RedirectResponse
     */
    public function index(Request $request)
    {
        try {
            Log::info('Evenementen index pagina wordt geladen', [
                'user_id' => Auth::id(),
                'filters' => $request->only(['search', 'status', 'datum_filter'])
            ]);

            // Query builder met eager loading voor performance
            $query = Evenement::query()
                ->withCount(['stands', 'tickets', 'prijzen']);

            // Search functionaliteit
            if ($search = $request->input('search')) {
                $query->where(function ($q) use ($search) {
                    $q->where('naam', 'like', "%{$search}%")
                      ->orWhere('locatie', 'like', "%{$search}%");
                });
                
                Log::info('Evenementen zoeken', ['search_term' => $search]);
            }

            // Filter op status
            if ($request->filled('status')) {
                $status = $request->input('status') === 'actief';
                $query->where('is_actief', $status);
            }

            // Filter op datum (upcoming/past)
            if ($request->filled('datum_filter')) {
                if ($request->input('datum_filter') === 'upcoming') {
                    $query->where('datum', '>=', now());
                } elseif ($request->input('datum_filter') === 'past') {
                    $query->where('datum', '<', now());
                }
            }

            // Statistics
            $stats = [
                'total' => Evenement::count(),
                'actief' => Evenement::where('is_actief', true)->count(),
                'upcoming' => Evenement::where('datum', '>=', now())->where('is_actief', true)->count(),
                'beschikbare_stands' => Evenement::where('is_actief', true)->sum('beschikbare_stands'),
            ];

            // Sorteer op datum (meest recente eerst)
            $evenementen = $query->latest('datum')->paginate(12)->withQueryString();

            Log::info('Evenementen index succesvol geladen', [
                'total_found' => $evenementen->total(),
                'stats' => $stats
            ]);

            return view('evenementen.index', compact('evenementen', 'stats'));

        } catch (Exception $e) {
            Log::error('Error bij laden evenementen index', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            return back()->with('error', 'Er ging iets mis bij het laden van evenementen.');
        }
    }

    /**
     * Show the form for creating a new evenement
     * 
     * @return \Illuminate\View\View|\Illuminate\Http\RedirectResponse
     */
    public function create()
    {
        try {
            Log::info('Evenement create form wordt geopend', ['user_id' => Auth::id()]);
            return view('evenementen.create');
        } catch (Exception $e) {
            Log::error('Error bij openen evenement create form', [
                'error' => $e->getMessage()
            ]);
            return back()->with('error', 'Er ging iets mis bij het openen van het formulier.');
        }
    }

    /**
     * Store a newly created evenement in storage
     * 
     * Validatie:
     * - Naam is verplicht (max 255 karakters)
     * - Datum moet in de toekomst liggen
     * - Locatie is verplicht
     * - Aantal tickets per tijdslot minimaal 1
     * - Beschikbare stands minimaal 0
     * 
     * @param Request $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function store(Request $request)
    {
        try {
            Log::info('Start aanmaken nieuw evenement', [
                'user_id' => Auth::id(),
                'data' => $request->except(['_token'])
            ]);

            // Validatie met custom messages
            $validated = $request->validate([
                'naam' => 'required|string|max:255',
                'datum' => 'required|date|after_or_equal:today',
                'locatie' => 'required|string|max:255',
                'aantal_tickets_per_tijdslot' => 'required|integer|min:1',
                'beschikbare_stands' => 'required|integer|min:0',
                'opmerking' => 'nullable|string|max:1000',
            ], [
                'naam.required' => 'Naam is verplicht',
                'datum.required' => 'Datum is verplicht',
                'datum.after_or_equal' => 'Datum moet vandaag of in de toekomst zijn',
                'locatie.required' => 'Locatie is verplicht',
                'aantal_tickets_per_tijdslot.min' => 'Minimaal 1 ticket per tijdslot',
                'beschikbare_stands.min' => 'Beschikbare stands kan niet negatief zijn',
            ]);

            // Standaard is_actief op true
            $validated['is_actief'] = true;

            $evenement = Evenement::create($validated);

            Log::info('Evenement succesvol aangemaakt', [
                'evenement_id' => $evenement->id,
                'naam' => $evenement->naam,
                'datum' => $evenement->datum,
                'created_by' => Auth::id()
            ]);

            return redirect()
                ->route('evenementen.index')
                ->with('success', "Evenement '{$evenement->naam}' is succesvol aangemaakt!");

        } catch (\Illuminate\Validation\ValidationException $e) {
            Log::warning('Validatie fout bij aanmaken evenement', [
                'errors' => $e->errors()
            ]);
            throw $e; // Re-throw voor form validation errors

        } catch (Exception $e) {
            Log::error('Error bij aanmaken evenement', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
                'user_id' => Auth::id()
            ]);

            return back()
                ->withInput()
                ->with('error', 'Er ging iets mis bij het aanmaken van het evenement. Probeer het opnieuw.');
        }
    }

    /**
     * Display the specified evenement
     * 
     * @param Evenement $evenement
     * @return \Illuminate\View\View|\Illuminate\Http\RedirectResponse
     */
    public function show(Evenement $evenement)
    {
        try {
            Log::info('Evenement details worden bekeken', [
                'evenement_id' => $evenement->id,
                'user_id' => Auth::id()
            ]);

            // Laad relaties
            $evenement->load(['stands', 'tickets', 'prijzen']);

            return view('evenementen.show', compact('evenement'));

        } catch (Exception $e) {
            Log::error('Error bij tonen evenement details', [
                'evenement_id' => $evenement->id,
                'error' => $e->getMessage()
            ]);

            return back()->with('error', 'Er ging iets mis bij het laden van evenement details.');
        }
    }

    /**
     * Show the form for editing the specified evenement
     * 
     * @param Evenement $evenement
     * @return \Illuminate\View\View|\Illuminate\Http\RedirectResponse
     */
    public function edit(Evenement $evenement)
    {
        try {
            Log::info('Evenement edit form wordt geopend', [
                'evenement_id' => $evenement->id,
                'user_id' => Auth::id()
            ]);

            return view('evenementen.edit', compact('evenement'));

        } catch (Exception $e) {
            Log::error('Error bij openen evenement edit form', [
                'evenement_id' => $evenement->id,
                'error' => $e->getMessage()
            ]);

            return back()->with('error', 'Er ging iets mis bij het openen van het formulier.');
        }
    }

    /**
     * Update the specified evenement in storage
     * 
     * @param Request $request
     * @param Evenement $evenement
     * @return \Illuminate\Http\RedirectResponse
     */
    public function update(Request $request, Evenement $evenement)
    {
        try {
            Log::info('Start bijwerken evenement', [
                'evenement_id' => $evenement->id,
                'user_id' => Auth::id(),
                'changes' => $request->except(['_token', '_method'])
            ]);

            $validated = $request->validate([
                'naam' => 'required|string|max:255',
                'datum' => 'required|date',
                'locatie' => 'required|string|max:255',
                'aantal_tickets_per_tijdslot' => 'required|integer|min:1',
                'beschikbare_stands' => 'required|integer|min:0',
                'is_actief' => 'boolean',
                'opmerking' => 'nullable|string|max:1000',
            ]);

            $oldData = $evenement->toArray();
            $evenement->update($validated);

            Log::info('Evenement succesvol bijgewerkt', [
                'evenement_id' => $evenement->id,
                'naam' => $evenement->naam,
                'old_data' => $oldData,
                'new_data' => $evenement->fresh()->toArray(),
                'updated_by' => Auth::id()
            ]);

            return redirect()
                ->route('evenementen.index')
                ->with('success', "Evenement '{$evenement->naam}' is succesvol bijgewerkt!");

        } catch (\Illuminate\Validation\ValidationException $e) {
            Log::warning('Validatie fout bij bijwerken evenement', [
                'evenement_id' => $evenement->id,
                'errors' => $e->errors()
            ]);
            throw $e;

        } catch (Exception $e) {
            Log::error('Error bij bijwerken evenement', [
                'evenement_id' => $evenement->id,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            return back()
                ->withInput()
                ->with('error', 'Er ging iets mis bij het bijwerken van het evenement. Probeer het opnieuw.');
        }
    }

    /**
     * Remove the specified evenement from storage (soft delete)
     * 
     * Let op: Evenementen worden gedeactiveerd, niet verwijderd
     * Dit is belangrijk voor historische data en relaties
     * 
     * @param Evenement $evenement
     * @return \Illuminate\Http\RedirectResponse
     */
    public function destroy(Evenement $evenement)
    {
        try {
            Log::info('Start deactiveren evenement', [
                'evenement_id' => $evenement->id,
                'naam' => $evenement->naam,
                'user_id' => Auth::id()
            ]);

            // Check of er actieve relaties zijn
            $activeStands = $evenement->stands()->where('is_beschikbaar', true)->count();
            $activeTickets = $evenement->tickets()->where('is_betaald', true)->count();

            if ($activeStands > 0 || $activeTickets > 0) {
                Log::warning('Evenement kan niet worden gedeactiveerd vanwege actieve relaties', [
                    'evenement_id' => $evenement->id,
                    'active_stands' => $activeStands,
                    'active_tickets' => $activeTickets
                ]);

                return back()->with('warning', 
                    "Evenement '{$evenement->naam}' heeft nog actieve stands of tickets en kan niet worden gedeactiveerd."
                );
            }

            $evenement->update(['is_actief' => false]);

            Log::info('Evenement succesvol gedeactiveerd', [
                'evenement_id' => $evenement->id,
                'naam' => $evenement->naam,
                'deactivated_by' => Auth::id()
            ]);

            return redirect()
                ->route('evenementen.index')
                ->with('success', "Evenement '{$evenement->naam}' is succesvol gedeactiveerd!");

        } catch (Exception $e) {
            Log::error('Error bij deactiveren evenement', [
                'evenement_id' => $evenement->id,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            return back()->with('error', 'Er ging iets mis bij het deactiveren van het evenement. Probeer het opnieuw.');
        }
    }
}

