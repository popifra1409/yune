<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TypeEvenement extends Model
{
    use HasFactory;

    protected $fillable = [
        'nom',
        'description',
        'categorie',
        'montant_standard',
        'actif',
    ];

    protected $casts = [
        'montant_standard' => 'decimal:2',
        'actif' => 'boolean',
    ];
}
