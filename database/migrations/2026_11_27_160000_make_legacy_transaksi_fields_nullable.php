<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('transaksis')) {
            return;
        }

        Schema::table('transaksis', function (Blueprint $table) {
            if (Schema::hasColumn('transaksis', 'transaksis_date')) {
                $table->date('transaksis_date')->nullable()->change();
            }
            if (Schema::hasColumn('transaksis', 'start_time')) {
                $table->time('start_time')->nullable()->change();
            }
            if (Schema::hasColumn('transaksis', 'end_time')) {
                $table->time('end_time')->nullable()->change();
            }
        });

        if (Schema::hasColumn('transaksis', 'transaksis_date') && Schema::hasColumn('transaksis', 'tanggal_masuk')) {
            DB::table('transaksis')
                ->whereNull('tanggal_masuk')
                ->update(['tanggal_masuk' => DB::raw('`transaksis_date`')]);
        }
    }

    public function down(): void
    {
    }
};
