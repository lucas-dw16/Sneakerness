<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Stand extends Model
{
    use HasFactory;

    protected $table = 'stands';

    const CREATED_AT = 'datum_aangemaakt';
    const UPDATED_AT = 'datum_gewijzigd';

    protected $fillable = [
        'evenement_id',
        'verkoper_id',
        'stand_type',
        'prijs',
        'verhuurd_status',
        'is_actief',
        'opmerking',
    ];

    protected $casts = [
        'prijs' => 'decimal:2',
        'verhuurd_status' => 'boolean',
        'is_actief' => 'boolean',
        'datum_aangemaakt' => 'datetime',
        'datum_gewijzigd' => 'datetime',
    ];

    public function verkoper(): BelongsTo
    {
        return $this->belongsTo(Verkoper::class);
    }

    public function evenement(): BelongsTo
    {
        return $this->belongsTo(Evenement::class);
    }
}
