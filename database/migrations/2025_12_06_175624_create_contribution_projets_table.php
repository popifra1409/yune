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
        Schema::create('contribution_projets', function (Blueprint $table) {
            $table->id();
            $table->foreignId('projet_id')->constrained('projet_investissements')->onDelete('cascade');
            $table->foreignId('membre_id')->constrained()->onDelete('cascade');
            $table->decimal('montant', 10, 2);
            $table->date('date_contribution');
            $table->enum('mode_paiement', ['especes', 'mobile_money', 'virement', 'cheque'])->default('especes');
            $table->string('reference_paiement')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('contribution_projets');
    }
};
