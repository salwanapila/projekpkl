<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Pengaliran;

class HOLDataMaretSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            ['tanggal_order' => '2026-03-03', 'nomor_pelanggan' => '2117-1042', 'nama' => 'SITI SAADAH', 'alamat' => 'KP KATULAMPA DLM', 'keluhan' => 'AIR TIDAK MENGALIR', 'realisasi' => 'GATE VALVE TERTUTUP AIR SUDAH MENGALIR', 'petugas' => 'HOL'],
            ['tanggal_order' => '2026-03-05', 'nomor_pelanggan' => '1706-1091', 'nama' => 'HJ SUKIATI', 'alamat' => 'KP TANGKIL JL DURELING NO 1', 'keluhan' => 'AIR TIDAK MENGALIR', 'realisasi' => 'GATE VALVE TERTUTUP AIR SUDAH MENGALIR', 'petugas' => 'HOL'],
            ['tanggal_order' => '2026-03-05', 'nomor_pelanggan' => '1430-1109', 'nama' => 'ABDURRAHMAN S.S/PASTEL MACI', 'alamat' => 'JL RAYA PAJAJARAN NO 20 E', 'keluhan' => 'AIR TIDAK MENGALIR', 'realisasi' => 'AIR SUDAH MENGALIR', 'petugas' => 'HOL'],
            ['tanggal_order' => '2026-03-05', 'nomor_pelanggan' => '1002-1208', 'nama' => 'VERA SETIANEGARA', 'alamat' => 'BABAKAN ASEM JL CIIBURIAL INDAH NO 33', 'keluhan' => 'AIR TIDAK MENGALIR', 'realisasi' => 'ANGLE VALVE DAN GATE VALVE TIDAK TERBUKA FULL AIR SUDAH MENGALIR', 'petugas' => 'HOL'],
            ['tanggal_order' => '2026-03-06', 'nomor_pelanggan' => '2115-1247', 'nama' => 'ZAINUL ABIDIN', 'alamat' => 'MUTIARA BOGOR RAYA KATULAMPA BLOK II NO 12', 'keluhan' => 'AIR TIDAK MENGALIR', 'realisasi' => 'AIR SUDAH MENGALIR', 'petugas' => 'HOL'],
            ['tanggal_order' => '2026-03-08', 'nomor_pelanggan' => '1153-1079', 'nama' => 'WENI OKNADENI', 'alamat' => 'JL JAMBU DPN SKI', 'keluhan' => 'AIR TIDAK MENGALIR', 'realisasi' => 'AIR SUDAH MENGALIR', 'petugas' => 'HOL'],
            ['tanggal_order' => '2026-03-10', 'nomor_pelanggan' => '1430-1047', 'nama' => 'HAFI ANSHER FRANSLAY', 'alamat' => 'JL RAYA PAJAJARAN KAV 120B', 'keluhan' => 'AIR TIDAK MENGALIR', 'realisasi' => 'SUDAH DI FLUSHING AIR SUDAH JERNIH', 'petugas' => 'HOL'],
            ['tanggal_order' => '2026-03-12', 'nomor_pelanggan' => '1203-1861', 'nama' => 'SHINTA MANGGADIDIOJO/KARAOKE', 'alamat' => 'JL PAKUAN', 'keluhan' => 'AIR TIDAK MENGALIR', 'realisasi' => 'GATE VALVE MACET AIR SUDAH MENGALIR', 'petugas' => 'HOL'],
            ['tanggal_order' => '2026-03-14', 'nomor_pelanggan' => '1002-1208', 'nama' => 'VERA SETIANEGARA', 'alamat' => 'BABAKAN ASEM JL CIIBURIAL INDAH NO 33', 'keluhan' => 'AIR TIDAK MENGALIR', 'realisasi' => 'GATE VALVE TERTUTUP AIR SUDAH MENGALIR', 'petugas' => 'HOL'],
            ['tanggal_order' => '2026-03-16', 'nomor_pelanggan' => '1695-1152', 'nama' => 'HJ MULIATI', 'alamat' => 'JL PAJAJARAN INDAH NO 05', 'keluhan' => 'AIR TIDAK MENGALIR', 'realisasi' => 'GATE VALVE TERTUTUP AIR SUDAH MENGALIR', 'petugas' => 'HOL'],
            ['tanggal_order' => '2026-03-16', 'nomor_pelanggan' => '1002-1208', 'nama' => 'VERA SETIANEGARA', 'alamat' => 'BABAKAN ASEM JL CIIBURIAL INDAH NO 33', 'keluhan' => 'AIR TIDAK MENGALIR', 'realisasi' => 'DAMPAK PERBAIKAN KEBOCORAN', 'petugas' => 'HOL'],
            ['tanggal_order' => '2026-03-20', 'nomor_pelanggan' => '1778-1242', 'nama' => 'YOSEPH WITANTO', 'alamat' => 'PERUMAHAN GRIYA KATULAMPA BLOK III NO 35', 'keluhan' => 'AIR TIDAK MENGALIR', 'realisasi' => 'VALVE TERTUTUP AIR SUDAH MENGALIR', 'petugas' => 'HOL'],
            ['tanggal_order' => '2026-03-21', 'nomor_pelanggan' => '1695-1018', 'nama' => 'PT PIONEER', 'alamat' => 'JL KINGKILABAN VILLA DUTA NO 8', 'keluhan' => 'AIR TIDAK MENGALIR', 'realisasi' => 'JAM PUNCAK PEMAKAIAN', 'petugas' => 'HOL'],
            ['tanggal_order' => '2026-03-21', 'nomor_pelanggan' => '1688-1034', 'nama' => 'SAGITA DESRIEF LASUT', 'alamat' => 'JL TUNJUNG BIRU VILLA DUTA NO 10', 'keluhan' => 'AIR TIDAK MENGALIR', 'realisasi' => 'JAM PUNCAK PEMAKAIAN', 'petugas' => 'HOL'],
            ['tanggal_order' => '2026-03-23', 'nomor_pelanggan' => '1382-1078', 'nama' => 'BENNY SANUSI', 'alamat' => 'GRIYA BOGOR RAYA GRIYA BGR RAYA 55/7', 'keluhan' => 'AIR TIDAK MENGALIR', 'realisasi' => 'AIR SUDAH MENGALIR', 'petugas' => 'HOL'],
            ['tanggal_order' => '2026-03-23', 'nomor_pelanggan' => '1430-1085', 'nama' => 'PT EKA BOGA INTI/HOKBEN', 'alamat' => 'JL RAYA PAJAJARAN NO 25', 'keluhan' => 'AIR TIDAK MENGALIR', 'realisasi' => 'AIR SUDAH MENGALIR', 'petugas' => 'HOL'],
            ['tanggal_order' => '2026-03-25', 'nomor_pelanggan' => '2235-1016', 'nama' => 'OKI CANDONOSWARA', 'alamat' => 'JL CIKONDANG', 'keluhan' => 'AIR TIDAK MENGALIR', 'realisasi' => 'JAM PUNCAK PEMAKAIAN', 'petugas' => 'HOL'],
            ['tanggal_order' => '2026-03-25', 'nomor_pelanggan' => '1695-1021', 'nama' => 'PT PIONEER', 'alamat' => 'JL KINGKILABAN VILLA DUTA NO 14', 'keluhan' => 'AIR TIDAK MENGALIR', 'realisasi' => 'AIR SUDAH MENGALIR', 'petugas' => 'HOL'],
            ['tanggal_order' => '2026-03-27', 'nomor_pelanggan' => '1430-1207', 'nama' => 'ANDI HARTONO', 'alamat' => 'JL RAYA PAJAJARAN C JL MASUK VILA DUTA', 'keluhan' => 'AIR TIDAK MENGALIR', 'realisasi' => 'AIR SUDAH MENGALIR', 'petugas' => 'HOL'],
            ['tanggal_order' => '2026-03-27', 'nomor_pelanggan' => '2115-1480', 'nama' => 'PRIHADI S SPI', 'alamat' => 'MUTIARA BOGOR RAYA KATULAMPA F6 NO 20', 'keluhan' => 'AIR TIDAK MENGALIR', 'realisasi' => 'AIR SUDAH MENGALIR', 'petugas' => 'HOL'],
            ['tanggal_order' => '2026-03-30', 'nomor_pelanggan' => '1755-1189', 'nama' => 'PT KENDAGA KENCANA INDAH', 'alamat' => 'PERUMAHAN EKA GRIHA BLOK I GG RGR RAYA 112A/12B', 'keluhan' => 'AIR TIDAK MENGALIR', 'realisasi' => 'AIR SUDAH MENGALIR', 'petugas' => 'HOL'],
            ['tanggal_order' => '2026-03-30', 'nomor_pelanggan' => '1002-1220', 'nama' => 'TEGUH SAPUTRA', 'alamat' => 'BABAKAN ASEM CIIBURIAL INDAH NO 23', 'keluhan' => 'AIR TIDAK MENGALIR', 'realisasi' => 'AIR SUDAH MENGALIR', 'petugas' => 'HOL'],
            ['tanggal_order' => '2026-03-31', 'nomor_pelanggan' => '1809-1045', 'nama' => 'NOVININDYA', 'alamat' => 'PERUM EKA GREHA BLOK B BLOK B 5-4', 'keluhan' => 'AIR TIDAK MENGALIR', 'realisasi' => 'SUDAH DI FLUSHING AIR SUDAH JERNIH', 'petugas' => 'HOL'],
        ];

        foreach ($data as $item) {
            Pengaliran::create($item);
        }

        $this->command->info('Data HOL Maret berhasil ditambahkan: ' . count($data) . ' records');
    }
}
