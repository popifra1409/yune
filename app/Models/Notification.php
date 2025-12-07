<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Notification extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'type',
        'message',
        'data',
        'lu',
        'lu_at',
        'canal',
        'envoye',
        'envoye_at',
    ];

    protected $casts = [
        'data' => 'array',
        'lu' => 'boolean',
        'lu_at' => 'datetime',
        'envoye' => 'boolean',
        'envoye_at' => 'datetime',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    // Marquer comme lu
    public function marquerCommeLu(): void
    {
        $this->update([
            'lu' => true,
            'lu_at' => now(),
        ]);
    }   
}
