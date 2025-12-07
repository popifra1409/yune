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
    ];

    protected $casts = [
        'date_adhesion' => 'date',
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
}
