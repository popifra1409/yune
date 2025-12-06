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
        Schema::create('participation_tontines', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tontine_id')->constrained()->onDelete('cascade');
            $table->foreignId('membre_id')->constrained()->onDelete('cascade');
            $table->integer('ordre_tirage');
            $table->date('date_reception_prevue')->nullable();
            $table->date('date_reception_reelle')->nullable();
            $table->boolean('a_recu')->default(false);
            $table->decimal('montant_recu', 10, 2)->nullable();
            $table->timestamps();

            // Un membre ne peut participer qu'une fois à une tontine
            $table->unique(['tontine_id', 'membre_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('participation_tontines');
    }
};
