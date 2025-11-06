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
        'starttijd',
        'eindtijd',
        'einddatum',
        'ticket_prijs',
        'locatie',
        'aantal_tickets_per_tijdslot',
        'beschikbare_stands',
        'is_actief',
        'opmerking',
    ];

    protected $casts = [
        'datum' => 'date',
        'einddatum' => 'date',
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

    /**
     * Check of evenement is afgelopen (einddatum + eindtijd is verstreken)
     */
    public function isAfgelopen(): bool
    {
        $einddatum = $this->einddatum ?? $this->datum;
        $eindtijd = $this->eindtijd ?? '23:59:59';
        
        // Parse einddatum als Carbon date en combineer met eindtijd
        $eindDateTime = \Carbon\Carbon::parse($einddatum)->setTimeFromTimeString($eindtijd);
        
        return now()->greaterThan($eindDateTime);
    }

    /**
     * Check of evenement binnen 24 uur begint
     */
    public function isBinnen24Uur(): bool
    {
        $starttijd = $this->starttijd ?? '00:00:00';
        
        // Parse datum als Carbon date en combineer met starttijd
        $startDateTime = \Carbon\Carbon::parse($this->datum)->setTimeFromTimeString($starttijd);
        
        return $startDateTime->isFuture() && now()->diffInHours($startDateTime, false) < 24;
    }
}
