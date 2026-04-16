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
        Schema::create('rendez_vous', function (Blueprint $table) {
    $table->uuid('idrdv')->primary();
    $table->timestamp('dateRdv');
    $table->string('statut');
    $table->string('motif')->nullable();

    $table->uuid('bienId');
    $table->uuid('utilisateurId');

    $table->foreign('bienId')->references('idbien')->on('biens')->onDelete('cascade');
    $table->foreign('utilisateurId')->references('idutilisateur')->on('users')->onDelete('cascade');

    $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('rendez_vouses');
    }
};
