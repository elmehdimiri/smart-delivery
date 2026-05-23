<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('livraisons', function (Blueprint $table) {
            $table->enum('delay_risk_level', ['faible', 'moyen', 'eleve'])->default('faible')->after('retard_predit');
            $table->decimal('distance_restante', 8, 2)->nullable()->after('distance');
            $table->integer('temps_restant')->nullable()->after('temps_estime');
        });
    }

    public function down(): void
    {
        Schema::table('livraisons', function (Blueprint $table) {
            $table->dropColumn(['delay_risk_level', 'distance_restante', 'temps_restant']);
        });
    }
};
