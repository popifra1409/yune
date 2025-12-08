<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Contribution extends Model
{
    use HasFactory;

    protected $fillable = [
        'evenement_id',
        'membre_id',
        'montant',
        'date_contribution',
        'mode_paiement',
        'reference_paiement',
        'statut',
        'validee_par_id',
        'commentaire',
        'prelevee_fonds_secours',
    ];

    protected $casts = [
        'date_contribution' => 'date',
        'montant' => 'decimal:2',
        'prelevee_fonds_secours' => 'boolean',
    ];

    // Relations
    public function evenement(): BelongsTo
    {
        return $this->belongsTo(Evenement::class);
    }

    public function membre(): BelongsTo
    {
        return $this->belongsTo(Membre::class);
    }

    public function valideePar(): BelongsTo
    {
        return $this->belongsTo(User::class, 'validee_par_id');
    }

    //mettre à jour automatiquement le montant collecté d'un événement quand une contribution est validée.
    protected static function booted(): void
    {
        // Quand une contribution est créée ou mise à jour
        static::saved(function (Contribution $contribution) {
            if ($contribution->statut === 'validee') {
                // Mettre à jour le montant collecté de l'événement
                $contribution->evenement->update([
                    'montant_collecte_actuel' => $contribution->evenement->contributions()
                        ->where('statut', 'validee')
                        ->sum('montant')
                ]);

                // Si prélevée du fonds de secours, déduire du solde du membre
                if ($contribution->prelevee_fonds_secours && $contribution->isDirty('statut')) {
                    $membre = $contribution->membre;
                    if ($membre->solde_fonds_secours >= $contribution->montant) {
                        $membre->decrement('solde_fonds_secours', $contribution->montant);
                    }
                }
            }
        });

        // Quand une contribution est supprimée
        static::deleted(function (Contribution $contribution) {
            if ($contribution->statut === 'validee') {
                // Mettre à jour le montant collecté
                $contribution->evenement->update([
                    'montant_collecte_actuel' => $contribution->evenement->contributions()
                        ->where('statut', 'validee')
                        ->sum('montant')
                ]);

                // Rembourser le fonds de secours si c'était prélevé
                if ($contribution->prelevee_fonds_secours) {
                    $contribution->membre->increment('solde_fonds_secours', $contribution->montant);
                }
            }
        });
    }
}
