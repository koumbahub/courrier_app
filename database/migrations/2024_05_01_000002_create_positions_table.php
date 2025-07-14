<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('positions', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('id_service');
            $table->string('nom');
            $table->date('date_debut_creat');
            $table->date('date_fin_creat')->nullable();
            $table->timestamps();

            $table->foreign('id_service')->references('id')->on('services')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('positions');
    }
}; 