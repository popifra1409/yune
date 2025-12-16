<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('prets', function (Blueprint $table) {
            $table->boolean('taux_automatique')->default(true)->after('taux_interet');
        });
    }

    public function down(): void
    {
        Schema::table('prets', function (Blueprint $table) {
            $table->dropColumn('taux_automatique');
        });
    }
};
