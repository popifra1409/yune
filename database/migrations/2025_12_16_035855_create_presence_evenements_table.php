<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('presence_evenements', function (Blueprint $table) {
            $table->id();
            $table->foreignId('evenement_id')->constrained()->onDelete('cascade');
            $table->foreignId('membre_id')->constrained()->onDelete('cascade');
            $table->boolean('present')->default(false);
            $table->time('heure_arrivee')->nullable();
            $table->text('commentaire')->nullable();
            $table->foreignId('enregistree_par_id')->constrained('users')->onDelete('cascade');
            $table->timestamps();

            // Un membre ne peut avoir qu'une seule présence par événement
            $table->unique(['evenement_id', 'membre_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('presence_evenements');
    }
};
