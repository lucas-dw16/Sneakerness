<?php

namespace App\Http\Controllers;

use App\Models\Contactpersoon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;
use Exception;

class ContactpersoonController extends Controller
{
    /**
     * Display a listing of contactpersonen with statistics and filters
     *
     * @return \Illuminate\Contracts\View\View|\Illuminate\Http\RedirectResponse
     */
    public function index()
    {
        try {
            $user = Auth::user();
            Log::info('Contactpersonen index toegang door gebruiker', ['user_id' => $user->id, 'role' => $user->role]);

            // Query builder with role-based filtering
            $query = Contactpersoon::where('is_actief', true);

            // Als verkoper: alleen eigen contactpersonen via koppeltabel
            if ($user->isVerkoper()) {
                $verkoper = \App\Models\Verkoper::where('user_id', $user->id)->first();
                if ($verkoper) {
                    $query->whereHas('verkopers', function($q) use ($verkoper) {
                        $q->where('verkoper_id', $verkoper->id);
                    });
                } else {
                    // Geen verkoper profiel = geen contactpersonen
                    $query->whereRaw('1 = 0');
                }
            }
            // Organisator ziet alle contactpersonen (geen filter)

            // Search by naam or email
            if (request('search')) {
                $query->where(function ($q) {
                    $q->where('naam', 'like', '%' . request('search') . '%')
                      ->orWhere('email', 'like', '%' . request('search') . '%');
                });
            }

            // Filter by status
            if (request('status') === 'actief') {
                $query->where('is_actief', true);
            } elseif (request('status') === 'inactief') {
                $query->where('is_actief', false);
            }

            $contactpersonen = $query->latest('datum_gewijzigd')->paginate(15);

            // Statistics calculation based on what user can see
            if ($user->isVerkoper()) {
                $verkoper = \App\Models\Verkoper::where('user_id', $user->id)->first();
                if ($verkoper) {
                    $baseQuery = Contactpersoon::whereHas('verkopers', function($q) use ($verkoper) {
                        $q->where('verkoper_id', $verkoper->id);
                    });
                } else {
                    $baseQuery = Contactpersoon::whereRaw('1 = 0');
                }
            } else {
                $baseQuery = Contactpersoon::query();
            }

            $stats = [
                'total' => (clone $baseQuery)->where('is_actief', true)->count(),
                'actief' => (clone $baseQuery)->where('is_actief', true)->count(),
                'met_email' => (clone $baseQuery)->where('is_actief', true)->whereNotNull('email')->count(),
            ];

            return view('contactpersonen.index', compact('contactpersonen', 'stats'));
        } catch (Exception $e) {
            Log::error('Fout bij ophalen contactpersonen index', [
                'error' => $e->getMessage(),
                'user_id' => Auth::id()
            ]);
            return redirect()->route('dashboard')->with('error', 'Er is een fout opgetreden bij het laden van contactpersonen.');
        }
    }

    public function create()
    {
        // Alleen organisators mogen contactpersonen aanmaken
        if (!Auth::user()->isOrganisator()) {
            return redirect()->route('contactpersonen.index')
                ->with('error', 'Je hebt geen toestemming om contactpersonen aan te maken.');
        }

        return view('contactpersonen.create');
    }

    public function store(Request $request)
    {
        // Alleen organisators mogen contactpersonen aanmaken
        if (!Auth::user()->isOrganisator()) {
            return redirect()->route('contactpersonen.index')
                ->with('error', 'Je hebt geen toestemming om contactpersonen aan te maken.');
        }

        $validated = $request->validate([
            'naam' => 'required|string|max:255',
            'telefoonnummer' => 'required|string|regex:/^[0-9+\-\s()]+$/|max:20|unique:contactpersoons,telefoonnummer',
            'email' => 'required|email|max:255|unique:contactpersoons,email',
            'opmerking' => 'nullable|string|max:1000',
        ], [
            'telefoonnummer.regex' => 'Telefoonnummer mag alleen cijfers, +, -, spaties en haakjes bevatten.',
            'telefoonnummer.unique' => 'Dit telefoonnummer is al in gebruik.',
            'email.unique' => 'Dit e-mailadres is al in gebruik.',
        ]);

        $validated['is_actief'] = true;
        Contactpersoon::create($validated);

        return redirect()->route('contactpersonen.index')->with('success', 'Contactpersoon succesvol aangemaakt!');
    }

