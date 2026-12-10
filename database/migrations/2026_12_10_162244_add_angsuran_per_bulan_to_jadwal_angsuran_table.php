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
            $table->decimal('angsuran_per_bulan', 15, 2)->default(0)->after('angsuran_ke');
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
