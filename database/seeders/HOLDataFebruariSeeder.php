<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Pengaliran;

class HOLDataFebruariSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            ['tanggal_order' => '2026-02-03', 'nomor_pelanggan' => '1509-1169', 'nama' => 'DOLY ABD GOFUR', 'alamat' => 'KOMP BARANANGSIANG I JL LAUUNG', 'keluhan' => 'AIR TIDAK MENGALIR', 'realisasi' => 'GATE VALVE RUSAK AIR SUDAH MENGALIR', 'petugas' => 'HOL'],
            ['tanggal_order' => '2026-02-03', 'nomor_pelanggan' => '1544-1096', 'nama' => 'PISAR PIR', 'alamat' => 'PAJAJARAN GARDEN BLOK A 6 NO 6', 'keluhan' => 'AIR TIDAK MENGALIR', 'realisasi' => 'INDIKASI TERSUMBAT DI POR BORAN', 'petugas' => 'HOL'],
            ['tanggal_order' => '2026-02-04', 'nomor_pelanggan' => '1881-1030', 'nama' => 'YULINAR', 'alamat' => 'JL DURIAN 1 - 33', 'keluhan' => 'AIR TIDAK MENGALIR', 'realisasi' => 'GATE VALVE TERTUTUP AIR SUDAH MENGALIR', 'petugas' => 'HOL'],
            ['tanggal_order' => '2026-02-04', 'nomor_pelanggan' => '2115-1913', 'nama' => 'RATNA WIULANDARI', 'alamat' => 'MUTIARA BOGOR RAYA KATULAMPA BLOK D 10 NO 60', 'keluhan' => 'AIR TIDAK MENGALIR', 'realisasi' => 'DAMPAK PERBAIKAN KEBOCORAN PIPA 16', 'petugas' => 'HOL'],
            ['tanggal_order' => '2026-02-06', 'nomor_pelanggan' => '1002-1085', 'nama' => 'NURISAH', 'alamat' => 'BABAKAN ASEM SPG NO 60 I', 'keluhan' => 'AIR TIDAK MENGALIR', 'realisasi' => 'DAMPAK PERBAIKAN KEBOCORAN PIPA 16', 'petugas' => 'HOL'],
            ['tanggal_order' => '2026-02-06', 'nomor_pelanggan' => '2207-1066', 'nama' => 'NOVIATURRAHMAN ULUM', 'alamat' => 'KP CIKEAS KATULAMPA', 'keluhan' => 'AIR TIDAK MENGALIR', 'realisasi' => 'DAMPAK PERBAIKAN KEBOCORAN PIPA 16', 'petugas' => 'HOL'],
            ['tanggal_order' => '2026-02-06', 'nomor_pelanggan' => '1203-1072', 'nama' => 'YUDHA KOMARA', 'alamat' => 'JL PAKUAN CHEULEUT RAYA NO 28', 'keluhan' => 'AIR TIDAK MENGALIR', 'realisasi' => 'DAMPAK PERBAIKAN KEBOCORAN PIPA 16', 'petugas' => 'HOL'],
            ['tanggal_order' => '2026-02-06', 'nomor_pelanggan' => '1593-1324', 'nama' => 'AJI MARYAN MALIK', 'alamat' => 'JL PAKUAN CHEULEUT RAYA IPO GG AMIL YASIN', 'keluhan' => 'AIR TIDAK MENGALIR', 'realisasi' => 'DAMPAK PERBAIKAN KEBOCORAN PIPA 16', 'petugas' => 'HOL'],
            ['tanggal_order' => '2026-02-06', 'nomor_pelanggan' => '1810-1008', 'nama' => 'NOY', 'alamat' => 'PERUM EKA GRAHA RUKO BLOK C BLOK C 2-5', 'keluhan' => 'AIR TIDAK MENGALIR', 'realisasi' => 'DAMPAK PERBAIKAN KEBOCORAN PIPA 16', 'petugas' => 'HOL'],
            ['tanggal_order' => '2026-02-07', 'nomor_pelanggan' => '1002-1219', 'nama' => 'RAHMA DEWI MEVVANNA', 'alamat' => 'BABAKAN ASEM', 'keluhan' => 'AIR TIDAK MENGALIR', 'realisasi' => 'DAMPAK PERBAIKAN KEBOCORAN PIPA 16', 'petugas' => 'HOL'],
            ['tanggal_order' => '2026-02-07', 'nomor_pelanggan' => '1203-1919', 'nama' => 'HARIS SUPRIATMAN', 'alamat' => 'JL PAKUAN CHEULEUT DLM GG MENTENG', 'keluhan' => 'AIR TIDAK MENGALIR', 'realisasi' => 'DAMPAK PERBAIKAN KEBOCORAN PIPA 16', 'petugas' => 'HOL'],
            ['tanggal_order' => '2026-02-07', 'nomor_pelanggan' => '1111-2070', 'nama' => 'MUSTOFA KAMAL', 'alamat' => 'JL CIKARET A GG EMAD', 'keluhan' => 'AIR TIDAK MENGALIR', 'realisasi' => 'DAMPAK PERBAIKAN KEBOCORAN PIPA 16', 'petugas' => 'HOL'],
            ['tanggal_order' => '2026-02-07', 'nomor_pelanggan' => '1409-1078', 'nama' => 'FARIDA ROHADI MS DRA', 'alamat' => 'JL PAJAJARAN INDAH NO 10', 'keluhan' => 'AIR TIDAK MENGALIR', 'realisasi' => 'DAMPAK PERBAIKAN KEBOCORAN PIPA 17', 'petugas' => 'HOL'],
            ['tanggal_order' => '2026-02-08', 'nomor_pelanggan' => '1410-1028', 'nama' => 'PALATAN SIPATUHANAN', 'alamat' => 'JL PAJAJARAN LOADER NO 2 A', 'keluhan' => 'AIR TIDAK MENGALIR', 'realisasi' => 'DAMPAK PERBAIKAN KEBOCORAN PIPA 16', 'petugas' => 'HOL'],
            ['tanggal_order' => '2026-02-08', 'nomor_pelanggan' => '1355-1166', 'nama' => 'DRA MOENADIROH', 'alamat' => 'JL BARANANGSIANG I KBN (BN KOMP LIPI NO 23 (CAFE KOPI)', 'keluhan' => 'AIR TIDAK MENGALIR', 'realisasi' => 'DAMPAK PERBAIKAN KEBOCORAN PIPA 16', 'petugas' => 'HOL'],
            ['tanggal_order' => '2026-02-08', 'nomor_pelanggan' => '1355-1003', 'nama' => 'DR BETH PAUL NAIOLA', 'alamat' => 'JL BARANANGSIANG KBN LIPI 102 (KOMP LIPI)', 'keluhan' => 'AIR TIDAK MENGALIR', 'realisasi' => 'DAMPAK PERBAIKAN KEBOCORAN PIPA 16', 'petugas' => 'HOL'],
            ['tanggal_order' => '2026-02-11', 'nomor_pelanggan' => '1567-1059', 'nama' => 'HJ TATIN SOPIAH', 'alamat' => 'JL BARANANGSIANG NO 18', 'keluhan' => 'AIR TIDAK MENGALIR', 'realisasi' => 'DAMPAK PERBAIKAN KEBOCORAN PIPA 17', 'petugas' => 'HOL'],
            ['tanggal_order' => '2026-02-11', 'nomor_pelanggan' => '1812-2105', 'nama' => 'H ABDUL SOMAD ABDULLAH 2', 'alamat' => 'JL BARUNG BANTING NO 37 BELAKANG SKI', 'keluhan' => 'AIR TIDAK MENGALIR', 'realisasi' => 'DAMPAK TERUSBAKAN AIR SUDAH MENGALIR', 'petugas' => 'HOL'],
            ['tanggal_order' => '2026-02-12', 'nomor_pelanggan' => '1755-1427', 'nama' => 'TONNY HERWANTO', 'alamat' => 'PERUMIKAN FKA GRIYA BLOK I BLOK I 9 NO 2 B', 'keluhan' => 'AIR TIDAK MENGALIR', 'realisasi' => 'GATE VALVE TERTUTUP AIR SUDAH MENGALIR', 'petugas' => 'HOL'],
            ['tanggal_order' => '2026-02-13', 'nomor_pelanggan' => '1509-1481', 'nama' => 'UCUP SUPRIYADI', 'alamat' => 'KOMP BARANANGSIANG II LAUUNG UJUNG', 'keluhan' => 'AIR TIDAK MENGALIR', 'realisasi' => 'SUDAH DI FLUSHING AIR SUDAH JERNIH', 'petugas' => 'HOL'],
            ['tanggal_order' => '2026-02-16', 'nomor_pelanggan' => '1393-1932', 'nama' => 'BENEDICTUS HARYANTO V', 'alamat' => 'JL BANTAR KEMANG BLK BLOK 7', 'keluhan' => 'AIR TIDAK MENGALIR', 'realisasi' => 'GATE VALVE TERTUTUP AIR SUDAH MENGALIR NORMAL', 'petugas' => 'HOL'],
            ['tanggal_order' => '2026-02-16', 'nomor_pelanggan' => '1507-1189', 'nama' => 'H ABDUL MOEIS', 'alamat' => 'JL PULO ARMIN PAJAJARAN NO 60 A', 'keluhan' => 'AIR TIDAK MENGALIR', 'realisasi' => 'AIR SUDAH MENGALIR', 'petugas' => 'HOL'],
            ['tanggal_order' => '2026-02-16', 'nomor_pelanggan' => '1409-1141', 'nama' => 'HELLY NAWAWI HALIM 1', 'alamat' => 'JL PAJAJARAN INDAH V NO 3A', 'keluhan' => 'AIR TIDAK MENGALIR', 'realisasi' => 'AIR SUDAH MENGALIR', 'petugas' => 'HOL'],
            ['tanggal_order' => '2026-02-20', 'nomor_pelanggan' => '1002-1208', 'nama' => 'VERA SITIANGGA', 'alamat' => 'BABAKAN ASEM JL CIIBINL INDAH NO 33', 'keluhan' => 'AIR TIDAK MENGALIR', 'realisasi' => 'GATE VALVE TERTUTUP AIR SUDAH MENGALIR', 'petugas' => 'HOL'],
            ['tanggal_order' => '2026-02-20', 'nomor_pelanggan' => '1409-1152', 'nama' => 'RISMANITA', 'alamat' => 'JL PAJAJARAN INDAH V DERPAN NO 17', 'keluhan' => 'AIR TIDAK MENGALIR', 'realisasi' => 'DAMPAK PERBAIKAN PIPA PVC 8', 'petugas' => 'HOL'],
            ['tanggal_order' => '2026-02-21', 'nomor_pelanggan' => '1355-1035', 'nama' => 'ENDANG SOBARAKA DR', 'alamat' => 'JL BABAKAN ASEM KOM LBN 18', 'keluhan' => 'AIR TIDAK MENGALIR', 'realisasi' => 'DAMPAK PERBAIKAN KEBOCORAN PIPA PVC 16', 'petugas' => 'HOL'],
            ['tanggal_order' => '2026-02-22', 'nomor_pelanggan' => '2115-1909', 'nama' => 'NURYANTI SUHANDIYATI', 'alamat' => 'MUTIARA BOGOR RAYA KATULAMPA BLOK D10 NO 40', 'keluhan' => 'AIR TIDAK MENGALIR', 'realisasi' => 'DAMPAK PERBAIKAN KEBOCORAN PIPA PVC 16', 'petugas' => 'HOL'],
            ['tanggal_order' => '2026-02-23', 'nomor_pelanggan' => '1510-1008', 'nama' => 'B H TAMPUBOLON IR', 'alamat' => 'KOMP BARANANGSIANG II JL INTAN NO 4', 'keluhan' => 'AIR TIDAK MENGALIR', 'realisasi' => 'DAMPAK PERBAIKAN PIPA PVC 8', 'petugas' => 'HOL'],
            ['tanggal_order' => '2026-02-28', 'nomor_pelanggan' => '1808-1016', 'nama' => 'M SETIYAWATI HW', 'alamat' => 'PERUM EKA GRAHA BLOK A III NO 8', 'keluhan' => 'AIR TIDAK MENGALIR', 'realisasi' => 'INDIKASI TERSUMBAT DI POR BORAN', 'petugas' => 'HOL'],
        ];

        foreach ($data as $item) {
            Pengaliran::create($item);
        }

        $this->command->info('Data HOL Februari berhasil ditambahkan: ' . count($data) . ' records');
    }
}
