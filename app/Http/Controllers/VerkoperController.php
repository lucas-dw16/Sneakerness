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
            $query = Verkoper::query();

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
            return view('verkopers.create');
        } catch (Exception $e) {
            Log::error('Error bij openen verkoper create form', ['error' => $e->getMessage()]);
            return back()->with('error', 'Formulier kon niet worden geladen.');
        }
    }

    public function store(Request $request)
    {
        try {
            $validated = $request->validate([
                'naam' => 'required|string|max:255',
                'speciale_status' => 'boolean',
                'verkoopt_soort' => 'required|string|max:255',
                'stand_type' => 'required|in:A,AA,AA+',
                'dagen' => 'required|in:Een,Twee',
                'logo' => 'nullable|string|max:500',
                'opmerking' => 'nullable|string|max:1000',
            ]);

            $validated['is_actief'] = true;
            $verkoper = Verkoper::create($validated);

            Log::info('Verkoper aangemaakt', ['verkoper_id' => $verkoper->id, 'created_by' => Auth::id()]);

            return redirect()->route('verkopers.index')->with('success', "Verkoper '{$verkoper->naam}' succesvol aangemaakt!");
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
                'speciale_status' => 'boolean',
                'verkoopt_soort' => 'required|string|max:255',
                'stand_type' => 'required|in:A,AA,AA+',
                'dagen' => 'required|in:Een,Twee',
                'logo' => 'nullable|string|max:500',
                'is_actief' => 'boolean',
                'opmerking' => 'nullable|string|max:1000',
            ]);

            $verkoper->update($validated);

            Log::info('Verkoper bijgewerkt', ['verkoper_id' => $verkoper->id, 'updated_by' => Auth::id()]);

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
            $verkoper->update(['is_actief' => false]);

            Log::info('Verkoper gedeactiveerd', ['verkoper_id' => $verkoper->id, 'deactivated_by' => Auth::id()]);

            return redirect()->route('verkopers.index')->with('success', "Verkoper '{$verkoper->naam}' succesvol gedeactiveerd!");
        } catch (Exception $e) {
            Log::error('Error bij deactiveren verkoper', ['error' => $e->getMessage()]);
            return back()->with('error', 'Er ging iets mis bij het deactiveren.');
        }
    }
}

