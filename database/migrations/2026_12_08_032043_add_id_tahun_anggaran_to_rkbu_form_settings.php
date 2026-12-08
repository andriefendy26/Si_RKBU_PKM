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
        Schema::table('rkbu_form_settings', function (Blueprint $table) {
            //
            $table->foreignId('id_tahun_anggaran')->nullable()->constrained('tahun_anggaran');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('rkbu_form_settings', function (Blueprint $table) {
            //
        });
    }
};
