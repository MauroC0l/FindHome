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
        Schema::table('marketplaces', function (Blueprint $table) {
            $table->boolean('hidden')->after('course_id')->default(1);     ## se il file è stato caricato, l'annuncio è nascosto
            $table->boolean('acquistato')->after('hidden')->default(0);    ## se il file è stato acquistato

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('marketplaces', function (Blueprint $table) {
            //
        });
    }
};
