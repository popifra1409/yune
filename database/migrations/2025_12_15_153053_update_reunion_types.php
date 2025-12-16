<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // Modifier le type ENUM pour ajouter les nouveaux types
        DB::statement("ALTER TABLE reunions MODIFY COLUMN type ENUM(
            'ordinaire', 
            'extraordinaire', 
            'bureau',
            'assemblee_ordinaire',
            'reunion_executif',
            'assemblee_extraordinaire',
            'reunion_commissions'
        ) DEFAULT 'ordinaire'");
    }

    public function down(): void
    {
        DB::statement("ALTER TABLE reunions MODIFY COLUMN type ENUM(
            'ordinaire', 
            'extraordinaire', 
            'bureau'
        ) DEFAULT 'ordinaire'");
    }
};
