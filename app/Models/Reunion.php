<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Reunion extends Model
{
    use HasFactory;

    protected $fillable = [
        'titre',
        'ordre_du_jour',
        'date_heure',
        'lieu',
        'type',
        'statut',
    ];

    protected $casts = [
        'date_heure' => 'datetime',
    ];

    public function rapport(): HasOne
    {
        return $this->hasOne(RapportReunion::class);
    }
}