    public function show(Contactpersoon $contactpersoon)
    {
        return view('contactpersonen.show', compact('contactpersoon'));
    }

    public function edit(Contactpersoon $contactpersoon)
    {
        // Alleen organisators mogen contactpersonen bewerken
        if (!Auth::user()->isOrganisator()) {
            return redirect()->route('contactpersonen.index')
                ->with('error', 'Je hebt geen toestemming om contactpersonen te bewerken.');
        }

        return view('contactpersonen.edit', compact('contactpersoon'));
    }

    public function update(Request $request, Contactpersoon $contactpersoon)
    {
        // Alleen organisators mogen contactpersonen bewerken
        if (!Auth::user()->isOrganisator()) {
            return redirect()->route('contactpersonen.index')
                ->with('error', 'Je hebt geen toestemming om contactpersonen te bewerken.');
        }

        $validated = $request->validate([
            'naam' => 'required|string|max:255',
            'telefoonnummer' => [
                'required',
                'string',
                'regex:/^[0-9+\-\s()]+$/',
                'max:20',
                \Illuminate\Validation\Rule::unique('contactpersoons', 'telefoonnummer')->ignore($contactpersoon->id)
            ],
            'email' => [
                'required',
                'email',
                'max:255',
                \Illuminate\Validation\Rule::unique('contactpersoons', 'email')->ignore($contactpersoon->id)
            ],
            'is_actief' => 'boolean',
            'opmerking' => 'nullable|string|max:1000',
        ], [
            'naam.required' => 'Naam is verplicht.',
            'telefoonnummer.required' => 'Telefoonnummer is verplicht.',
            'telefoonnummer.regex' => 'Telefoonnummer mag alleen cijfers, +, -, spaties en haakjes bevatten.',
            'telefoonnummer.unique' => 'Dit telefoonnummer is al in gebruik.',
            'email.required' => 'E-mailadres is verplicht.',
            'email.email' => 'Voer een geldig e-mailadres in.',
            'email.unique' => 'Dit e-mailadres is al in gebruik.',
        ]);

        $contactpersoon->update($validated);

        Log::info('Contactpersoon bijgewerkt', [
            'contactpersoon_id' => $contactpersoon->id,
            'updated_by' => Auth::id()
        ]);

        return redirect()->route('contactpersonen.index')
            ->with('success', 'Contactpersoon succesvol bijgewerkt.');
    }

    public function destroy(Contactpersoon $contactpersoon)
    {
        try {
            // Alleen organisators mogen contactpersonen verwijderen
            if (!Auth::user()->isOrganisator()) {
                return redirect()->route('contactpersonen.index')
                    ->with('error', 'Je hebt geen toestemming om contactpersonen te verwijderen.');
            }

            // Check of contactpersoon nog gekoppeld is aan verkopers
            $gekoppeldeVerkopers = $contactpersoon->verkopers()
                ->wherePivot('is_actief', true)
                ->count();

            if ($gekoppeldeVerkopers > 0) {
                return redirect()->route('contactpersonen.index')
                    ->with('error', 'Verwijderen niet mogelijk, contactpersoon is nog gekoppeld aan ' . $gekoppeldeVerkopers . ' actieve verkoper(s).');
            }

            // Permanent verwijderen
            $contactpersoonNaam = $contactpersoon->naam;
            $contactpersoon->delete();

            Log::info('Contactpersoon verwijderd', [
                'contactpersoon_id' => $contactpersoon->id,
                'contactpersoon_naam' => $contactpersoonNaam,
                'deleted_by' => Auth::id()
            ]);

            return redirect()->route('contactpersonen.index')
                ->with('success', 'Contactpersoon succesvol verwijderd.');
        } catch (Exception $e) {
            Log::error('Error bij verwijderen contactpersoon', [
                'contactpersoon_id' => $contactpersoon->id ?? null,
                'error' => $e->getMessage()
            ]);
            return back()->with('error', 'Er ging iets mis bij het verwijderen.');
        }
    }

