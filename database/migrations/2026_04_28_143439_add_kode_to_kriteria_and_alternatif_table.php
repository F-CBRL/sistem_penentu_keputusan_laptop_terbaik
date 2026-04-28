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
        Schema::table('kriteria', function (Blueprint $table) {
            $table->string('kode_kriteria')->after('id')->nullable();
        });

        Schema::table('alternatif', function (Blueprint $table) {
            $table->string('kode_alternatif')->after('id')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('kriteria', function (Blueprint $table) {
            $table->dropColumn('kode_kriteria');
        });

        Schema::table('alternatif', function (Blueprint $table) {
            $table->dropColumn('kode_alternatif');
        });
    }
};
