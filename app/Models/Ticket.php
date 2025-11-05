<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Ticket extends Model
{
    use HasFactory;

    protected $table = 'tickets';

    const CREATED_AT = 'datum_aangemaakt';
    const UPDATED_AT = 'datum_gewijzigd';

    protected $fillable = [
        'bezoeker_id',
        'evenement_id',
        'prijs',
        'aantal',
        'totaal_prijs',
        'status',
        'tijdslot',
        'betaling_methode',
        'transactie_id',
        'betaald_op',
        'geannuleerd_op',
        'annulering_reden',
        'datum_aangemaakt',
        'is_actief',
        'opmerking',
        'interne_notitie',
        'bevestigingsmail_verstuurd',
    ];

    protected $casts = [
        'prijs' => 'decimal:2',
        'totaal_prijs' => 'decimal:2',
        'aantal' => 'integer',
        'betaald_op' => 'datetime',
        'geannuleerd_op' => 'datetime',
        'is_actief' => 'boolean',
        'bevestigingsmail_verstuurd' => 'boolean',
        'datum_aangemaakt' => 'datetime',
        'datum_gewijzigd' => 'datetime',
    ];

    // Status constants
    const STATUS_WACHT_OP_BETALING = 'wacht_op_betaling';
    const STATUS_BETAALD = 'betaald';
    const STATUS_ACTIEF = 'actief';
    const STATUS_GEANNULEERD = 'geannuleerd';

    public static function getStatuses(): array
    {
        return [
            self::STATUS_WACHT_OP_BETALING => 'Wacht op betaling',
            self::STATUS_BETAALD => 'Betaald',
            self::STATUS_ACTIEF => 'Actief',
            self::STATUS_GEANNULEERD => 'Geannuleerd',
        ];
    }

    public function getStatusLabelAttribute(): string
    {
        return self::getStatuses()[$this->status] ?? 'Onbekend';
    }

    public function getStatusBadgeColorAttribute(): string
    {
        return match($this->status) {
            self::STATUS_WACHT_OP_BETALING => 'yellow',
            self::STATUS_BETAALD => 'green',
            self::STATUS_ACTIEF => 'blue',
            self::STATUS_GEANNULEERD => 'red',
            default => 'gray',
        };
    }

    public function getTotaalPrijsAttribute(): float
    {
        return ($this->prijs ?? 0) * ($this->aantal ?? 1);
    }

    public function bezoeker(): BelongsTo
    {
        return $this->belongsTo(Bezoeker::class);
    }

    public function evenement(): BelongsTo
    {
        return $this->belongsTo(Evenement::class);
    }
}
