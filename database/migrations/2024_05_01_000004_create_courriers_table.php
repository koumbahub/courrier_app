<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('courriers', function (Blueprint $table) {
            $table->id();
            $table->string('reference');
            $table->string('objet');
            $table->string('origine', 500);
            $table->enum('type', ['arrive', 'depart']);
            $table->string('statut');
            $table->date('date_reception')->nullable();
            $table->date('date_traitement')->nullable();
            $table->unsignedBigInteger('id_agent')->nullable();
            $table->unsignedBigInteger('id_service')->nullable();
            $table->string('fichier_pdf')->nullable();
            
            // Délais réglementaires
            $table->date('date_limite')->nullable(); // Date limite réglementaire
            $table->integer('delai_reglementaire_jours')->nullable(); // Délai en jours
            $table->text('motif_delai')->nullable(); // Justification du délai
            
            // Alertes biosécurité
            $table->boolean('alerte_biosurveillance')->default(false);
            $table->enum('type_alerte_bio', ['biosurveillance', 'sanitaire', 'reglementaire', 'autre'])->nullable();
            $table->text('description_alerte')->nullable();
            $table->string('niveau_urgence_bio')->nullable(); // 'faible', 'moyen', 'eleve', 'critique'
            
            $table->timestamps();

            $table->foreign('id_agent')->references('id')->on('users')->onDelete('cascade');
            $table->foreign('id_service')->references('id')->on('services')->onDelete('cascade');
            
            // Index pour les performances
            $table->index(['date_limite', 'delai_reglementaire_jours']);
            $table->index(['alerte_biosurveillance', 'type_alerte_bio']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('courriers');
    }
}; 