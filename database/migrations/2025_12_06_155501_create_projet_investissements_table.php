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
        Schema::create('projet_investissements', function (Blueprint $table) {
            $table->id();
            $table->string('titre');
            $table->text('description')->nullable();
            $table->decimal('budget_total', 10, 2);
            $table->decimal('montant_collecte', 10, 2)->default(0);
            $table->date('date_debut');
            $table->date('date_fin_prevue')->nullable();
            $table->enum('statut', ['planification', 'collecte', 'execution', 'termine', 'annule'])->default('planification');
            $table->foreignId('responsable_id')->constrained('membres')->onDelete('cascade');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('projet_investissements');
    }
};
