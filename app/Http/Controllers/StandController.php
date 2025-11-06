<?php

namespace App\Http\Controllers;

use App\Models\Stand;
use App\Models\Verkoper;
use App\Models\Evenement;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;
use Exception;

class StandController extends Controller
{
    public function index(Request $request)
    {
        try {
            $user = Auth::user();
            $query = Stand::with('verkoper', 'evenement');

            // Als verkoper: alleen eigen stands
            if ($user->isVerkoper()) {
                $verkoper = \App\Models\Verkoper::where('user_id', $user->id)->first();
                if ($verkoper) {
                    $query->where('verkoper_id', $verkoper->id);
                } else {
                    // Geen verkoper profiel = geen stands
                    $query->whereRaw('1 = 0');
                }
            }
            // Organisator ziet alles (geen filter)

            if ($search = $request->input('search')) {
                $query->whereHas('verkoper', function($q) use ($search) {
                    $q->where('naam', 'like', "%{$search}%");
                });
            }

            if ($request->filled('stand_type')) {
                $query->where('stand_type', $request->input('stand_type'));
            }

            if ($request->filled('status')) {
                $query->where('verhuurd_status', $request->input('status') === 'verhuurd');
            }

            $stands = $query->latest('datum_gewijzigd')->paginate(15)->withQueryString();

            // Stats gebaseerd op wat de user mag zien
            if ($user->isVerkoper()) {
                $verkoper = \App\Models\Verkoper::where('user_id', $user->id)->first();
                $baseQuery = $verkoper ? Stand::where('verkoper_id', $verkoper->id) : Stand::whereRaw('1 = 0');
            } else {
                $baseQuery = Stand::query();
            }

            $stats = [
                'total' => (clone $baseQuery)->count(),
                'verhuurd' => (clone $baseQuery)->where('verhuurd_status', true)->count(),
                'beschikbaar' => (clone $baseQuery)->where('verhuurd_status', false)->where('is_actief', true)->count(),
                'type_a' => (clone $baseQuery)->where('stand_type', 'A')->count(),
                'type_aa' => (clone $baseQuery)->where('stand_type', 'AA')->count(),
                'type_aa_plus' => (clone $baseQuery)->where('stand_type', 'AA+')->count(),
            ];

            Log::info('Stands index geladen', ['user_id' => Auth::id(), 'role' => $user->role]);

            return view('stands.index', compact('stands', 'stats'));
        } catch (Exception $e) {
            Log::error('Error bij laden stands', ['error' => $e->getMessage()]);
            return back()->with('error', 'Er ging iets mis bij het laden van stands.');
        }
    }

    public function create()
    {
        try {
            $verkopers = Verkoper::where('is_actief', true)->get();
            $evenementen = Evenement::where('is_actief', true)->get();
            return view('stands.create', compact('verkopers', 'evenementen'));
        } catch (Exception $e) {
            Log::error('Error bij openen stand create form', ['error' => $e->getMessage()]);
            return back()->with('error', 'Formulier kon niet worden geladen.');
        }
    }

    public function store(Request $request)
    {
        try {
            $validated = $request->validate([
                'evenement_id' => 'required|exists:evenements,id',
                'verkoper_id' => 'nullable|exists:verkopers,id',
                'stand_type' => 'required|in:A,AA,AA+',
                'prijs' => 'required|numeric|min:0',
                'verhuurd_status' => 'boolean',
                'opmerking' => 'nullable|string|max:1000',
            ]);

            $validated['is_actief'] = true;
            $stand = Stand::create($validated);

            Log::info('Stand aangemaakt', ['stand_id' => $stand->id, 'created_by' => Auth::id()]);

            return redirect()->route('stands.index')->with('success', 'Stand succesvol aangemaakt!');
        } catch (\Illuminate\Validation\ValidationException $e) {
            throw $e;
        } catch (Exception $e) {
            Log::error('Error bij aanmaken stand', ['error' => $e->getMessage()]);
            return back()->withInput()->with('error', 'Er ging iets mis bij het aanmaken van de stand.');
        }
    }

    public function show(Stand $stand)
    {
        try {
            $stand->load('verkoper', 'evenement');
            return view('stands.show', compact('stand'));
        } catch (Exception $e) {
            Log::error('Error bij tonen stand', ['stand_id' => $stand->id, 'error' => $e->getMessage()]);
            return back()->with('error', 'Stand kon niet worden geladen.');
        }
    }

