<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Pret extends Model
{
    use HasFactory;

    protected $fillable = [
        'membre_id',
        'montant_principal',
        'taux_interet',
        'duree_mois',
        'montant_total',
        'montant_mensuel',
        'montant_rembourse',
        'montant_restant',
        'date_octroi',
        'date_echeance',
        'statut',
        'objet',
        'approuve_par_id',
        'taux_automatique',
    ];

    protected $casts = [
        'montant_principal' => 'decimal:2',
        'taux_interet' => 'decimal:2',
        'montant_total' => 'decimal:2',
        'montant_mensuel' => 'decimal:2',
        'montant_rembourse' => 'decimal:2',
        'montant_restant' => 'decimal:2',
        'date_octroi' => 'date',
        'date_echeance' => 'date',
        'taux_automatique' => 'boolean',
    ];

    public function membre(): BelongsTo
    {
        return $this->belongsTo(Membre::class);
    }

    public function approuvePar(): BelongsTo
    {
        return $this->belongsTo(User::class, 'approuve_par_id');
    }

    public function remboursements(): HasMany
    {
        return $this->hasMany(Remboursement::class);
    }

    // Calculer les intérêts et montants
    public function calculerMontants(): void
    {
        // Nouvelle règle : 20% pour 5 mois max, 40%/mois après le 5ème mois
        if ($this->duree_mois <= 5) {
            // Taux fixe de 20% pour 5 mois max
            $interets = ($this->montant_principal * 0.20);
        } else {
            // 20% pour les 5 premiers mois + 40% par mois supplémentaire
            $interets = ($this->montant_principal * 0.20);
            $moisSupplementaires = $this->duree_mois - 5;
            $interets += ($this->montant_principal * 0.40 * $moisSupplementaires);
        }

        $this->montant_total = $this->montant_principal + $interets;
        $this->montant_mensuel = $this->montant_total / $this->duree_mois;
        $this->montant_restant = $this->montant_total;
    }

    // Mettre à jour après remboursement
    public function mettreAJourSolde(): void
    {
        $this->montant_rembourse = $this->remboursements()->where('statut', 'valide')->sum('montant');
        $this->montant_restant = $this->montant_total - $this->montant_rembourse;

        if ($this->montant_restant <= 0) {
            $this->statut = 'rembourse';
        } elseif ($this->date_echeance < now() && $this->montant_restant > 0) {
            $this->statut = 'en_retard';
        }

        $this->save();
    }
}
