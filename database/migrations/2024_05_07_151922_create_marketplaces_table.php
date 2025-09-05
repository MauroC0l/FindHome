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
        Schema::create('marketplaces', function (Blueprint $table) {
            $table->id();
            $table->timestamps();
            $table->string('titolo');
            $table->string('autore');
            $table->string('facolta');
            $table->integer('corso');
            $table->integer('anno');
            $table->integer('prezzo');
            $table->text('descrizione');
            $table->string('isbn');
            $table->string('tipo');             // libro, documento, appunto, eserciziario, altro
            $table->string('stato');            // nuovo o usato
            $table->string('lingua');
            $table->boolean('digitale');        // se è digitale o cartaceo
            $table->text('immagine')->nullable();
            $table->foreignId('user_id')->constrained();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('marketplaces');
    }
};
