<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class RolePermissionSeeder extends Seeder
{
    public function run(): void
    {
        // Reset cached roles and permissions
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        // Créer les permissions
        $permissions = [
            // Membres
            'voir_membres',
            'creer_membres',
            'modifier_membres',
            'supprimer_membres',

            // Événements
            'voir_evenements',
            'creer_evenements',
            'modifier_evenements',
            'supprimer_evenements',

            // Contributions
            'voir_contributions',
            'creer_contributions',
            'modifier_contributions',
            'valider_contributions',
            'supprimer_contributions',

            // Tontines
            'voir_tontines',
            'creer_tontines',
            'modifier_tontines',
            'supprimer_tontines',
            'planifier_tontines',

            // Projets
            'voir_projets',
            'creer_projets',
            'modifier_projets',
            'supprimer_projets',

            // Réunions
            'voir_reunions',
            'creer_reunions',
            'modifier_reunions',
            'supprimer_reunions',
            'rediger_rapports',

            // Annonces
            'voir_annonces',
            'creer_annonces',
            'modifier_annonces',
            'publier_annonces',
            'supprimer_annonces',

            // Notifications
            'voir_notifications',
            'envoyer_notifications',

            // Prêts
            'voir_prets',
            'creer_prets',
            'modifier_prets',
            'approuver_prets',
            'supprimer_prets',

            // Utilisateurs
            'voir_utilisateurs',
            'creer_utilisateurs',
            'modifier_utilisateurs',
            'supprimer_utilisateurs',

            // Rôles et permissions
            'gerer_roles',
            'gerer_permissions',
        ];

        foreach ($permissions as $permission) {
            Permission::create(['name' => $permission]);
        }

        // Créer les rôles et assigner les permissions

        // Super Admin - Tous les droits
        $superAdmin = Role::create(['name' => 'Super Admin']);
        $superAdmin->givePermissionTo(Permission::all());

        // Président - Presque tous les droits sauf gestion des rôles
        $president = Role::create(['name' => 'Président']);
        $president->givePermissionTo(Permission::whereNotIn('name', ['gerer_roles', 'gerer_permissions'])->get());

        // Trésorier - Gestion financière
        $tresorier = Role::create(['name' => 'Trésorier']);
        $tresorier->givePermissionTo([
            'voir_membres',
            'voir_evenements',
            'voir_contributions',
            'creer_contributions',
            'modifier_contributions',
            'valider_contributions',
            'voir_tontines',
            'creer_tontines',
            'modifier_tontines',
            'planifier_tontines',
            'voir_projets',
            'creer_projets',
            'modifier_projets',
            'voir_notifications',
            'envoyer_notifications',
            'voir_prets',
            'creer_prets',
            'modifier_prets',
            'approuver_prets',
        ]);

        // Secrétaire - Gestion administrative
        $secretaire = Role::create(['name' => 'Secrétaire']);
        $secretaire->givePermissionTo([
            'voir_membres',
            'creer_membres',
            'modifier_membres',
            'voir_evenements',
            'voir_reunions',
            'creer_reunions',
            'modifier_reunions',
            'rediger_rapports',
            'voir_annonces',
            'creer_annonces',
            'modifier_annonces',
            'publier_annonces',
            'voir_notifications',
            'envoyer_notifications',
        ]);

        // Membre - Consultation uniquement
        $membre = Role::create(['name' => 'Membre']);
        $membre->givePermissionTo([
            'voir_membres',
            'voir_evenements',
            'voir_contributions',
            'voir_tontines',
            'voir_projets',
            'voir_reunions',
            'voir_annonces',
            'voir_notifications',
        ]);
    }
}
