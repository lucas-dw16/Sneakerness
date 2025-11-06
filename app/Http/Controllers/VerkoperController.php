<?php

namespace App\Http\Controllers;

use App\Models\Verkoper;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;
use Exception;

class VerkoperController extends Controller
{
    public function index(Request $request)
    {
        try {
            $query = Verkoper::with('user');

            if ($search = $request->input('search')) {
                $query->where('naam', 'like', "%{$search}%");
            }

            if ($request->filled('status')) {
                $query->where('is_actief', $request->input('status') === 'actief');
            }

            $verkopers = $query->latest('datum_gewijzigd')->paginate(15)->withQueryString();

            $stats = [
                'total' => Verkoper::count(),
                'actief' => Verkoper::where('is_actief', true)->count(),
                'speciale_status' => Verkoper::where('speciale_status', true)->count(),
            ];

            Log::info('Verkopers index geladen', ['user_id' => Auth::id()]);

            return view('verkopers.index', compact('verkopers', 'stats'));
        } catch (Exception $e) {
            Log::error('Error bij laden verkopers', ['error' => $e->getMessage()]);
            return back()->with('error', 'Er ging iets mis bij het laden van verkopers.');
        }
    }

    public function create()
    {
        try {
            // Haal users op met verkoper rol die nog geen verkoper profiel hebben
            $availableUsers = \App\Models\User::where('role', 'verkoper')
                ->whereDoesntHave('verkoper')
                ->orderBy('name')
                ->get();
            
            return view('verkopers.create', compact('availableUsers'));
        } catch (Exception $e) {
            Log::error('Error bij openen verkoper create form', ['error' => $e->getMessage()]);
            return back()->with('error', 'Formulier kon niet worden geladen.');
        }
    }

    public function store(Request $request)
    {
        try {
            $validated = $request->validate([
                'user_id' => 'required|exists:users,id|unique:verkopers,user_id',
                'naam' => 'required|string|max:255',
                'speciale_status' => 'boolean',
                'verkoopt_soort' => 'required|string|max:255',
                'stand_type' => 'required|in:A,AA,AA+',
                'dagen' => 'required|in:Een,Twee',
                'logo' => 'nullable|string|max:500',
                'opmerking' => 'nullable|string|max:1000',
            ], [
                'user_id.required' => 'Selecteer een gebruiker om aan te koppelen.',
                'user_id.exists' => 'Geselecteerde gebruiker bestaat niet.',
                'user_id.unique' => 'Deze gebruiker heeft al een verkoper profiel.',
            ]);

            $validated['is_actief'] = true;
            $verkoper = Verkoper::create($validated);

            Log::info('Verkoper aangemaakt', ['verkoper_id' => $verkoper->id, 'user_id' => $validated['user_id'], 'created_by' => Auth::id()]);

            return redirect()->route('verkopers.index')->with('success', "Verkoper '{$verkoper->naam}' succesvol gekoppeld aan gebruiker!");
        } catch (\Illuminate\Validation\ValidationException $e) {
            throw $e;
        } catch (Exception $e) {
            Log::error('Error bij aanmaken verkoper', ['error' => $e->getMessage()]);
            return back()->withInput()->with('error', 'Er ging iets mis bij het aanmaken van de verkoper.');
        }
    }

    public function show(Verkoper $verkoper)
    {
        try {
            return view('verkopers.show', compact('verkoper'));
        } catch (Exception $e) {
            Log::error('Error bij tonen verkoper', ['verkoper_id' => $verkoper->id, 'error' => $e->getMessage()]);
            return back()->with('error', 'Verkoper kon niet worden geladen.');
        }
    }

    public function edit(Verkoper $verkoper)
    {
        try {
            // Load user relationship voor email
            $verkoper->load('user');
            
            Log::info('Verkoper edit form geopend', ['verkoper_id' => $verkoper->id, 'user_id' => Auth::id()]);
            return view('verkopers.edit', compact('verkoper'));
        } catch (Exception $e) {
            Log::error('Error bij openen verkoper edit form', ['error' => $e->getMessage()]);
            return back()->with('error', 'Formulier kon niet worden geladen.');
        }
    }

    public function update(Request $request, Verkoper $verkoper)
    {
        try {
            $validated = $request->validate([
                'naam' => 'required|string|max:255',
                'email' => [
                    'required',
                    'email',
                    'max:255',
                    'unique:users,email,' . $verkoper->user_id
                ],
                'verkoopt_soort' => 'required|string|max:255',
                'stand_type' => 'required|in:A,AA,AA+',
                'is_actief' => 'boolean',
                'opmerking' => 'nullable|string|max:1000',
            ], [
                'email.unique' => 'Het e-mailadres is al in gebruik.',
                'email.required' => 'E-mailadres is verplicht.',
                'email.email' => 'Voer een geldig e-mailadres in.',
            ]);

            // Update verkoper gegevens
            $verkoper->update([
                'naam' => $validated['naam'],
                'verkoopt_soort' => $validated['verkoopt_soort'],
                'stand_type' => $validated['stand_type'],
                'is_actief' => $validated['is_actief'] ?? true,
                'opmerking' => $validated['opmerking'],
            ]);

            // Update gekoppelde user email
            if ($verkoper->user) {
                $verkoper->user->update([
                    'email' => $validated['email']
                ]);
            }

            Log::info('Verkoper bijgewerkt', [
                'verkoper_id' => $verkoper->id, 
                'user_id' => $verkoper->user_id,
                'updated_by' => Auth::id()
            ]);

            return redirect()->route('verkopers.index')->with('success', "Verkoper '{$verkoper->naam}' succesvol bijgewerkt!");
        } catch (\Illuminate\Validation\ValidationException $e) {
            throw $e;
        } catch (Exception $e) {
            Log::error('Error bij bijwerken verkoper', ['error' => $e->getMessage()]);
            return back()->withInput()->with('error', 'Er ging iets mis bij het bijwerken.');
        }
    }

    public function destroy(Verkoper $verkoper)
    {
        try {
            // Check of verkoper actieve stand reserveringen heeft
            $actieveReserveringen = $verkoper->stands()
                ->where('verhuurd_status', true)
                ->count();

            if ($actieveReserveringen > 0) {
                return redirect()->route('verkopers.index')
                    ->with('error', "De verkoper kan niet worden verwijderd omdat er nog {$actieveReserveringen} actieve reservering(en) zijn.");
            }

            // Verwijder de verkoper permanent
            $verkoperNaam = $verkoper->naam;
            $verkoper->delete();

            Log::info('Verkoper verwijderd', [
                'verkoper_id' => $verkoper->id,
                'verkoper_naam' => $verkoperNaam,
                'deleted_by' => Auth::id()
            ]);

            return redirect()->route('verkopers.index')
                ->with('success', "Verkoper '{$verkoperNaam}' succesvol verwijderd!");
        } catch (Exception $e) {
            Log::error('Error bij verwijderen verkoper', [
                'verkoper_id' => $verkoper->id ?? null,
                'error' => $e->getMessage()
            ]);
            return back()->with('error', 'Er ging iets mis bij het verwijderen.');
        }
    }
}

