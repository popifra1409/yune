<?php

namespace App\Observers;

use App\Models\Annonce;
use App\Services\NotificationService;

class AnnonceObserver
{
    protected $notificationService;

    public function __construct(NotificationService $notificationService)
    {
        $this->notificationService = $notificationService;
    }

    /**
     * Quand une annonce est publiée
     */
    public function updated(Annonce $annonce)
    {
        // Si l'annonce vient d'être publiée
        if ($annonce->isDirty('statut') && $annonce->statut === 'publiée') {
            $canaux = ['database', 'email'];

            // Si c'est urgent, ajouter WhatsApp
            if ($annonce->type === 'urgent') {
                $canaux[] = 'whatsapp';
            }

            $message = "[{$annonce->type}] {$annonce->titre} : " . strip_tags($annonce->contenu);

            $this->notificationService->envoyerATous(
                'nouvelle_annonce',
                $message,
                [
                    'annonce_id' => $annonce->id,
                    'titre' => $annonce->titre,
                    'type' => $annonce->type,
                    'sujet' => "Nouvelle annonce : {$annonce->titre}",
                ],
                $canaux
            );
        }
    }
}
