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
        Schema::table('agent_position', function (Blueprint $table) {
            // Supprimer la contrainte de clé étrangère d'abord
            $table->dropForeign(['id_service']);
            // Puis supprimer la colonne
            $table->dropColumn('id_service');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('agent_position', function (Blueprint $table) {
            // Recréer la colonne
            $table->unsignedBigInteger('id_service');
            // Recréer la contrainte de clé étrangère
            $table->foreign('id_service')->references('id')->on('services')->onDelete('cascade');
        });
    }
};
