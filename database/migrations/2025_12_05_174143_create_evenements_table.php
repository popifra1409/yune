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
        Schema::create('evenements', function (Blueprint $table) {
            $table->id();
            $table->foreignId('type_evenement_id')->constrained()->onDelete('cascade');
            $table->foreignId('membre_concerne_id')->constrained('membres')->onDelete('cascade');
            $table->string('titre');
            $table->text('description')->nullable();
            $table->date('date_evenement');
            $table->decimal('montant_collecte_vise', 10, 2)->default(0);
            $table->decimal('montant_collecte_actuel', 10, 2)->default(0);
            $table->enum('statut', ['en_cours', 'cloture', 'annule'])->default('en_cours');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('evenements');
    }
};
