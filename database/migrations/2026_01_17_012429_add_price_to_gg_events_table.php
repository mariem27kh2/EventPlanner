<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('gg_events', function (Blueprint $table) {
            // Ajoute le champ price après location
            $table->decimal('price', 8, 2)->after('location')->default(0);
        });
    }

    public function down(): void
    {
        Schema::table('gg_events', function (Blueprint $table) {
            $table->dropColumn('price');
        });
    }
};
