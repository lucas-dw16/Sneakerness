<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;
use App\Models\Bezoeker;

class ProfileController extends Controller
{
    /**
     * Toon profiel edit pagina
     */
    public function edit()
    {
        $user = Auth::user();
        // Link via email instead of user_id
        $bezoeker = Bezoeker::where('email', $user->email)->first();
        
        // Maak bezoeker aan als deze nog niet bestaat
        if (!$bezoeker) {
            $bezoeker = Bezoeker::create([
                'naam' => $user->name,
                'email' => $user->email,
                'is_actief' => true,
            ]);
        }
        
        return view('profile.edit', compact('user', 'bezoeker'));
    }
    
    /**
     * Update profiel gegevens
     */
    public function update(Request $request)
    {
        $user = Auth::user();
        
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email,' . $user->id,
        ]);
        
        $user->update([
            'name' => $validated['name'],
            'email' => $validated['email'],
        ]);
        
        // Update bezoeker als deze bestaat (link via email)
        $bezoeker = Bezoeker::where('email', $user->getOriginal('email'))->first();
        if ($bezoeker) {
            $bezoeker->update([
                'naam' => $validated['name'],
                'email' => $validated['email'],
            ]);
        }
        
        return redirect()->route('profile.edit')
            ->with('success', 'Profiel succesvol bijgewerkt!');
    }
    
    /**
     * Update wachtwoord
     */
    public function updatePassword(Request $request)
    {
        $validated = $request->validate([
            'current_password' => 'required',
            'password' => ['required', 'confirmed', Password::min(8)],
        ]);
        
        $user = Auth::user();
        
        // Check huidig wachtwoord
        if (!Hash::check($validated['current_password'], $user->password)) {
            return redirect()->back()
                ->withErrors(['current_password' => 'Het huidige wachtwoord is onjuist.']);
        }
        
        $user->update([
            'password' => Hash::make($validated['password']),
        ]);
        
        return redirect()->route('profile.edit')
            ->with('success', 'Wachtwoord succesvol gewijzigd!');
    }
}
