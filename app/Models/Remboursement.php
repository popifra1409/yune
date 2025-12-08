<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Remboursement extends Model
{
    use HasFactory;

    protected $fillable = [
        'pret_id',
        'montant',
        'date_remboursement',
        'date_echeance_prevue',
        'mode_paiement',
        'reference_paiement',
        'statut',
        'enregistre_par_id',
        'commentaire',
    ];

    protected $casts = [
        'montant' => 'decimal:2',
        'date_remboursement' => 'date',
        'date_echeance_prevue' => 'date',
    ];

    public function pret(): BelongsTo
    {
        return $this->belongsTo(Pret::class);
    }

    public function enregistrePar(): BelongsTo
    {
        return $this->belongsTo(User::class, 'enregistre_par_id');
    }

    // Mettre à jour automatiquement le prêt après validation
    protected static function booted(): void
    {
        static::saved(function (Remboursement $remboursement) {
            if ($remboursement->statut === 'valide') {
                $remboursement->pret->mettreAJourSolde();
            }
        });

        static::deleted(function (Remboursement $remboursement) {
            if ($remboursement->statut === 'valide') {
                $remboursement->pret->mettreAJourSolde();
            }
        });
    }
}
