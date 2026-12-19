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
        Schema::create('exemplaire_materiels', function (Blueprint $table) {
            $table->string('idExemplaire')->primary();
            $table->unsignedBigInteger('idMat');
            $table->unsignedBigInteger('idDom');
            $table->unsignedBigInteger('idSourceFinancement');
            $table->String('etatMateriel')->default('disponible');

            // Déclaration de la clé étrangère
            $table->foreign('idMat')->references('id')->on('materiels')->onDelete('cascade');
            $table->foreign('idSourceFinancement')->references('id')->on('source_financements')->onDelete('cascade');
            $table->foreign('idDom')->references('id')->on('domaines')->onDelete('cascade');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('exemplaire_materiels');
    }
};