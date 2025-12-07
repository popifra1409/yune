<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class RapportReunion extends Model
{
    use HasFactory;

    protected $fillable = [
        'reunion_id',
        'compte_rendu',
        'decisions',
        'actions_a_mener',
        'participants_presents',
        'participants_absents',
        'document_pdf',
        'redige_par_id',
    ];

    protected $casts = [
        'participants_presents' => 'array',
        'participants_absents' => 'array',
    ];

    public function reunion(): BelongsTo
    {
        return $this->belongsTo(Reunion::class);
    }

    public function redigePar(): BelongsTo
    {
        return $this->belongsTo(User::class, 'redige_par_id');
    }
}
