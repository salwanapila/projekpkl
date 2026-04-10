<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Pengaliran;

class IRMDataMaretSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            ['tanggal_order' => '2026-03-03', 'nomor_pelanggan' => '1111-2371', 'nama' => 'NUNING YUNINGSIH', 'alamat' => 'JL CIKARET A GG SWADAYA', 'keluhan' => 'AIR TIDAK MENGALIR', 'realisasi' => 'AIR SUDAH MENGALIR', 'petugas' => 'IRM'],
            ['tanggal_order' => '2026-03-03', 'nomor_pelanggan' => '2208-1283', 'nama' => 'MARDIYANA', 'alamat' => 'KP PABUARAN MULYAWARGI PABUARAN PASIR', 'keluhan' => 'AIR TIDAK MENGALIR', 'realisasi' => 'AIR SUDAH MENGALIR', 'petugas' => 'IRM'],
            ['tanggal_order' => '2026-03-06', 'nomor_pelanggan' => '2037-1048', 'nama' => 'CITRA ORTHO PRAYUDITY', 'alamat' => 'BNR JL BUKIT 1 5/6 7 JL BUKIT NO 9', 'keluhan' => 'AIR TIDAK MENGALIR', 'realisasi' => 'AIR SUDAH MENGALIR', 'petugas' => 'IRM'],
            ['tanggal_order' => '2026-03-09', 'nomor_pelanggan' => '1658-2030', 'nama' => 'ERVINA', 'alamat' => 'CIIBEUREUM', 'keluhan' => 'AIR TIDAK MENGALIR', 'realisasi' => 'AIR SUDAH MENGALIR', 'petugas' => 'IRM'],
            ['tanggal_order' => '2026-03-09', 'nomor_pelanggan' => '1648-1623', 'nama' => 'ABDURRACHMAN', 'alamat' => 'BODONG JENGKOL MUTIARA PASIR KUDA BLOK A6', 'keluhan' => 'AIR TIDAK MENGALIR', 'realisasi' => 'AIR SUDAH MENGALIR', 'petugas' => 'IRM'],
            ['tanggal_order' => '2026-03-11', 'nomor_pelanggan' => '1843-1597', 'nama' => 'ELI Y ISNAWATI', 'alamat' => 'JL KOTA BATU GG HAKIM NO 43', 'keluhan' => 'AIR TIDAK MENGALIR', 'realisasi' => 'SUDAH DI FLUSHING AIR SUDAH MENGALIR', 'petugas' => 'IRM'],
            ['tanggal_order' => '2026-03-14', 'nomor_pelanggan' => '1111-2115', 'nama' => 'MURNI TARIYAH 4', 'alamat' => 'JL CIKARET A JL KAPT YUSUF', 'keluhan' => 'AIR TIDAK MENGALIR', 'realisasi' => 'VALVE TERTUTUP AIR SUDAH MENGALIR', 'petugas' => 'IRM'],
            ['tanggal_order' => '2026-03-17', 'nomor_pelanggan' => '1044-1725', 'nama' => 'HANIFAH THALIB I', 'alamat' => 'CIKARET KOMP MINA BHAKTI GG PANGGUMBAHAN', 'keluhan' => 'AIR TIDAK MENGALIR', 'realisasi' => 'DAMPAK PENGATURAN PENGALIRAN AIR SUDAH MENGALIR', 'petugas' => 'IRM'],
            ['tanggal_order' => '2026-03-17', 'nomor_pelanggan' => '1064-1507', 'nama' => 'HIDING UDDIN', 'alamat' => 'JL CIKARET GG KOSASIH B NO 7', 'keluhan' => 'AIR TIDAK MENGALIR', 'realisasi' => 'DAMPAK PENGATURAN PENGALIRAN AIR SUDAH MENGALIR', 'petugas' => 'IRM'],
            ['tanggal_order' => '2026-03-19', 'nomor_pelanggan' => '1111-2186', 'nama' => 'MAYA APRIYANTI', 'alamat' => 'JL CIKARET A', 'keluhan' => 'AIR TIDAK MENGALIR', 'realisasi' => 'DAMPAK PENGATURAN PENGALIRAN AIR SUDAH MENGALIR', 'petugas' => 'IRM'],
            ['tanggal_order' => '2026-03-19', 'nomor_pelanggan' => '1881-1023', 'nama' => 'H UJANG SYAHMAN', 'alamat' => 'JL CIKARET B GG GACING', 'keluhan' => 'AIR TIDAK MENGALIR', 'realisasi' => 'DAMPAK PENGATURAN PENGALIRAN AIR SUDAH MENGALIR', 'petugas' => 'IRM'],
            ['tanggal_order' => '2026-03-19', 'nomor_pelanggan' => '1881-1150', 'nama' => 'WIDA NINGSIH/BENGKEL SPT', 'alamat' => 'JL CIKARET B GG KOSASIH B NO 79 B', 'keluhan' => 'AIR TIDAK MENGALIR', 'realisasi' => 'DAMPAK PENGATURAN PENGALIRAN AIR SUDAH MENGALIR', 'petugas' => 'IRM'],
            ['tanggal_order' => '2026-03-19', 'nomor_pelanggan' => '1881-1064', 'nama' => 'RUKMI SUGIANDI', 'alamat' => 'JL CIKARET B JL NURIM GG HANIWAN', 'keluhan' => 'AIR TIDAK MENGALIR', 'realisasi' => 'DAMPAK PENGATURAN PENGALIRAN AIR SUDAH MENGALIR', 'petugas' => 'IRM'],
            ['tanggal_order' => '2026-03-19', 'nomor_pelanggan' => '1881-2115', 'nama' => 'NURJAYA', 'alamat' => 'KOTA BATU JL H MANSUR DKT SUMBER AIR', 'keluhan' => 'AIR TIDAK MENGALIR', 'realisasi' => 'DAMPAK PENGATURAN PENGALIRAN AIR SUDAH MENGALIR', 'petugas' => 'IRM'],
            ['tanggal_order' => '2026-03-20', 'nomor_pelanggan' => '1881-1426', 'nama' => 'DETI DAMAYANTI', 'alamat' => 'JL CIKARET B GG NURIM', 'keluhan' => 'AIR TIDAK MENGALIR', 'realisasi' => 'DAMPAK PENGATURAN PENGALIRAN AIR SUDAH MENGALIR', 'petugas' => 'IRM'],
            ['tanggal_order' => '2026-03-20', 'nomor_pelanggan' => '1648-1629', 'nama' => 'PUSPA RIANA I', 'alamat' => 'BODONG JENGKOL JL JABARI', 'keluhan' => 'AIR TIDAK MENGALIR', 'realisasi' => 'SUDAH DI FLUSHING AIR SUDAH MENGALIR', 'petugas' => 'IRM'],
            ['tanggal_order' => '2026-03-20', 'nomor_pelanggan' => '1869-1128', 'nama' => 'RACHIDATY SETIAWAN', 'alamat' => 'JL JABARI RW 5 RT 4 D 10 BOJONG MENTENG', 'keluhan' => 'AIR TIDAK MENGALIR', 'realisasi' => 'DAMPAK PENGATURAN PENGALIRAN AIR SUDAH MENGALIR', 'petugas' => 'IRM'],
            ['tanggal_order' => '2026-03-20', 'nomor_pelanggan' => '1050-1088', 'nama' => 'HOTMAIDA NINGGOLAN I', 'alamat' => 'JL CIKARET GG EMAD GG HOMAY NO 25', 'keluhan' => 'AIR TIDAK MENGALIR', 'realisasi' => 'DAMPAK PENGATURAN PENGALIRAN AIR SUDAH MENGALIR', 'petugas' => 'IRM'],
            ['tanggal_order' => '2026-03-20', 'nomor_pelanggan' => '1650-1551', 'nama' => 'HARYONO', 'alamat' => 'JL CIKARET GG EMAD DUDUK JAWA', 'keluhan' => 'AIR TIDAK MENGALIR', 'realisasi' => 'DAMPAK PENGATURAN PENGALIRAN AIR SUDAH MENGALIR', 'petugas' => 'IRM'],
            ['tanggal_order' => '2026-03-20', 'nomor_pelanggan' => '1881-1716', 'nama' => 'ENI NURAENI', 'alamat' => 'JL CIKARET B BIGOGEL CI NURVIM', 'keluhan' => 'AIR TIDAK MENGALIR', 'realisasi' => 'DAMPAK PENGATURAN PENGALIRAN AIR SUDAH MENGALIR', 'petugas' => 'IRM'],
            ['tanggal_order' => '2026-03-20', 'nomor_pelanggan' => '1881-1456', 'nama' => 'YULIANTO', 'alamat' => 'JL CIKARET B GG GACING', 'keluhan' => 'AIR TIDAK MENGALIR', 'realisasi' => 'DAMPAK PENGATURAN PENGALIRAN AIR SUDAH MENGALIR', 'petugas' => 'IRM'],
            ['tanggal_order' => '2026-03-21', 'nomor_pelanggan' => '1855-1321', 'nama' => 'FREDDY MULYADI', 'alamat' => 'KOTA BATU JL H MANSUR DKT MATERIAL', 'keluhan' => 'AIR TIDAK MENGALIR', 'realisasi' => 'DAMPAK PENGATURAN PENGALIRAN AIR SUDAH MENGALIR', 'petugas' => 'IRM'],
            ['tanggal_order' => '2026-03-21', 'nomor_pelanggan' => '1111-2488', 'nama' => 'HUSAN HASAN 2', 'alamat' => 'JL CIKARET A GG KEASRIAN', 'keluhan' => 'AIR TIDAK MENGALIR', 'realisasi' => 'DAMPAK PENGATURAN PENGALIRAN AIR SUDAH MENGALIR', 'petugas' => 'IRM'],
            ['tanggal_order' => '2026-03-21', 'nomor_pelanggan' => '1881-1489', 'nama' => 'A EPUNG EPUNG', 'alamat' => 'JL CIKARET B JL NURIM GG GACING', 'keluhan' => 'AIR TIDAK MENGALIR', 'realisasi' => 'DAMPAK PENGATURAN PENGALIRAN AIR SUDAH MENGALIR', 'petugas' => 'IRM'],
            ['tanggal_order' => '2026-03-22', 'nomor_pelanggan' => '1655-1751', 'nama' => 'SITI NURLATIPAH', 'alamat' => 'CIIBEUREUM GG ISMAIL', 'keluhan' => 'AIR TIDAK MENGALIR', 'realisasi' => 'DAMPAK PENGATURAN VALVE DINAS', 'petugas' => 'IRM'],
            ['tanggal_order' => '2026-03-23', 'nomor_pelanggan' => '1111-2496', 'nama' => 'RIEKA PUSPIWATI', 'alamat' => 'JL CIKARET A GG SAKURA NO 42', 'keluhan' => 'AIR TIDAK MENGALIR', 'realisasi' => 'JAM PUNCAK PEMAKAIAN AIR SUDAH MENGALIR', 'petugas' => 'IRM'],
            ['tanggal_order' => '2026-03-23', 'nomor_pelanggan' => '1658-1248', 'nama' => 'NOVEL BAWAZIR I', 'alamat' => 'CIIBEUREUM JL JAMBU', 'keluhan' => 'AIR TIDAK MENGALIR', 'realisasi' => 'DAMPAK PENGATURAN VALVE DINAS', 'petugas' => 'IRM'],
            ['tanggal_order' => '2026-03-24', 'nomor_pelanggan' => '1658-1350', 'nama' => 'M SYAHROEL RIDWAN', 'alamat' => 'CIIBEUREUM JL JAMBU', 'keluhan' => 'AIR TIDAK MENGALIR', 'realisasi' => 'DAMPAK PENGATURAN VALVE DINAS', 'petugas' => 'IRM'],
            ['tanggal_order' => '2026-03-24', 'nomor_pelanggan' => '1855-1288', 'nama' => 'KARMILA', 'alamat' => 'KOTA BATU JL H MANSUR', 'keluhan' => 'AIR TIDAK MENGALIR', 'realisasi' => 'DAMPAK PENGATURAN VALVE DINAS', 'petugas' => 'IRM'],
            ['tanggal_order' => '2026-03-24', 'nomor_pelanggan' => '1658-1260', 'nama' => 'DA WIDIARTI', 'alamat' => 'CIIBEUREUM NO 32', 'keluhan' => 'AIR TIDAK MENGALIR', 'realisasi' => 'DAMPAK PENGATURAN PIPA DINAS', 'petugas' => 'IRM'],
            ['tanggal_order' => '2026-03-24', 'nomor_pelanggan' => '1855-1288', 'nama' => 'KARMILA', 'alamat' => 'KOTA BATU JL H MANSUR', 'keluhan' => 'AIR TIDAK MENGALIR', 'realisasi' => 'DAMPAK PENGATURAN PENGALIRAN AIR SUDAH MENGALIR', 'petugas' => 'IRM'],
            ['tanggal_order' => '2026-03-24', 'nomor_pelanggan' => '1855-1249', 'nama' => 'PIAN MUHAMAD MISBAH', 'alamat' => 'KOTA BATU JL H MANSUR', 'keluhan' => 'AIR TIDAK MENGALIR', 'realisasi' => 'DAMPAK PENGATURAN PENGALIRAN AIR SUDAH MENGALIR', 'petugas' => 'IRM'],
            ['tanggal_order' => '2026-03-24', 'nomor_pelanggan' => '1843-1892', 'nama' => 'SITI AL MISPAH', 'alamat' => 'JL KOTA BATU', 'keluhan' => 'AIR TIDAK MENGALIR', 'realisasi' => 'DAMPAK PENGATURAN PENGALIRAN AIR SUDAH MENGALIR', 'petugas' => 'IRM'],
        ];

        foreach ($data as $item) {
            Pengaliran::create($item);
        }

        $this->command->info('Data IRM Maret berhasil ditambahkan: ' . count($data) . ' records');
    }
}
