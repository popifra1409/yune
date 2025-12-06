<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ParticipationTontine extends Model
{
    use HasFactory;

    protected $fillable = [
        'tontine_id',
        'membre_id',
        'ordre_tirage',
        'date_reception_prevue',
        'date_reception_reelle',
        'a_recu',
        'montant_recu',
    ];

    protected $casts = [
        'date_reception_prevue' => 'date',
        'date_reception_reelle' => 'date',
        'a_recu' => 'boolean',
        'montant_recu' => 'decimal:2',
    ];

    public function tontine(): BelongsTo
    {
        return $this->belongsTo(Tontine::class, 'tontine_id');
    }

    public function membre(): BelongsTo
    {
        return $this->belongsTo(Membre::class);
    }

    public function versements(): HasMany
    {
        return $this->hasMany(VersementTontine::class);
    }
}