    /**
     * Koppel contactpersoon aan verkoper
     */
    public function koppelVerkoper(Request $request, Contactpersoon $contactpersoon)
    {
        try {
            if (!Auth::user()->isOrganisator()) {
                return back()->with('error', 'Je hebt geen toestemming voor deze actie.');
            }

            $validated = $request->validate([
                'verkoper_id' => 'required|exists:verkopers,id',
                'opmerking' => 'nullable|string|max:500',
            ]);

            // Check of actieve koppeling al bestaat
            if ($contactpersoon->verkopers()->where('verkoper_id', $validated['verkoper_id'])->wherePivot('is_actief', true)->exists()) {
                return back()->with('error', 'Contactpersoon is al gekoppeld aan deze verkoper.');
            }

            // Maak koppeling
            $contactpersoon->verkopers()->attach($validated['verkoper_id'], [
                'is_actief' => true,
                'opmerking' => $validated['opmerking'] ?? null,
            ]);

            Log::info('Contactpersoon gekoppeld aan verkoper', [
                'contactpersoon_id' => $contactpersoon->id,
                'verkoper_id' => $validated['verkoper_id'],
                'by_user' => Auth::id()
            ]);

            return back()->with('success', 'Contactpersoon succesvol gekoppeld aan verkoper.');
        } catch (Exception $e) {
            Log::error('Error bij koppelen contactpersoon', [
                'error' => $e->getMessage()
            ]);
            return back()->with('error', 'Er ging iets mis bij het koppelen.');
        }
    }

    /**
     * Ontkoppel contactpersoon van verkoper
     */
    public function ontkoppelVerkoper(Request $request, Contactpersoon $contactpersoon, $verkoperId)
    {
        try {
            if (!Auth::user()->isOrganisator()) {
                return back()->with('error', 'Je hebt geen toestemming voor deze actie.');
            }

            // Check of koppeling bestaat
            $koppeling = $contactpersoon->verkopers()
                ->where('verkoper_id', $verkoperId)
                ->wherePivot('is_actief', true)
                ->first();

            if (!$koppeling) {
                return back()->with('error', 'Geen actieve verkoper gekoppeld aan deze contactpersoon.');
            }

            // Verwijder koppeling (soft delete via pivot)
            $contactpersoon->verkopers()->updateExistingPivot($verkoperId, [
                'is_actief' => false,
            ]);

            Log::info('Contactpersoon losgekoppeld van verkoper', [
                'contactpersoon_id' => $contactpersoon->id,
                'verkoper_id' => $verkoperId,
                'by_user' => Auth::id()
            ]);

            return back()->with('success', 'Contactpersoon succesvol losgekoppeld van verkoper.');
        } catch (Exception $e) {
            Log::error('Error bij ontkoppelen contactpersoon', [
                'error' => $e->getMessage()
            ]);
            return back()->with('error', 'Er ging iets mis bij het loskoppelen.');
        }
    }

    /**
     * Ontkoppel contactpersoon van alle verkopers
     */
    public function ontkoppelAlleVerkopers(Request $request, Contactpersoon $contactpersoon)
    {
        try {
            if (!Auth::user()->isOrganisator()) {
                return back()->with('error', 'Je hebt geen toestemming voor deze actie.');
            }

            // Check of er actieve koppelingen zijn
            $actieveKoppelingen = $contactpersoon->verkopers()
                ->wherePivot('is_actief', true)
                ->count();

            if ($actieveKoppelingen === 0) {
                return back()->with('error', 'Deze contactpersoon is aan niemand gekoppeld.');
            }

            // Ontkoppel alle actieve koppelingen
            $contactpersoon->verkopers()
                ->wherePivot('is_actief', true)
                ->get()
                ->each(function($verkoper) use ($contactpersoon) {
                    $contactpersoon->verkopers()->updateExistingPivot($verkoper->id, [
                        'is_actief' => false,
                    ]);
                });

            Log::info('Contactpersoon losgekoppeld van alle verkopers', [
                'contactpersoon_id' => $contactpersoon->id,
                'aantal_koppelingen' => $actieveKoppelingen,
                'by_user' => Auth::id()
            ]);

            return back()->with('success', "Contactpersoon succesvol losgekoppeld van {$actieveKoppelingen} verkoper(s).");
        } catch (Exception $e) {
            Log::error('Error bij ontkoppelen alle verkopers', [
                'error' => $e->getMessage()
            ]);
            return back()->with('error', 'Er ging iets mis bij het loskoppelen.');
        }
    }
}

