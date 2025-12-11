<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class VersementTontine extends Model
{
    use HasFactory;

    protected $fillable = [
        'participation_tontine_id',
        'periode_numero',
        'montant',
        'date_versement_prevue',
        'date_versement_reelle',
        'statut',
        'montant_supplementaire',
        'montant_total_verse',
    ];

    protected $casts = [
        'date_versement_prevue' => 'date',
        'date_versement_reelle' => 'date',
        'montant' => 'decimal:2',
        'montant_supplementaire' => 'decimal:2',
        'montant_total_verse' => 'decimal:2',
    ];

    public function participationTontine(): BelongsTo
    {
        return $this->belongsTo(ParticipationTontine::class);
    }

    protected static function booted(): void
    {
        static::saving(function (VersementTontine $versement) {
            $versement->montant_total_verse = $versement->montant + $versement->montant_supplementaire;
        });
    }
}
