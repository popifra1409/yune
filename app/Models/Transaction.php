<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Transaction extends Model
{
    use HasFactory;

    protected $fillable = [
        'compte_bancaire_id',
        'type',
        'montant',
        'libelle',
        'description',
        'date_transaction',
        'reference',
        'categorie',
        'effectuee_par_id',
        'contribution_id',
        'pret_id',
        'membre_id',
    ];

    protected $casts = [
        'montant' => 'decimal:2',
        'date_transaction' => 'date',
    ];

    public function compteBancaire(): BelongsTo
    {
        return $this->belongsTo(CompteBancaire::class);
    }

    public function effectueePar(): BelongsTo
    {
        return $this->belongsTo(User::class, 'effectuee_par_id');
    }

    public function contribution(): BelongsTo
    {
        return $this->belongsTo(Contribution::class);
    }

    public function pret(): BelongsTo
    {
        return $this->belongsTo(Pret::class);
    }

    public function membre(): BelongsTo
    {
        return $this->belongsTo(Membre::class);
    }

    // Mettre à jour automatiquement le solde du compte
    protected static function booted(): void
    {
        static::created(function (Transaction $transaction) {
            $transaction->compteBancaire->calculerSolde();
        });

        static::updated(function (Transaction $transaction) {
            $transaction->compteBancaire->calculerSolde();
        });

        static::deleted(function (Transaction $transaction) {
            $transaction->compteBancaire->calculerSolde();
        });
    }
}
