<?php

namespace App\Filament\Resources\PretResource\Pages;

use App\Filament\Resources\PretResource;
use Filament\Resources\Pages\CreateRecord;
use Filament\Notifications\Notification;

class CreatePret extends CreateRecord
{
    protected static string $resource = PretResource::class;

    protected function beforeCreate(): void
    {
        $membre = \App\Models\Membre::find($this->data['membre_id']);

        // Règle 1 : Vérifier qu'il n'y a pas de prêt actif
        $pretActif = $membre->prets()->whereIn('statut', ['en_cours', 'en_retard'])->exists();
        if ($pretActif) {
            Notification::make()
                ->danger()
                ->title('Prêt refusé')
                ->body('Ce membre a déjà un prêt en cours. Il doit d\'abord le solder.')
                ->persistent()
                ->send();

            $this->halt();
        }

        // Règle 2 : Vérifier que épargne + fonds roulement ≥ 5% du montant
        $totalDisponible = $membre->epargne_simple + $membre->epargne_scolaire + $membre->solde_fonds_roulement;
        $montantMinimum = $this->data['montant_principal'] * 0.05;

        if ($totalDisponible < $montantMinimum) {
            Notification::make()
                ->danger()
                ->title('Prêt refusé')
                ->body("Actifs insuffisants. Minimum requis : " . number_format($montantMinimum, 0, ',', ' ') . " FCFA. Disponible : " . number_format($totalDisponible, 0, ',', ' ') . " FCFA")
                ->persistent()
                ->send();

            $this->halt();
        }
    }

    protected function afterCreate(): void
    {
        // Prélever le montant sur les actifs du membre
        $membre = \App\Models\Membre::find($this->record->membre_id);
        $montantRestant = $this->record->montant_principal;

        // Prélever d'abord sur épargne simple
        if ($membre->epargne_simple > 0) {
            $prelevement = min($membre->epargne_simple, $montantRestant);
            $membre->decrement('epargne_simple', $prelevement);
            $montantRestant -= $prelevement;
        }

        // Puis sur épargne scolaire
        if ($montantRestant > 0 && $membre->epargne_scolaire > 0) {
            $prelevement = min($membre->epargne_scolaire, $montantRestant);
            $membre->decrement('epargne_scolaire', $prelevement);
            $montantRestant -= $prelevement;
        }

        // Enfin sur fonds de roulement
        if ($montantRestant > 0 && $membre->solde_fonds_roulement > 0) {
            $prelevement = min($membre->solde_fonds_roulement, $montantRestant);
            $membre->decrement('solde_fonds_roulement', $prelevement);
        }
    }
}
