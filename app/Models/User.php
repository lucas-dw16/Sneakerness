<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

/**
 * User Model
 * 
 * Representeert een gebruiker in het Sneakerness systeem.
 * Ondersteunt 3 rollen met verschillende toegangsrechten:
 * - organisator: Volledige admin toegang tot alle functionaliteit
 * - verkoper: Kan alleen eigen stands en contactpersonen beheren
 * - bezoeker: Kan tickets kopen en evenementen bekijken (standaard rol)
 */
class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'is_actief',
        'opmerking',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'is_actief' => 'boolean',
        ];
    }

    /**
     * Check if user is an Organisator (Admin)
     * 
     * Organisators hebben volledige toegang tot alle functionaliteit:
     * - Beheren evenementen, verkopers, stands, prijzen
     * - Bekijken en beheren alle bezoekers en tickets
     * - Toegang tot alle admin functionaliteit
     * 
     * @return bool True als de gebruiker een organisator is
     */
    public function isOrganisator(): bool
    {
        return $this->role === 'organisator';
    }

    /**
     * Check if user is a Verkoper
     * 
     * Verkopers hebben beperkte toegang:
     * - Beheren alleen eigen stands
     * - Beheren eigen contactpersonen
     * - Bekijken eigen profiel
     * - Geen toegang tot andere verkopers of admin functionaliteit
     * 
     * @return bool True als de gebruiker een verkoper is
     */
    public function isVerkoper(): bool
    {
        return $this->role === 'verkoper';
    }

    /**
     * Check if user is a Bezoeker
     * 
     * Bezoekers hebben minimale toegang:
     * - Kunnen tickets kopen
     * - Kunnen evenementen bekijken
     * - Kunnen eigen profiel beheren
     * - Geen toegang tot admin of verkoper functionaliteit
     * 
     * @return bool True als de gebruiker een bezoeker is
     */
    public function isBezoeker(): bool
    {
        return $this->role === 'bezoeker';
    }

    /**
     * Get the bezoeker profile associated with this user
     * 
     * @return HasOne
     */
    public function bezoeker(): HasOne
    {
        return $this->hasOne(Bezoeker::class);
    }

    /**
     * Get the verkoper profile associated with this user
     * 
     * @return HasOne
     */
    public function verkoper(): HasOne
    {
        return $this->hasOne(Verkoper::class);
    }
}
