<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('membres', function (Blueprint $table) {
            // Frais d'inscription
            $table->decimal('frais_inscription', 10, 2)->default(0)->after('statut_membre');
            $table->boolean('frais_inscription_paye')->default(false)->after('frais_inscription');
            $table->date('date_paiement_inscription')->nullable()->after('frais_inscription_paye');

            // Fonds de secours
            $table->decimal('solde_fonds_secours', 10, 2)->default(0)->after('date_paiement_inscription');

            // Fonds de roulement
            $table->decimal('solde_fonds_roulement', 10, 2)->default(0)->after('solde_fonds_secours');
            $table->boolean('participe_prets')->default(false)->after('solde_fonds_roulement');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('membres', function (Blueprint $table) {
            $table->dropColumn([
                'frais_inscription',
                'frais_inscription_paye',
                'date_paiement_inscription',
                'solde_fonds_secours',
                'solde_fonds_roulement',
                'participe_prets',
            ]);
        });
    }
};
