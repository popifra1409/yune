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
        Schema::create('annonces', function (Blueprint $table) {
            $table->id();
            // Contenu de l'annonce
            $table->string('titre');
            $table->text('contenu')->nullable();

            // Type d'annonce
            $table->enum('type', ['information', 'urgent', 'evenement', 'autre'])
                ->default('information');

            // Statut logique de l’annonce
            $table->enum('statut', ['brouillon', 'publiée', 'archivée'])
                ->default('brouillon');

            // Publication
            $table->boolean('est_publie')->default(false);
            $table->timestamp('date_publication')->nullable();

            // Annonce faite par un membre de l'association
            $table->foreignId('membre_id')
                ->constrained('membres')
                ->cascadeOnDelete();

            // Gestion interne par les utilisateurs du système
            $table->foreignId('cree_par')
                ->constrained('users')
                ->cascadeOnDelete();

            $table->foreignId('modifie_par')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('annonces');
    }
};
