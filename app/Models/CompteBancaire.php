<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class CompteBancaire extends Model
{
    use HasFactory;

    protected $fillable = [
        'nom_compte',
        'nom_banque',
        'numero_compte',
        'type_compte',
        'solde_initial',
        'solde_actuel',
        'actif',
        'description',
    ];

    protected $casts = [
        'solde_initial' => 'decimal:2',
        'solde_actuel' => 'decimal:2',
        'actif' => 'boolean',
    ];

    public function transactions(): HasMany
    {
        return $this->hasMany(Transaction::class);
    }

    // Calculer le solde actuel basé sur les transactions
    public function calculerSolde(): void
    {
        $entrees = $this->transactions()->where('type', 'entree')->sum('montant');
        $sorties = $this->transactions()->where('type', 'sortie')->sum('montant');

        $this->solde_actuel = $this->solde_initial + $entrees - $sorties;
        $this->save();
    }

    // Vérifier si le solde est suffisant pour une sortie
    public function soldeInsuffisant(float $montant): bool
    {
        return $this->solde_actuel < $montant;
    }
}
