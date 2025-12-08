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
        Schema::create('prets', function (Blueprint $table) {
            $table->id();
            $table->foreignId('membre_id')->constrained()->onDelete('cascade');
            $table->decimal('montant_principal', 10, 2);
            $table->decimal('taux_interet', 5, 2); // Pourcentage
            $table->integer('duree_mois'); // Durée en mois
            $table->decimal('montant_total', 10, 2); // Principal + intérêts
            $table->decimal('montant_mensuel', 10, 2); // Mensualité
            $table->decimal('montant_rembourse', 10, 2)->default(0);
            $table->decimal('montant_restant', 10, 2);
            $table->date('date_octroi');
            $table->date('date_echeance');
            $table->enum('statut', ['en_cours', 'rembourse', 'en_retard', 'annule'])->default('en_cours');
            $table->text('objet')->nullable();
            $table->foreignId('approuve_par_id')->nullable()->constrained('users')->onDelete('set null');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('prets');
    }
};