    public function edit(Stand $stand)
    {
        try {
            $user = Auth::user();

            // Voor verkopers: check ownership en of event nog niet begonnen is
            if ($user->isVerkoper()) {
                $verkoper = Verkoper::where('user_id', $user->id)->first();
                
                // Check of stand van deze verkoper is
                if (!$verkoper || $stand->verkoper_id !== $verkoper->id) {
                    return redirect()->route('stands.index')
                        ->with('error', 'Je kunt alleen je eigen stands wijzigen.');
                }

                // Check of evenement nog niet begonnen is
                if ($stand->evenement && $stand->evenement->datum < now()) {
                    return redirect()->route('stands.index')
                        ->with('warning', 'Je kunt geen wijzigingen aanbrengen omdat het evenement al begonnen is.');
                }

                // Verkoper krijgt een beperkte edit view
                return view('stands.edit-verkoper', compact('stand'));
            }

            // Voor organisators: volledige toegang
            $verkopers = Verkoper::where('is_actief', true)->get();
            $evenementen = Evenement::where('is_actief', true)->get();
            return view('stands.edit', compact('stand', 'verkopers', 'evenementen'));
        } catch (Exception $e) {
            Log::error('Error bij openen stand edit form', ['error' => $e->getMessage()]);
            return back()->with('error', 'Formulier kon niet worden geladen.');
        }
    }

    public function update(Request $request, Stand $stand)
    {
        try {
            $user = Auth::user();

            // Voor verkopers: extra validaties
            if ($user->isVerkoper()) {
                $verkoper = Verkoper::where('user_id', $user->id)->first();
                
                // Check ownership
                if (!$verkoper || $stand->verkoper_id !== $verkoper->id) {
                    return redirect()->route('stands.index')
                        ->with('error', 'Je kunt alleen je eigen stands wijzigen.');
                }

                // Check of evenement al afgelopen is
                if ($stand->evenement && $stand->evenement->isAfgelopen()) {
                    return back()
                        ->with('error', 'Dit evenement is al afgelopen. Je kunt geen wijzigingen meer aanbrengen.');
                }

                // Check of evenement binnen 24 uur begint
                if ($stand->evenement && $stand->evenement->isBinnen24Uur()) {
                    return back()
                        ->with('error', 'Het evenement begint binnen 24 uur. Je kunt geen wijzigingen meer aanbrengen.');
                }

                // Verkopers kunnen alleen opmerking wijzigen
                $validated = $request->validate([
                    'opmerking' => 'nullable|string|max:1000',
                ]);

                $stand->update($validated);

                Log::info('Stand bijgewerkt door verkoper', [
                    'stand_id' => $stand->id, 
                    'verkoper_id' => $verkoper->id,
                    'user_id' => $user->id
                ]);

                return redirect()->route('stands.index')
                    ->with('success', 'Je stand is succesvol bijgewerkt!');
            }

            // Voor organisators: volledige validatie
            $validated = $request->validate([
                'evenement_id' => 'required|exists:evenements,id',
                'verkoper_id' => 'nullable|exists:verkopers,id',
                'stand_type' => 'required|in:A,AA,AA+',
                'prijs' => 'required|numeric|min:0',
                'verhuurd_status' => 'boolean',
                'is_actief' => 'boolean',
                'opmerking' => 'nullable|string|max:1000',
            ]);

            $stand->update($validated);

            Log::info('Stand bijgewerkt', ['stand_id' => $stand->id, 'updated_by' => Auth::id()]);

            return redirect()->route('stands.index')->with('success', 'Stand succesvol bijgewerkt!');
        } catch (\Illuminate\Validation\ValidationException $e) {
            throw $e;
        } catch (Exception $e) {
            Log::error('Error bij bijwerken stand', ['error' => $e->getMessage()]);
            return back()->withInput()->with('error', 'Er ging iets mis bij het bijwerken.');
        }
    }

    public function destroy(Stand $stand)
    {
        try {
            $user = Auth::user();

            // Check of het een verkoper is die zijn eigen reservering wil annuleren
            if ($user->isVerkoper()) {
                $verkoper = Verkoper::where('user_id', $user->id)->first();
                
                // Check of deze stand van deze verkoper is
                if (!$verkoper || $stand->verkoper_id !== $verkoper->id) {
                    return back()->with('error', 'Je kunt alleen je eigen reserveringen annuleren.');
                }

                // Check of evenement al afgelopen is
                if ($stand->evenement && $stand->evenement->isAfgelopen()) {
                    return back()
                        ->with('error', 'Dit evenement is al afgelopen. Je kunt je reservering niet meer annuleren.');
                }

                // Check of evenement binnen 24 uur begint
                if ($stand->evenement && $stand->evenement->isBinnen24Uur()) {
                    return back()
                        ->with('error', 'Het evenement begint binnen 24 uur. Je kunt je reservering niet meer annuleren.');
                }

                // Annuleer de reservering
                $stand->update([
                    'verkoper_id' => null,
                    'verhuurd_status' => false,
                    'opmerking' => ($stand->opmerking ? $stand->opmerking . "\n\n" : '') . 
                                  '--- RESERVERING GEANNULEERD ---' . "\n" .
                                  'Datum: ' . now()->format('d-m-Y H:i') . "\n" .
                                  'Geannuleerd door: ' . $verkoper->naam
                ]);

                Log::info('Stand reservering geannuleerd', [
                    'stand_id' => $stand->id,
                    'verkoper_id' => $verkoper->id,
                    'user_id' => $user->id
                ]);

                return redirect()->route('stands.index')->with('success', 'Reservering succesvol geannuleerd! De stand is weer beschikbaar.');
            }

            // Voor organisators: deactiveer de stand
            if ($user->isOrganisator()) {
                $stand->update(['is_actief' => false]);
                Log::info('Stand gedeactiveerd', ['stand_id' => $stand->id, 'deactivated_by' => Auth::id()]);
                return redirect()->route('stands.index')->with('success', 'Stand succesvol gedeactiveerd!');
            }

            return back()->with('error', 'Je hebt geen toestemming om deze actie uit te voeren.');
        } catch (Exception $e) {
            Log::error('Error bij verwijderen/annuleren stand', ['error' => $e->getMessage()]);
            return back()->with('error', 'Er ging iets mis bij het verwerken van je verzoek.');
        }
    }

