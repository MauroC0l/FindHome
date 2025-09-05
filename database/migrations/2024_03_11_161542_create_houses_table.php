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
        Schema::create('houses', function (Blueprint $table) {
            
            $table->id();
            $table->text('foto');
            $table->string('indirizzo');
            $table->string('citta');
            $table->text('descrizione');
            $table->integer('mq');
            $table->integer('n_stanze');
            $table->integer('n_bagni');
            $table->integer('prezzo');
            $table->integer('id_proprietario');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('houses');
    }
};
