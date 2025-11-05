<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Evenement extends Model
{
    use HasFactory;

    protected $table = 'evenements';

    const CREATED_AT = 'datum_aangemaakt';
    const UPDATED_AT = 'datum_gewijzigd';

    protected $fillable = [
        'naam',
        'datum',
        'ticket_prijs',
        'locatie',
        'aantal_tickets_per_tijdslot',
        'beschikbare_stands',
        'is_actief',
        'opmerking',
    ];

    protected $casts = [
        'datum' => 'date',
        'ticket_prijs' => 'decimal:2',
        'is_actief' => 'boolean',
        'datum_aangemaakt' => 'datetime',
        'datum_gewijzigd' => 'datetime',
    ];

    public function tickets(): HasMany
    {
        return $this->hasMany(Ticket::class);
    }

    public function stands(): HasMany
    {
        return $this->hasMany(Stand::class);
    }
}
