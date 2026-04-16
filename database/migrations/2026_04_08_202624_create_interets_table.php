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
        Schema::create('interets', function (Blueprint $table) {
    $table->uuid('idinteret')->primary();

    $table->uuid('utilisateurId');
    $table->uuid('bienId');

    $table->string('telephone');
    $table->timestamp('date')->nullable();

    $table->foreign('utilisateurId')->references('idutilisateur')->on('users')->onDelete('cascade');
    $table->foreign('bienId')->references('idbien')->on('biens')->onDelete('cascade');

    $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('interets');
    }
};
