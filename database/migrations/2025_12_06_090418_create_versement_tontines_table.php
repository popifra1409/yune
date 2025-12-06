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
        Schema::create('versement_tontines', function (Blueprint $table) {
            $table->id();
            $table->foreignId('participation_tontine_id')->constrained()->onDelete('cascade');
            $table->integer('periode_numero'); // Tour 1, 2, 3, etc.
            $table->decimal('montant', 10, 2);
            $table->date('date_versement_prevue');
            $table->date('date_versement_reelle')->nullable();
            $table->enum('statut', ['paye', 'impaye', 'retard'])->default('impaye');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('versement_tontines');
    }
};
