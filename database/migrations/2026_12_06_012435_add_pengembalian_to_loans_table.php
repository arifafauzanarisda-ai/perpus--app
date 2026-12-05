<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Menambahkan kolom tanggal_kembali dan denda
     * ke dalam tabel loans.
     */
    public function up(): void
    {
        Schema::table('loans', function (Blueprint $table) {

            // Tanggal buku benar-benar dikembalikan.
            // Boleh NULL jika buku masih dipinjam.
            $table->date('tanggal_kembali')
                ->nullable()
                ->after('tanggal_kembali_rencana');

            // Jumlah denda dalam rupiah.
            // Nilai awal otomatis 0.
            $table->unsignedInteger('denda')
                ->default(0)
                ->after('status');
        });
    }

    /**
     * Membatalkan perubahan migration.
     */
    public function down(): void
    {
        Schema::table('loans', function (Blueprint $table) {

            // Menghapus kolom yang telah ditambahkan.
            $table->dropColumn([
                'tanggal_kembali',
                'denda',
            ]);
        });
    }
};
