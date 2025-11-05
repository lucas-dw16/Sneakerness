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
            $query = Stand::with('verkoper', 'evenement');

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

            $stats = [
                'total' => Stand::count(),
                'verhuurd' => Stand::where('verhuurd_status', true)->count(),
                'beschikbaar' => Stand::where('verhuurd_status', false)->where('is_actief', true)->count(),
                'type_a' => Stand::where('stand_type', 'A')->count(),
                'type_aa' => Stand::where('stand_type', 'AA')->count(),
                'type_aa_plus' => Stand::where('stand_type', 'AA+')->count(),
            ];

            Log::info('Stands index geladen', ['user_id' => Auth::id()]);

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
                'evenement_id' => 'required|exists:evenementen,id',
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
            $validated = $request->validate([
                'evenement_id' => 'required|exists:evenementen,id',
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
            $stand->update(['is_actief' => false]);

            Log::info('Stand gedeactiveerd', ['stand_id' => $stand->id, 'deactivated_by' => Auth::id()]);

            return redirect()->route('stands.index')->with('success', 'Stand succesvol gedeactiveerd!');
        } catch (Exception $e) {
            Log::error('Error bij deactiveren stand', ['error' => $e->getMessage()]);
            return back()->with('error', 'Er ging iets mis bij het deactiveren.');
        }
    }
}

