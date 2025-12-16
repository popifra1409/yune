<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Evenement extends Model
{
    use HasFactory;

    protected $fillable = [
        'type_evenement_id',
        'membre_concerne_id',
        'titre',
        'description',
        'date_evenement',
        'montant_collecte_vise',
        'montant_collecte_actuel',
        'statut',
    ];

    protected $casts = [
        'date_evenement' => 'date',
        'montant_collecte_vise' => 'decimal:2',
        'montant_collecte_actuel' => 'decimal:2',
    ];

    // Relations
    public function typeEvenement(): BelongsTo
    {
        return $this->belongsTo(TypeEvenement::class);
    }

    public function membreConcerne(): BelongsTo
    {
        return $this->belongsTo(Membre::class, 'membre_concerne_id');
    }

    // Méthode pour calculer la progression
    public function calculerProgression(): float
    {
        if ($this->montant_collecte_vise == 0) {
            return 0;
        }
        return ($this->montant_collecte_actuel / $this->montant_collecte_vise) * 100;
    }

    public function contributions()
    {
        return $this->hasMany(Contribution::class);
    }

    public function presences()
    {
        return $this->hasMany(PresenceEvenement::class);
    }
}
