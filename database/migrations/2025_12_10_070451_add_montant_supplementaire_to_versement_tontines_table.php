<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('versement_tontines', function (Blueprint $table) {
            $table->decimal('montant_supplementaire', 10, 2)->default(0)->after('montant');
            $table->decimal('montant_total_verse', 10, 2)->nullable()->after('montant_supplementaire');
        });
    }

    public function down(): void
    {
        Schema::table('versement_tontines', function (Blueprint $table) {
            $table->dropColumn(['montant_supplementaire', 'montant_total_verse']);
        });
    }
};
