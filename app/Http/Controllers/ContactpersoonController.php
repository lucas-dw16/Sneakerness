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
            Log::info('Contactpersonen index toegang door gebruiker', ['user_id' => Auth::id()]);

            // Statistics calculation
            $stats = [
                'total' => Contactpersoon::where('is_actief', true)->count(),
                'actief' => Contactpersoon::where('is_actief', true)->count(),
                'met_email' => Contactpersoon::where('is_actief', true)->whereNotNull('email')->count(),
            ];

            // Query builder with filters
            $query = Contactpersoon::where('is_actief', true);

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
        return view('contactpersonen.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'naam' => 'required|string|max:255',
            'telefoonnummer' => 'required|string',
            'email' => 'required|email',
            'opmerking' => 'nullable|string',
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
        return view('contactpersonen.edit', compact('contactpersoon'));
    }

    public function update(Request $request, Contactpersoon $contactpersoon)
    {
        $validated = $request->validate([
            'naam' => 'required|string|max:255',
            'telefoonnummer' => 'required|string',
            'email' => 'required|email',
            'is_actief' => 'boolean',
            'opmerking' => 'nullable|string',
        ]);

        $contactpersoon->update($validated);
        return redirect()->route('contactpersonen.index')->with('success', 'Contactpersoon succesvol bijgewerkt!');
    }

    public function destroy(Contactpersoon $contactpersoon)
    {
        $contactpersoon->update(['is_actief' => false]);
        return redirect()->route('contactpersonen.index')->with('success', 'Contactpersoon succesvol gedeactiveerd!');
    }
}

