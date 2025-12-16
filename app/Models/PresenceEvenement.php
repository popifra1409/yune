<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PresenceEvenement extends Model
{
    use HasFactory;

    protected $fillable = [
        'evenement_id',
        'membre_id',
        'present',
        'heure_arrivee',
        'commentaire',
        'enregistree_par_id',
    ];

    protected $casts = [
        'present' => 'boolean',
        'heure_arrivee' => 'datetime:H:i',
    ];

    public function evenement(): BelongsTo
    {
        return $this->belongsTo(Evenement::class);
    }

    public function membre(): BelongsTo
    {
        return $this->belongsTo(Membre::class);
    }

    public function enregistreePar(): BelongsTo
    {
        return $this->belongsTo(User::class, 'enregistree_par_id');
    }
}
