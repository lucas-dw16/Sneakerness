<?php

namespace App\Actions\Fortify;

use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Laravel\Fortify\Contracts\CreatesNewUsers;

class CreateNewUser implements CreatesNewUsers
{
    use PasswordValidationRules;

    /**
     * Validate and create a newly registered user.
     * 
     * Nieuwe gebruikers krijgen automatisch de rol 'bezoeker'.
     * Alleen een organisator (admin) kan via het admin panel
     * de rol van een gebruiker wijzigen naar 'verkoper' of 'organisator'.
     * 
     * Happy scenario: Gebruiker registreert met valide gegevens
     * Unhappy scenario: Validatie errors bij ongeldige input
     *
     * @param  array<string, string>  $input Formulier input data
     * @return User Nieuw aangemaakte gebruiker
     * @throws \Illuminate\Validation\ValidationException Bij validatie fouten
     */
    public function create(array $input): User
    {
        // Valideer input volgens PSR-12 conventies
        Validator::make($input, [
            'name' => ['required', 'string', 'max:255'],
            'email' => [
                'required',
                'string',
                'email',
                'max:255',
                Rule::unique(User::class),
            ],
            'password' => $this->passwordRules(),
        ])->validate();

        // Creëer nieuwe gebruiker met standaard rol 'bezoeker'
        // De admin kan later de rol wijzigen via het admin panel
        return User::create([
            'name' => $input['name'],
            'email' => $input['email'],
            'role' => 'bezoeker', // Standaard rol voor nieuwe registraties
            'password' => Hash::make($input['password']),
            'is_actief' => true, // Nieuwe accounts zijn standaard actief
        ]);
    }
}
