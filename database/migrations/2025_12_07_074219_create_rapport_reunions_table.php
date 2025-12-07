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
        Schema::create('rapport_reunions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('reunion_id')->constrained()->onDelete('cascade');
            $table->text('compte_rendu');
            $table->text('decisions')->nullable();
            $table->text('actions_a_mener')->nullable();
            $table->json('participants_presents')->nullable();
            $table->json('participants_absents')->nullable();
            $table->string('document_pdf')->nullable();
            $table->foreignId('redige_par_id')->constrained('users')->onDelete('cascade');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('rapport_reunions');
    }
};
