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
        Schema::create('notifications', function (Blueprint $table) {
    $table->uuid('idnotification')->primary();

    $table->string('titre');
    $table->text('message');
    $table->enum('type', ['PUBLICATION_NOUVELLE', 'RENDEZVOUS_DEMANDE', 'RENDEZVOUS_REPONSE',
    'INTERET_BIEN','CONTACT_MESSAGE','REPONSE_MESSAGE', 'AUTRE'])->default('AUTRE');
    $table->boolean('lu')->default(false);
    $table->timestamp('dateCreation')->nullable();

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
        Schema::dropIfExists('notifications');
    }
};
