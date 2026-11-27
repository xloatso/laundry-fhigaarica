<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('layanans')) {
            return;
        }

        Schema::table('layanans', function (Blueprint $table) {
            if (Schema::hasColumn('layanans', 'name')) {
                $table->string('name')->nullable()->change();
            }
            if (Schema::hasColumn('layanans', 'unit')) {
                $table->enum('unit', ['kg', 'liter', 'pcs'])->nullable()->change();
            }
            if (Schema::hasColumn('layanans', 'price_per-unit')) {
                $table->decimal('price_per-unit', 12, 2)->nullable()->change();
            }
            if (Schema::hasColumn('layanans', 'turnaround_hours')) {
                $table->unsignedBigInteger('turnaround_hours')->nullable()->change();
            }
        });

        if (Schema::hasColumn('layanans', 'name') && Schema::hasColumn('layanans', 'nama_layanan')) {
            DB::table('layanans')
                ->whereNull('nama_layanan')
                ->update(['nama_layanan' => DB::raw('`name`')]);
        }

        if (Schema::hasColumn('layanans', 'price_per-unit') && Schema::hasColumn('layanans', 'harga')) {
            DB::table('layanans')
                ->where('harga', 0)
                ->update(['harga' => DB::raw('`price_per-unit`')]);
        }

        if (Schema::hasColumn('layanans', 'turnaround_hours') && Schema::hasColumn('layanans', 'estimasi')) {
            DB::table('layanans')
                ->whereNull('estimasi')
                ->update(['estimasi' => DB::raw('CONCAT(`turnaround_hours`, " jam")')]);
        }
    }

    public function down(): void
    {
    }
};
