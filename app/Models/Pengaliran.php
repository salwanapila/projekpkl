<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pengaliran extends Model
{
    protected $table = 'pengalirans';

    // Keluhan utama (sesuai yang dipilih user). Key disimpan di database.
    public const KELUHAN_OPTIONS = [
        'AIR MENGALIR KECIL' => 'Air mengalir kecil',
        'AIR KERUH' => 'Air keruh',
        'AIR TIDAK MENGALIR' => 'Air tidak mengalir',
    ];

    /** Nama petugas (3 orang) - filter per petugas agar keluhan tidak tercampur */
    public const PETUGAS_OPTIONS = [
        'HOL' => 'HOL',
        'IRM' => 'IRM',
        'DAL' => 'DAL',
    ];

    protected $fillable = [
        'tanggal_order',
        'nomor_pelanggan',
        'nama',
        'alamat',
        'keluhan',
        'realisasi',
        'petugas',
    ];

    protected $casts = [
        'tanggal_order' => 'date',
    ];

    public function getKeluhanLabelAttribute(): string
    {
        // Tampilkan label rapi; jika tidak dikenal, tampilkan isi apa adanya
        return self::KELUHAN_OPTIONS[$this->keluhan] ?? $this->keluhan ?? '-';
    }
}
