<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Contactpersoon extends Model
{
    use HasFactory;

    protected $table = 'contactpersoons';

    const CREATED_AT = 'datum_aangemaakt';
    const UPDATED_AT = 'datum_gewijzigd';

    protected $fillable = [
        'naam',
        'telefoonnummer',
        'email',
        'is_actief',
        'opmerking',
    ];

    protected $casts = [
        'is_actief' => 'boolean',
        'datum_aangemaakt' => 'datetime',
        'datum_gewijzigd' => 'datetime',
    ];

    public function verkopers(): BelongsToMany
    {
        return $this->belongsToMany(Verkoper::class, 'contact_per_verkopers')
            ->withPivot(['is_actief', 'opmerking', 'datum_aangemaakt', 'datum_gewijzigd'])
            ->withTimestamps();
    }
}
