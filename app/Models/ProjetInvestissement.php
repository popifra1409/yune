<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ProjetInvestissement extends Model
{
    use HasFactory;

    protected $fillable = [
        'titre',
        'description',
        'budget_total',
        'montant_collecte',
        'date_debut',
        'date_fin_prevue',
        'statut',
        'responsable_id',
    ];

    protected $casts = [
        'date_debut' => 'date',
        'date_fin_prevue' => 'date',
        'budget_total' => 'decimal:2',
        'montant_collecte' => 'decimal:2',
    ];

    public function responsable(): BelongsTo
    {
        return $this->belongsTo(Membre::class, 'responsable_id');
    }

    public function contributions(): HasMany
    {
        return $this->hasMany(ContributionProjet::class, 'projet_id');
    }

    public function calculerProgression(): float
    {
        if ($this->budget_total == 0) {
            return 0;
        }
        return ($this->montant_collecte / $this->budget_total) * 100;
    }
}
