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
        Schema::table('users', function (Blueprint $table) {
            $table->string('prenom')->after('name');
            $table->string('telephone')->nullable()->after('email');
            $table->string('whatsapp')->nullable()->after('telephone');
            $table->date('date_naissance')->nullable()->after('whatsapp');
            $table->string('photo')->nullable()->after('date_naissance');
            $table->text('adresse')->nullable()->after('photo');

            // Documents d'identité
            $table->enum('type_piece', ['cni', 'passeport', 'permis'])->nullable()->after('adresse');
            $table->string('numero_piece')->nullable()->after('type_piece');
            $table->date('date_validite_piece')->nullable()->after('numero_piece');
            $table->string('fichier_piece')->nullable()->after('date_validite_piece');

            $table->enum('statut', ['actif', 'inactif', 'suspendu'])->default('actif')->after('fichier_piece');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn([
                'prenom',
                'telephone',
                'whatsapp',
                'date_naissance',
                'photo',
                'adresse',
                'type_piece',
                'numero_piece',
                'date_validite_piece',
                'fichier_piece',
                'statut'
            ]);
        });
    }
};
