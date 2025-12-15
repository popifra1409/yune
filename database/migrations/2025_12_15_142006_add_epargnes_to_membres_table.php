<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('membres', function (Blueprint $table) {
            $table->decimal('epargne_simple', 10, 2)->default(0)->after('solde_fonds_roulement');
            $table->decimal('epargne_scolaire', 10, 2)->default(0)->after('epargne_simple');
        });
    }

    public function down(): void
    {
        Schema::table('membres', function (Blueprint $table) {
            $table->dropColumn(['epargne_simple', 'epargne_scolaire']);
        });
    }
};
