<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ContactPerVerkoper extends Model
{
    use HasFactory;

    protected $table = 'contact_per_verkopers';

    const CREATED_AT = 'datum_aangemaakt';
    const UPDATED_AT = 'datum_gewijzigd';

    protected $fillable = [
        'verkoper_id',
        'contactpersoon_id',
        'is_actief',
        'opmerking',
    ];

    protected $casts = [
        'is_actief' => 'boolean',
        'datum_aangemaakt' => 'datetime',
        'datum_gewijzigd' => 'datetime',
    ];

    public function verkoper(): BelongsTo
    {
        return $this->belongsTo(Verkoper::class);
    }

    public function contactpersoon(): BelongsTo
    {
        return $this->belongsTo(Contactpersoon::class);
    }
}
