<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('sanctions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('membre_id')->constrained()->onDelete('cascade');
            $table->enum('type_sanction', [
                'retard_reunion',
                'absence_non_justifiee',
                'echec_tontine',
                'indiscipline',
                'manquement_reglement',
                'autre'
            ]);
            $table->text('motif');
            $table->decimal('montant_amende', 10, 2)->default(0);
            $table->date('date_sanction');
            $table->enum('statut_paiement', ['impaye', 'paye', 'annule'])->default('impaye');
            $table->date('date_paiement')->nullable();
            $table->foreignId('enregistree_par_id')->constrained('users')->onDelete('cascade');
            $table->text('commentaire')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('sanctions');
    }
};
