<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ContributionProjet extends Model
{
    use HasFactory;

    protected $fillable = [
        'projet_id',
        'membre_id',
        'montant',
        'date_contribution',
        'mode_paiement',
        'reference_paiement',
    ];

    protected $casts = [
        'date_contribution' => 'date',
        'montant' => 'decimal:2',
    ];

    public function projet(): BelongsTo
    {
        return $this->belongsTo(ProjetInvestissement::class, 'projet_id');
    }

    public function membre(): BelongsTo
    {
        return $this->belongsTo(Membre::class);
    }

    // Mettre à jour automatiquement le montant collecté du projet
    protected static function booted(): void
    {
        static::saved(function (ContributionProjet $contribution) {
            $contribution->projet->update([
                'montant_collecte' => $contribution->projet->contributions()->sum('montant')
            ]);
        });

        static::deleted(function (ContributionProjet $contribution) {
            $contribution->projet->update([
                'montant_collecte' => $contribution->projet->contributions()->sum('montant')
            ]);
        });
    }
}
