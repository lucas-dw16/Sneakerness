<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Verkoper extends Model
{
    use HasFactory;

    protected $table = 'verkopers';

    const CREATED_AT = 'datum_aangemaakt';
    const UPDATED_AT = 'datum_gewijzigd';

    protected $fillable = [
        'user_id',
        'naam',
        'speciale_status',
        'verkoopt_soort',
        'stand_type',
        'dagen',
        'logo',
        'is_actief',
        'opmerking',
    ];

    protected $casts = [
        'speciale_status' => 'boolean',
        'is_actief' => 'boolean',
        'datum_aangemaakt' => 'datetime',
        'datum_gewijzigd' => 'datetime',
    ];

    public function stands(): HasMany
    {
        return $this->hasMany(Stand::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function contactpersonen(): BelongsToMany
    {
        return $this->belongsToMany(Contactpersoon::class, 'contact_per_verkopers')
            ->withPivot(['is_actief', 'opmerking', 'datum_aangemaakt', 'datum_gewijzigd'])
            ->withTimestamps();
    }

    // Alias for backwards compatibility
    public function contactpersoons(): BelongsToMany
    {
        return $this->contactpersonen();
    }
}
