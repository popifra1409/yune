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
        Schema::create('tontines', function (Blueprint $table) {
            $table->id();
            $table->string('nom');
            $table->text('description')->nullable();
            $table->decimal('montant_periodique', 10, 2);
            $table->enum('periodicite', [
                'quotidien',
                'hebdomadaire',
                'bi_hebdomadaire',
                'mensuelle',
                'bimensuelle',
                'trimestrielle'
            ]);
            $table->date('date_debut');
            $table->date('date_fin')->nullable();
            $table->enum('statut', ['active', 'terminee', 'suspendue'])->default('active');
            $table->integer('tour_actuel')->default(0);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tontines');
    }
};
