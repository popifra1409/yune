<?php

namespace App\Observers;

use App\Models\Contribution;
use App\Services\NotificationService;

class ContributionObserver
{
    protected $notificationService;

    public function __construct(NotificationService $notificationService)
    {
        $this->notificationService = $notificationService;
    }

    /**
     * Quand une contribution est validée
     */
    public function updated(Contribution $contribution)
    {
        // Si la contribution vient d'être validée
        if ($contribution->isDirty('statut') && $contribution->statut === 'validee') {
            $message = "Votre contribution de {$contribution->montant} FCFA pour '{$contribution->evenement->titre}' a été validée.";

            $this->notificationService->envoyerNotification(
                $contribution->membre->user,
                'contribution_validee',
                $message,
                [
                    'contribution_id' => $contribution->id,
                    'montant' => $contribution->montant,
                    'evenement' => $contribution->evenement->titre,
                    'sujet' => 'Contribution validée',
                ],
                ['database', 'email'] // Canaux de notification
            );
        }
    }

    /**
     * Quand une nouvelle contribution est créée
     */
    public function created(Contribution $contribution)
    {
        $message = "Nouvelle contribution de {$contribution->montant} FCFA pour '{$contribution->evenement->titre}' en attente de validation.";

        $this->notificationService->envoyerNotification(
            $contribution->membre->user,
            'contribution_creee',
            $message,
            [
                'contribution_id' => $contribution->id,
                'montant' => $contribution->montant,
                'evenement' => $contribution->evenement->titre,
                'sujet' => 'Contribution enregistrée',
            ],
            ['database']
        );
    }
}
