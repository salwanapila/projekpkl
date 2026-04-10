<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('pengalirans', function (Blueprint $table) {
            $table->string('nomor_pelanggan')->nullable();
            $table->string('nama')->nullable();
            $table->string('keluhan')->nullable();
            $table->text('realisasi')->nullable();
            $table->string('petugas')->nullable();
        });

        Schema::table('pengalirans', function (Blueprint $table) {
            $table->dropColumn([
                'nomor_sambungan',
                'nama_pelanggan',
                'tanggal_pengaliran',
                'volume_air',
                'keterangan',
            ]);
        });
    }

    public function down(): void
    {
        Schema::table('pengalirans', function (Blueprint $table) {
            $table->string('nomor_sambungan')->nullable();
            $table->string('nama_pelanggan')->nullable();
            $table->date('tanggal_pengaliran')->nullable();
            $table->decimal('volume_air', 10, 2)->nullable();
            $table->text('keterangan')->nullable();
        });

        Schema::table('pengalirans', function (Blueprint $table) {
            $table->dropColumn(['nomor_pelanggan', 'nama', 'keluhan', 'realisasi', 'petugas']);
        });
    }
};
