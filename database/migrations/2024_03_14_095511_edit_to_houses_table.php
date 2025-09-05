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
        Schema::table('houses', function (Blueprint $table) {
            $table->date('libera_da')->nullable()->after('n_bagni');
            $table->bigInteger('n_stanze_libere')->nullable()->after('libera_da');
            $table->boolean('posto_auto')->nullable()->after('n_stanze_libere');
            $table->boolean('giardino')->nullable()->after('posto_auto');
            $table->boolean('cantina')->nullable()->after('giardino');
            $table->boolean('soffitta')->nullable()->after('cantina');
            $table->boolean('terrazzo')->nullable()->after('soffitta');
            $table->boolean('ascensore')->nullable()->after('terrazzo');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('houses', function (Blueprint $table) {
            $table->dropColumn('libera_da');
            $table->dropColumn('n_stanze_libere');
            $table->dropColumn('posto_auto');
            $table->dropColumn('giardino');
            $table->dropColumn('cantina');
            $table->dropColumn('soffitta');
            $table->dropColumn('terrazzo');
            $table->dropColumn('ascensore');
        });
    }
};
