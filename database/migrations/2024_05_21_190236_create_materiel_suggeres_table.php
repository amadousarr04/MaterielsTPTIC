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
        Schema::create('materiel_suggeres', function (Blueprint $table) {
            $table->id();
            $table->string('nomMateriel');
            $table->unsignedBigInteger('idUtilisateur');
            $table->timestamps();

            // Déclaration de la clé étrangère
            $table->foreign('idUtilisateur')->references('id')->on('users')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('materiel_suggeres');
    }
};