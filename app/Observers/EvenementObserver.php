<?php

namespace App\Observers;

use App\Models\Evenement;
use App\Services\NotificationService;
use App\Models\Membre;

class EvenementObserver
{
    protected $notificationService;

    public function __construct(NotificationService $notificationService)
    {
        $this->notificationService = $notificationService;
    }

    /**
     * Quand un nouvel événement est créé
     */
    public function created(Evenement $evenement)
    {
        $message = "Nouvel événement : {$evenement->titre}. Montant visé : {$evenement->montant_collecte_vise} FCFA.";

        // Notifier tous les membres actifs
        $this->notificationService->envoyerATous(
            'nouvel_evenement',
            $message,
            [
                'evenement_id' => $evenement->id,
                'titre' => $evenement->titre,
                'montant_vise' => $evenement->montant_collecte_vise,
                'date_evenement' => $evenement->date_evenement,
                'sujet' => 'Nouvel événement de l\'association',
            ],
            ['database', 'email']
        );
    }

    /**
     * Quand un événement est clôturé
     */
    public function updated(Evenement $evenement)
    {
        if ($evenement->isDirty('statut') && $evenement->statut === 'cloture') {
            $message = "L'événement '{$evenement->titre}' est clôturé. Total collecté : {$evenement->montant_collecte_actuel} FCFA.";

            $this->notificationService->envoyerATous(
                'evenement_cloture',
                $message,
                [
                    'evenement_id' => $evenement->id,
                    'titre' => $evenement->titre,
                    'montant_collecte' => $evenement->montant_collecte_actuel,
                    'sujet' => 'Événement clôturé',
                ],
                ['database']
            );
        }
    }
}
