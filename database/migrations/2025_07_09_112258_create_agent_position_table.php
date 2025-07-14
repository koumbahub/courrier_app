<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('agent_position', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('id_service');
            $table->unsignedBigInteger('id_agent');
            $table->unsignedBigInteger('id_position');
            $table->date('date_debut_aff');
            $table->date('date_fin_aff')->nullable();
            $table->timestamps();

            $table->foreign('id_service')->references('id')->on('services')->onDelete('cascade');
            $table->foreign('id_agent')->references('id')->on('users')->onDelete('cascade');
            $table->foreign('id_position')->references('id')->on('positions')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('agent_position');
    }
}; 