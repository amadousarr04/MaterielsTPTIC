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
        Schema::create('emprunts_exemplaires', function (Blueprint $table) {
            $table->string('idEmpruntMat');
            $table->string('idExemplaireMat');
            $table->timestamps();

            // Déclaration de la clé étrangère

        $table->foreign('idExemplaireMat')->references('idExemplaire')->on('exemplaire_materiels')->onDelete('cascade');
        $table->foreign('idEmpruntMat')->references('idEmprunt')->on('emprunts')->onDelete('cascade');
    });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('emprunts_exemplaires');
    }
};