    /**
     * 🏬 BESCHIKBARE STANDS
     * Toon alle stands die nog niet gereserveerd zijn (verkoper_id = NULL)
     * Verkopers kunnen hier stands bekijken en reserveren
     */
    public function beschikbaar(Request $request)
    {
        try {
            $query = Stand::with('evenement')
                ->whereNull('verkoper_id')  // Nog niet gereserveerd
                ->where('is_actief', true)
                ->where('verhuurd_status', false);

            // Filter op evenement
            if ($request->filled('evenement_id')) {
                $query->where('evenement_id', $request->input('evenement_id'));
            }

            // Filter op stand type
            if ($request->filled('stand_type')) {
                $query->where('stand_type', $request->input('stand_type'));
            }

            // Filter op maximale prijs
            if ($request->filled('max_prijs')) {
                $query->where('prijs', '<=', $request->input('max_prijs'));
            }

            $beschikbare_stands = $query->orderBy('prijs', 'asc')->paginate(12)->withQueryString();

            // Haal alle actieve evenementen op voor filter dropdown
            $evenementen = Evenement::where('is_actief', true)
                ->where('datum', '>=', now())
                ->orderBy('datum')
                ->get();

            Log::info('Beschikbare stands bekeken', ['user_id' => Auth::id(), 'count' => $beschikbare_stands->count()]);

            return view('stands.beschikbaar', compact('beschikbare_stands', 'evenementen'));
        } catch (Exception $e) {
            Log::error('Error bij laden beschikbare stands', ['error' => $e->getMessage()]);
            return back()->with('error', 'Er ging iets mis bij het laden van beschikbare stands.');
        }
    }

    /**
     * 🎯 RESERVEER STAND
     * Start het reserveringsproces voor een stand
     * Verkoper moet ingelogd zijn en een profiel hebben
     */
    public function reserveer(Request $request, Stand $stand)
    {
        try {
            $user = Auth::user();

            // Check of user verkoper is
            if (!$user->isVerkoper()) {
                return redirect()->route('stands.beschikbaar')
                    ->with('error', 'Alleen verkopers kunnen stands reserveren. Neem contact op met de organisatie.');
            }

            // Check of verkoper profiel bestaat
            $verkoper = Verkoper::where('user_id', $user->id)->first();
            if (!$verkoper) {
                return redirect()->route('stands.beschikbaar')
                    ->with('error', 'Je hebt nog geen verkoper profiel. Neem contact op met de organisatie.');
            }

            // Check of stand nog beschikbaar is
            if ($stand->verkoper_id !== null) {
                return redirect()->route('stands.beschikbaar')
                    ->with('error', 'Deze stand is helaas al gereserveerd door een andere verkoper.');
            }

            if (!$stand->is_actief || $stand->verhuurd_status) {
                return redirect()->route('stands.beschikbaar')
                    ->with('error', 'Deze stand is niet meer beschikbaar.');
            }

            // Sla reservering info op in sessie voor payment flow
            session([
                'stand_reservering' => [
                    'stand_id' => $stand->id,
                    'verkoper_id' => $verkoper->id,
                    'prijs' => $stand->prijs,
                    'evenement_naam' => $stand->evenement->naam ?? 'Evenement',
                    'stand_nummer' => $stand->nummer ?? 'Stand #' . $stand->id,
                ]
            ]);

            Log::info('Stand reservering gestart', [
                'stand_id' => $stand->id,
                'verkoper_id' => $verkoper->id,
                'user_id' => $user->id
            ]);

            // Redirect naar payment controller
            return redirect()->route('payment.stand.create', ['stand' => $stand->id]);

        } catch (Exception $e) {
            Log::error('Error bij reserveren stand', [
                'stand_id' => $stand->id,
                'error' => $e->getMessage()
            ]);
            return back()->with('error', 'Er ging iets mis bij het reserveren van de stand.');
        }
    }
}

