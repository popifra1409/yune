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
        Schema::create('transactions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('compte_bancaire_id')->constrained()->onDelete('cascade');
            $table->enum('type', ['entree', 'sortie', 'transfert'])->default('entree');
            $table->decimal('montant', 15, 2);
            $table->string('libelle');
            $table->text('description')->nullable();
            $table->date('date_transaction');
            $table->string('reference')->nullable();
            $table->enum('categorie', [
                'contribution',
                'tontine',
                'projet',
                'pret',
                'remboursement',
                'frais_inscription',
                'depot_fonds',
                'retrait_fonds',
                'autre'
            ])->default('autre');
            $table->foreignId('effectuee_par_id')->constrained('users')->onDelete('cascade');

            // Références optionnelles vers d'autres entités
            $table->foreignId('contribution_id')->nullable()->constrained()->onDelete('set null');
            $table->foreignId('pret_id')->nullable()->constrained()->onDelete('set null');
            $table->foreignId('membre_id')->nullable()->constrained()->onDelete('set null');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('transactions');
    }
};
