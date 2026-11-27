<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('layanans')) {
            return;
        }

        Schema::table('layanans', function (Blueprint $table) {
            if (!Schema::hasColumn('layanans', 'nama_layanan')) {
                $table->string('nama_layanan')->nullable();
            }
            if (!Schema::hasColumn('layanans', 'harga')) {
                $table->decimal('harga', 12, 2)->default(0);
            }
            if (!Schema::hasColumn('layanans', 'estimasi')) {
                $table->string('estimasi')->nullable();
            }
        });

        if (Schema::hasTable('transaksis')) {
            Schema::table('transaksis', function (Blueprint $table) {
                if (!Schema::hasColumn('transaksis', 'kode_transaksi')) {
                    $table->string('kode_transaksi')->nullable();
                }
                if (!Schema::hasColumn('transaksis', 'pelanggan_id')) {
                    $table->unsignedBigInteger('pelanggan_id')->nullable();
                }
                if (!Schema::hasColumn('transaksis', 'berat')) {
                    $table->decimal('berat', 8, 2)->default(0);
                }
                if (!Schema::hasColumn('transaksis', 'total_harga')) {
                    $table->decimal('total_harga', 12, 2)->default(0);
                }
                if (!Schema::hasColumn('transaksis', 'tanggal_masuk')) {
                    $table->date('tanggal_masuk')->nullable();
                }
                if (!Schema::hasColumn('transaksis', 'tanggal_selesai')) {
                    $table->date('tanggal_selesai')->nullable();
                }
                if (!Schema::hasColumn('transaksis', 'status')) {
                    $table->string('status')->default('Proses');
                }
            });
        }

        if (Schema::hasTable('pembayarans')) {
            Schema::table('pembayarans', function (Blueprint $table) {
                if (!Schema::hasColumn('pembayarans', 'transaksi_id')) {
                    $table->unsignedBigInteger('transaksi_id')->nullable();
                }
                if (!Schema::hasColumn('pembayarans', 'jumlah_bayar')) {
                    $table->decimal('jumlah_bayar', 12, 2)->default(0);
                }
                if (!Schema::hasColumn('pembayarans', 'metode')) {
                    $table->string('metode')->nullable();
                }
                if (!Schema::hasColumn('pembayarans', 'tanggal_bayar')) {
                    $table->date('tanggal_bayar')->nullable();
                }
            });
        }
    }

    public function down(): void {}
};
