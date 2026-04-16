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
        Schema::create('publications', function (Blueprint $table) {
    $table->uuid('idpublication')->primary();
    $table->string('titre');
    $table->text('description')->nullable();
    $table->string('rubrique');
    $table->timestamp('datePublication')->nullable();
    $table->string('image')->nullable();

    $table->uuid('utilisateurId');
    $table->foreign('utilisateurId')->references('idutilisateur')->on('users')->onDelete('cascade');

    $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('publications');
    }
};
