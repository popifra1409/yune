<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Membre extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'numero_membre',
        'date_adhesion',
        'statut_membre',
        'pere_id',
        'mere_id',
        'conjoint_id',
        'frais_inscription',
        'frais_inscription_paye',
        'date_paiement_inscription',
        'solde_fonds_secours',
        'solde_fonds_roulement',
        'participe_prets',
        'epargne_simple',
        'epargne_scolaire',
    ];

    protected $casts = [
        'date_adhesion' => 'date',
        'date_paiement_inscription' => 'date',
        'frais_inscription' => 'decimal:2',
        'solde_fonds_secours' => 'decimal:2',
        'solde_fonds_roulement' => 'decimal:2',
        'frais_inscription_paye' => 'boolean',
        'participe_prets' => 'boolean',
        'epargne_simple' => 'decimal:2',
        'epargne_scolaire' => 'decimal:2',
    ];

    // Relations
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function pere(): BelongsTo
    {
        return $this->belongsTo(Membre::class, 'pere_id');
    }

    public function mere(): BelongsTo
    {
        return $this->belongsTo(Membre::class, 'mere_id');
    }

    public function conjoint(): BelongsTo
    {
        return $this->belongsTo(Membre::class, 'conjoint_id');
    }

    public function contributions()
    {
        return $this->hasMany(Contribution::class);
    }

    public function participationsTontine()
    {
        return $this->hasMany(ParticipationTontine::class);
    }

    public function contributionsProjets()
    {
        return $this->hasMany(ContributionProjet::class);
    }

    public function getNomCompletAttribute(): string
    {
        return $this->numero_membre . ' - ' . $this->user->name . ' ' . $this->user->prenom;
    }

    public function prets()
    {
        return $this->hasMany(Pret::class);
    }

    public function sanctions()
    {
        return $this->hasMany(Sanction::class, 'membre_id');
    }

    public function getTotalActifsAttribute(): float
    {
        return $this->solde_fonds_secours +
            $this->solde_fonds_roulement +
            $this->epargne_simple +
            $this->epargne_scolaire;
    }
}
