<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Sanction extends Model
{
    use HasFactory;

    protected $fillable = [
        'membre_id',
        'type_sanction',
        'motif',
        'montant_amende',
        'date_sanction',
        'statut_paiement',
        'date_paiement',
        'enregistree_par_id',
        'commentaire',
    ];

    protected $casts = [
        'montant_amende' => 'decimal:2',
        'date_sanction' => 'date',
        'date_paiement' => 'date',
    ];

    public function membre(): BelongsTo
    {
        return $this->belongsTo(Membre::class, 'membre_id');
    }

    public function enregistreePar(): BelongsTo
    {
        return $this->belongsTo(User::class, 'enregistree_par_id');
    }
}
