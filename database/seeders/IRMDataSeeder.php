<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Pengaliran;
use Carbon\Carbon;

class IRMDataSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            ['tanggal_order' => '2026-01-06', 'nomor_pelanggan' => '1111-1181', 'nama' => 'MANISAH HU', 'alamat' => 'JL CIKARET A RAYA NO71', 'keluhan' => 'AIR TIDAK MENGALIR', 'realisasi' => 'AIR SUDAH MENGALIR', 'petugas' => 'IRM'],
            ['tanggal_order' => '2026-01-06', 'nomor_pelanggan' => '1111-2556', 'nama' => 'R ROSSY ROSPONAWATI', 'alamat' => 'JL CIKARET A GG SWADAYA', 'keluhan' => 'AIR TIDAK MENGALIR', 'realisasi' => 'AIR SUDAH MENGALIR', 'petugas' => 'IRM'],
            ['tanggal_order' => '2026-01-07', 'nomor_pelanggan' => '1111-2117', 'nama' => 'BAKTIAN AZIS', 'alamat' => 'JL CIKARET A CIBOGE, GG BALAI DESA', 'keluhan' => 'AIR TIDAK MENGALIR', 'realisasi' => 'DAMPAK PENGATURAN PENGALIRAN', 'petugas' => 'IRM'],
            ['tanggal_order' => '2026-01-08', 'nomor_pelanggan' => '1881-1017', 'nama' => 'ISKANDAR JUARSA', 'alamat' => 'JL CIKARET B GG NURKIM CIBOGEL', 'keluhan' => 'AIR TIDAK MENGALIR', 'realisasi' => 'DAMPAK PENGATURAN PENGALIRAN', 'petugas' => 'IRM'],
            ['tanggal_order' => '2026-01-08', 'nomor_pelanggan' => '1881-1727', 'nama' => 'SOLEHUDIN', 'alamat' => 'JL CIKARET B GG NURKIM CIBOGEL', 'keluhan' => 'AIR TIDAK MENGALIR', 'realisasi' => 'DAMPAK PENGATURAN PENGALIRAN', 'petugas' => 'IRM'],
            ['tanggal_order' => '2026-01-08', 'nomor_pelanggan' => '1881-1726', 'nama' => 'MUHAMAD ARSYAD NAWAWI', 'alamat' => 'JL CIKARET B GG NURKIM CIBOGEL', 'keluhan' => 'AIR TIDAK MENGALIR', 'realisasi' => 'DAMPAK PENGATURAN PENGALIRAN', 'petugas' => 'IRM'],
            ['tanggal_order' => '2026-01-09', 'nomor_pelanggan' => '1881-1017', 'nama' => 'ISKANDAR JUARSA', 'alamat' => 'JL CIKARET B GG NURKIM CIBOGEL', 'keluhan' => 'AIR TIDAK MENGALIR', 'realisasi' => 'AIR SUDAH MENGALIR', 'petugas' => 'IRM'],
            ['tanggal_order' => '2026-01-09', 'nomor_pelanggan' => '1881-1727', 'nama' => 'SOLEHUDIN', 'alamat' => 'JL CIKARET A RAYA NO71', 'keluhan' => 'AIR TIDAK MENGALIR', 'realisasi' => 'AIR SUDAH MENGALIR', 'petugas' => 'IRM'],
            ['tanggal_order' => '2026-01-09', 'nomor_pelanggan' => '1111-1181', 'nama' => 'MANISAH HU', 'alamat' => 'JL CIKARET A RAYA NO71', 'keluhan' => 'AIR TIDAK MENGALIR', 'realisasi' => 'DAMPAK PENGATURAN PENGALIRAN', 'petugas' => 'IRM'],
            ['tanggal_order' => '2026-01-09', 'nomor_pelanggan' => '1881-1726', 'nama' => 'MUHAMAD ARSYAD NAWAWI', 'alamat' => 'JL CIKARET B GG NURKIM CIBOGEL', 'keluhan' => 'AIR TIDAK MENGALIR', 'realisasi' => 'AIR SUDAH MENGALIR', 'petugas' => 'IRM'],
            ['tanggal_order' => '2026-01-12', 'nomor_pelanggan' => '3208-1023', 'nama' => 'HERDI SUSNO', 'alamat' => 'KP PABUARAN MUJAHIDIN GG IEMBATTAN (SMPING MUSOLA H JAILANI)', 'keluhan' => 'AIR TIDAK MENGALIR', 'realisasi' => 'VALVE DINAS TERTUTUP AIR SUDAH MENGALIR', 'petugas' => 'IRM'],
            ['tanggal_order' => '2026-01-13', 'nomor_pelanggan' => '3201-1081', 'nama' => 'MUHAMAD HASAN BASRI', 'alamat' => 'KP LEMBUR SAWAH JL SIYUNTING', 'keluhan' => 'AIR TIDAK MENGALIR', 'realisasi' => 'GATE VALVE TERTUTUP AIR SUDAH MENGALIR', 'petugas' => 'IRM'],
            ['tanggal_order' => '2026-01-15', 'nomor_pelanggan' => '1583-1374', 'nama' => 'IMA IKLIMA', 'alamat' => 'JL CIKARET GG PANGUMBAHAN', 'keluhan' => 'AIR TIDAK MENGALIR', 'realisasi' => 'AIR SUDAH MENGALIR', 'petugas' => 'IRM'],
        ];

        foreach ($data as $item) {
            Pengaliran::create($item);
        }

        $this->command->info('Data IRM berhasil ditambahkan: ' . count($data) . ' records');
    }
}
