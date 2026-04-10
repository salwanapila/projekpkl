<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pengalirans', function (Blueprint $table) {
            $table->id();
            $table->string('nomor_sambungan');
            $table->string('nama_pelanggan');
            $table->text('alamat');
            $table->date('tanggal_pengaliran');
            $table->decimal('volume_air', 10, 2);
            $table->text('keterangan')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pengalirans');
    }
};
