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
        Schema::table('jadwal_angsuran', function (Blueprint $table) {
            $table->date('tanggal_jatuh_tempo')->nullable()->after('angsuran_per_bulan');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('jadwal_angsuran', function (Blueprint $table) {
            //
        });
    }
};
