<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Carbon\Carbon;

class Tontine extends Model
{
    use HasFactory;

    protected $fillable = [
        'nom',
        'description',
        'montant_periodique',
        'periodicite',
        'date_debut',
        'date_fin',
        'statut',
        'tour_actuel',
    ];

    protected $casts = [
        'date_debut' => 'date',
        'date_fin' => 'date',
        'montant_periodique' => 'decimal:2',
    ];

    public function participations(): HasMany
    {
        return $this->hasMany(ParticipationTontine::class, 'tontine_id');
    }

    // Algorithme de planification automatique
    public function planifierTours(): void
    {
        $participants = $this->participations()->orderBy('ordre_tirage')->get();
        $nombreParticipants = $participants->count();

        if ($nombreParticipants == 0) {
            return;
        }

        $dateActuelle = Carbon::parse($this->date_debut);

        foreach ($participants as $index => $participant) {
            // Calculer la date de réception prévue
            $participant->update([
                'date_reception_prevue' => $dateActuelle->copy(),
            ]);

            // Créer les versements pour ce participant
            $this->creerVersementsPourParticipant($participant, $nombreParticipants);

            // Avancer à la prochaine période
            $dateActuelle = $this->avancerPeriode($dateActuelle);
        }

        // Mettre à jour la date de fin de la tontine
        $this->update([
            'date_fin' => $dateActuelle,
        ]);
    }

    private function creerVersementsPourParticipant($participant, $nombreParticipants): void
    {
        $dateVersement = Carbon::parse($this->date_debut);

        for ($tour = 1; $tour <= $nombreParticipants; $tour++) {
            VersementTontine::create([
                'participation_tontine_id' => $participant->id,
                'periode_numero' => $tour,
                'montant' => $this->montant_periodique,
                'date_versement_prevue' => $dateVersement->copy(),
                'statut' => 'impaye',
            ]);

            $dateVersement = $this->avancerPeriode($dateVersement);
        }
    }

    private function avancerPeriode(Carbon $date): Carbon
    {
        return match ($this->periodicite) {
            'quotidien' => $date->addDay(),
            'hebdomadaire' => $date->addWeek(),
            'bi_hebdomadaire' => $date->addWeeks(2),
            'mensuelle' => $date->addMonth(),
            'bimensuelle' => $date->addMonths(2),
            'trimestrielle' => $date->addMonths(3),
            default => $date->addMonth(),
        };
    }

    public function calculerSolde(): array
    {
        $totalAttendu = $this->participations->count() * $this->montant_periodique * $this->tour_actuel;
        $totalVerse = VersementTontine::whereHas('participationTontine', function ($query) {
            $query->where('tontine_id', $this->id);
        })->where('statut', 'paye')->sum('montant');

        return [
            'total_attendu' => $totalAttendu,
            'total_verse' => $totalVerse,
            'solde' => $totalVerse,
        ];
    }
}
