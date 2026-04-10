<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Pengaliran;
use Carbon\Carbon;

class IRMDataFebruariSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            ['tanggal_order' => '2026-02-03', 'nomor_pelanggan' => '1658-1388', 'nama' => 'FADI ARFA A', 'alamat' => 'CIIBEUREUM', 'keluhan' => 'AIR TIDAK MENGALIR', 'realisasi' => 'DAMPAK KONEKSI', 'petugas' => 'IRM'],
            ['tanggal_order' => '2026-02-03', 'nomor_pelanggan' => '1883-1025', 'nama' => 'KAMALUDDIN', 'alamat' => 'JL CIKARET GG KOSASIH B UJUNG', 'keluhan' => 'AIR TIDAK MENGALIR', 'realisasi' => 'DAMPAK PEMBUKAAN VALVE DINAS', 'petugas' => 'IRM'],
            ['tanggal_order' => '2026-02-03', 'nomor_pelanggan' => '1883-1491', 'nama' => 'UJANG SOLIHIN', 'alamat' => 'JL CIKARET GG KOSASIH B', 'keluhan' => 'AIR TIDAK MENGALIR', 'realisasi' => 'DAMPAK DARI PERBAIKAN BOCONAN PIPA DINAS', 'petugas' => 'IRM'],
            ['tanggal_order' => '2026-02-03', 'nomor_pelanggan' => '1883-1781', 'nama' => 'ITUN NURIANAH', 'alamat' => 'JL CIKARET GG KOSASIH B', 'keluhan' => 'AIR TIDAK MENGALIR', 'realisasi' => 'DAMPAK PENGATURAN VALVE DINAS', 'petugas' => 'IRM'],
            ['tanggal_order' => '2026-02-03', 'nomor_pelanggan' => '1044-1270', 'nama' => 'VICTOR MAHAN', 'alamat' => 'CIKARET KOMP MINA BHAKTI 111C', 'keluhan' => 'AIR TIDAK MENGALIR', 'realisasi' => 'PENGATURAN VALVE KOTA BATU JALUR GRAVITASI', 'petugas' => 'IRM'],
            ['tanggal_order' => '2026-02-03', 'nomor_pelanggan' => '1855-1288', 'nama' => 'KARMILA', 'alamat' => 'KOTA BATU JL H MANSUR', 'keluhan' => 'AIR TIDAK MENGALIR', 'realisasi' => 'PENGATURAN VALVE KOTA BATU JALUR CIBEREUM', 'petugas' => 'IRM'],
            ['tanggal_order' => '2026-02-03', 'nomor_pelanggan' => '1855-1219', 'nama' => 'YUNENGSIH', 'alamat' => 'KOTA BATU JL H MANSUR GG H MANSUR NO 45', 'keluhan' => 'AIR TIDAK MENGALIR', 'realisasi' => 'PENGATURAN VALVE KOTA BATU JALUR CIBEREUM', 'petugas' => 'IRM'],
            ['tanggal_order' => '2026-02-03', 'nomor_pelanggan' => '1855-1016', 'nama' => 'MAKSUM', 'alamat' => 'KOTA BATU JL H MANSUR', 'keluhan' => 'AIR TIDAK MENGALIR', 'realisasi' => 'PENGATURAN VALVE KOTA BATU JALUR CIBEREUM', 'petugas' => 'IRM'],
            ['tanggal_order' => '2026-02-03', 'nomor_pelanggan' => '1843-1677', 'nama' => 'RIKKO PRIHATIN', 'alamat' => 'JL KOTA BATU JL H MUBAROK', 'keluhan' => 'AIR TIDAK MENGALIR', 'realisasi' => 'PENGATURAN VALVE KOTA BATU JALUR CIBEREUM BELUM TERBUKA', 'petugas' => 'IRM'],
            ['tanggal_order' => '2026-02-04', 'nomor_pelanggan' => '2034-1020', 'nama' => 'R JO EDDY', 'alamat' => 'BNR BLOK A - N Tahaari d lI BLOK NO 21', 'keluhan' => 'AIR TIDAK MENGALIR', 'realisasi' => 'DAMPAK VALVE TERTUTUP', 'petugas' => 'IRM'],
            ['tanggal_order' => '2026-02-04', 'nomor_pelanggan' => '1111-1947', 'nama' => 'NANI MULYANI IR', 'alamat' => 'JL CIKARET A NO 63 B 2', 'keluhan' => 'AIR TIDAK MENGALIR', 'realisasi' => 'PENGATURAN VALVE KOTA BATU JALUR GRAVITASI', 'petugas' => 'IRM'],
            ['tanggal_order' => '2026-02-04', 'nomor_pelanggan' => '1111-2206', 'nama' => 'AGAN AHMAD 1', 'alamat' => 'JL CIKARET A RUKO 1', 'keluhan' => 'AIR TIDAK MENGALIR', 'realisasi' => 'PENGATURAN VALVE KOTA BATU JALUR GRAVITASI', 'petugas' => 'IRM'],
            ['tanggal_order' => '2026-02-04', 'nomor_pelanggan' => '1848-1384', 'nama' => 'RAHAYU SUSANTI', 'alamat' => 'BODONG JENGKOL 11', 'keluhan' => 'AIR TIDAK MENGALIR', 'realisasi' => 'DAMPAK DARI PERBAIKAN BOCONAN PIPA DINAS', 'petugas' => 'IRM'],
            ['tanggal_order' => '2026-02-04', 'nomor_pelanggan' => '3111-1997', 'nama' => 'FAUZUL SETIAWAN', 'alamat' => 'JL CIKARET A GG PANGGELIH HUAU RUKO 1', 'keluhan' => 'AIR TIDAK MENGALIR', 'realisasi' => 'PENGATURAN VALVE KOTA BATU JALUR GRAVITASI (BELUM TERBUKA FU', 'petugas' => 'IRM'],
            ['tanggal_order' => '2026-02-04', 'nomor_pelanggan' => '1670-1224', 'nama' => 'BAHRUL', 'alamat' => 'KP CIPINANG GADING', 'keluhan' => 'AIR TIDAK MENGALIR', 'realisasi' => 'JAM PUNCAK PEMAKAIAN', 'petugas' => 'IRM'],
            ['tanggal_order' => '2026-02-05', 'nomor_pelanggan' => '1670-1292', 'nama' => 'NURAISAH', 'alamat' => 'KP CIPINANG GADING', 'keluhan' => 'AIR TIDAK MENGALIR', 'realisasi' => 'JAM PUNCAK PEMAKAIAN', 'petugas' => 'IRM'],
            ['tanggal_order' => '2026-02-05', 'nomor_pelanggan' => '2222-1594', 'nama' => 'ATA ATMAJA', 'alamat' => 'KP CIBEREUM', 'keluhan' => 'AIR TIDAK MENGALIR', 'realisasi' => 'TERSUMBAT DI METERAN AIR SUDAH MENGALIR', 'petugas' => 'IRM'],
            ['tanggal_order' => '2026-02-05', 'nomor_pelanggan' => '2222-1387', 'nama' => 'MUHAMMAD SOUID', 'alamat' => 'KP CIBEREUM KAVLING MAMBRA', 'keluhan' => 'AIR TIDAK MENGALIR', 'realisasi' => 'DAMPAK POMPA CIPINANG GADING MATI', 'petugas' => 'IRM'],
            ['tanggal_order' => '2026-02-05', 'nomor_pelanggan' => '2222-1113', 'nama' => 'RYAN MAULANA', 'alamat' => 'KP CIBEREUM', 'keluhan' => 'AIR TIDAK MENGALIR', 'realisasi' => 'DAMPAK POMPA CIPINANG GADING MATI', 'petugas' => 'IRM'],
            ['tanggal_order' => '2026-02-05', 'nomor_pelanggan' => '2222-1470', 'nama' => 'FADLY ADAM WCKSANA', 'alamat' => 'KP CIBEREUM', 'keluhan' => 'AIR TIDAK MENGALIR', 'realisasi' => 'DAMPAK POMPA CIPINANG GADING MATI', 'petugas' => 'IRM'],
            ['tanggal_order' => '2026-02-05', 'nomor_pelanggan' => '9998-9853', 'nama' => 'Husni Munif (pengelola Cluster)', 'alamat' => 'KP CIBEREUM', 'keluhan' => 'AIR TIDAK MENGALIR', 'realisasi' => 'SUDAH DI FLUSHING AIR SUDAH JERNIH', 'petugas' => 'IRM'],
            ['tanggal_order' => '2026-02-06', 'nomor_pelanggan' => '2041-1128', 'nama' => 'EVITA RANY TAMBUNAN', 'alamat' => 'BNR JL PADMA NIRWANA (PN) JL PN I NO 37', 'keluhan' => 'AIR TIDAK MENGALIR', 'realisasi' => 'DAMPAK LEVEL RENDAH', 'petugas' => 'IRM'],
            ['tanggal_order' => '2026-02-06', 'nomor_pelanggan' => '1843-1935', 'nama' => 'MAD HASAN', 'alamat' => 'JL KOTA BATU GG TK TULIP', 'keluhan' => 'AIR TIDAK MENGALIR', 'realisasi' => 'JAM PUNCAK PEMAKAIAN', 'petugas' => 'IRM'],
            ['tanggal_order' => '2026-02-07', 'nomor_pelanggan' => '2041-1125', 'nama' => 'DA DAEDAH D', 'alamat' => 'BNR JL PADMA NIRWANA (PN) JL PN I NO 29-31', 'keluhan' => 'AIR TIDAK MENGALIR', 'realisasi' => 'DAMPAK LEVEL RENDAH', 'petugas' => 'IRM'],
            ['tanggal_order' => '2026-02-07', 'nomor_pelanggan' => '2036-1256', 'nama' => 'DEWI YANTI S', 'alamat' => 'BNR JL BUKIT NIRWANA (DLM dan RAYA) JL BNR NO 55', 'keluhan' => 'AIR TIDAK MENGALIR', 'realisasi' => 'JAM PUNCAK PEMAKAIAN', 'petugas' => 'IRM'],
            ['tanggal_order' => '2026-02-07', 'nomor_pelanggan' => '1855-1288', 'nama' => 'KARMILA', 'alamat' => 'KOTA BATU JL H MANSUR', 'keluhan' => 'AIR TIDAK MENGALIR', 'realisasi' => 'JAM PUNCAK PEMAKAIAN', 'petugas' => 'IRM'],
            ['tanggal_order' => '2026-02-07', 'nomor_pelanggan' => '1883-1190', 'nama' => 'WIDA NINGSIH/BENGKEL SPT', 'alamat' => 'JL CIKARET GG KOSASIH B NO 79 B', 'keluhan' => 'AIR TIDAK MENGALIR', 'realisasi' => 'JAM PUNCAK PEMAKAIAN', 'petugas' => 'IRM'],
            ['tanggal_order' => '2026-02-07', 'nomor_pelanggan' => '1881-1115', 'nama' => 'MUHAMMAD MUBARAK', 'alamat' => 'CIKARET GG MADRASAH NO 12', 'keluhan' => 'AIR TIDAK MENGALIR', 'realisasi' => 'DAMPAK PENGATURAN VALVE GRAVITASI', 'petugas' => 'IRM'],
            ['tanggal_order' => '2026-02-08', 'nomor_pelanggan' => '2208-2259', 'nama' => 'RADEN ABDULKODIR YANAAR', 'alamat' => 'CIIBEUREUM', 'keluhan' => 'AIR TIDAK MENGALIR', 'realisasi' => 'JAM PUNCAK PEMAKAIAN', 'petugas' => 'IRM'],
            ['tanggal_order' => '2026-02-09', 'nomor_pelanggan' => '1111-2070', 'nama' => 'MUSTOFA KAMAL', 'alamat' => 'JL CIKARET A GG EMAD', 'keluhan' => 'AIR TIDAK MENGALIR', 'realisasi' => 'DAMPAK PENGATURAN VALVE GRAVITASI', 'petugas' => 'IRM'],
            ['tanggal_order' => '2026-02-11', 'nomor_pelanggan' => '2222-1582', 'nama' => 'M ALI NASUTION', 'alamat' => 'KP CIBEREUM', 'keluhan' => 'AIR TIDAK MENGALIR', 'realisasi' => 'AIR SUDAH MENGALIR VR VALVE DINAS TERTUTUP', 'petugas' => 'IRM'],
            ['tanggal_order' => '2026-02-11', 'nomor_pelanggan' => '2036-1156', 'nama' => 'HARRY TATAK WIDYOKO', 'alamat' => 'BNR JL BUKIT NIRWANA (DLM dan RAYA) JL BNR I NO 137', 'keluhan' => 'AIR TIDAK MENGALIR', 'realisasi' => 'GATE VALVE RUSAK', 'petugas' => 'IRM'],
            ['tanggal_order' => '2026-02-11', 'nomor_pelanggan' => '1855-1382', 'nama' => 'SAEPULLOH', 'alamat' => 'KOTA BATU JL H MANSUR', 'keluhan' => 'AIR TIDAK MENGALIR', 'realisasi' => 'GATE VALVE TERTUTUP', 'petugas' => 'IRM'],
            ['tanggal_order' => '2026-02-13', 'nomor_pelanggan' => '1843-1277', 'nama' => 'TRIYONO', 'alamat' => 'JL KOTA BATU SLH NO 8 BDK PUTIH', 'keluhan' => 'AIR TIDAK MENGALIR', 'realisasi' => 'DAMPAK PENGATURAN PENGALIRAN', 'petugas' => 'IRM'],
        ];

        foreach ($data as $item) {
            Pengaliran::create($item);
        }

        $this->command->info('Data IRM Februari berhasil ditambahkan: ' . count($data) . ' records');
    }
}
