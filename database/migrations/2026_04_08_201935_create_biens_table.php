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
        Schema::create('biens', function (Blueprint $table) {
    $table->uuid('idbien')->primary();

    $table->string('titre');
    $table->text('description')->nullable();
    $table->double('prix');
    $table->double('superficie');

    $table->enum('statut', ['vente', 'location'])->default('vente');
    $table->enum('type',['appartement', 'maison', 'terrain', 'Villa','Studio'])->default('appartement');

    $table->string('ville');
    $table->string('commune')->nullable();
    $table->string('quartier')->nullable();

    $table->boolean('disponible')->default(true);

    $table->double('latitude')->nullable();
    $table->double('longitude')->nullable();

    $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('biens');
    }
};
