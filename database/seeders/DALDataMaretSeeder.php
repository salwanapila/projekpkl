<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Pengaliran;

class DALDataMaretSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            ['tanggal_order' => '2026-03-02', 'nomor_pelanggan' => '1200-1264', 'nama' => 'PT INTI KARYAJAYA', 'alamat' => 'JL PAJAJARAN SUKASARI SAMPING WIHARA', 'keluhan' => 'AIR TIDAK MENGALIR', 'realisasi' => 'INDIKASI BOCOR', 'petugas' => 'DAL'],
            ['tanggal_order' => '2026-03-02', 'nomor_pelanggan' => '1206-1067', 'nama' => 'RAMA DWIWIANTO', 'alamat' => 'BOGOR ESTATE RANCAMAYA GRI NO 27', 'keluhan' => 'AIR TIDAK MENGALIR', 'realisasi' => 'AIR SUDAH MENGALIR VIA TLP', 'petugas' => 'DAL'],
            ['tanggal_order' => '2026-03-02', 'nomor_pelanggan' => '2182-1061', 'nama' => 'PT KEBUN BAMBU JAKARTA', 'alamat' => 'GREEN BAMBOO TERRACE BLOK A16', 'keluhan' => 'AIR TIDAK MENGALIR', 'realisasi' => 'AIR SUDAH NORMAL KEMBALI', 'petugas' => 'DAL'],
            ['tanggal_order' => '2026-03-03', 'nomor_pelanggan' => '2182-1064', 'nama' => 'SULIASTUTI', 'alamat' => 'GREEN BAMBOO TERRACE BLOK B5 C3 AKANE', 'keluhan' => 'AIR TIDAK MENGALIR', 'realisasi' => 'AIR SUDAH MENGALIR', 'petugas' => 'DAL'],
            ['tanggal_order' => '2026-03-03', 'nomor_pelanggan' => '1480-1107', 'nama' => 'ABDURRAHMAN SR', 'alamat' => 'JL RAYA PAJAJARAN NO 20 F', 'keluhan' => 'AIR TIDAK MENGALIR', 'realisasi' => 'AIR SUDAH MENGALIR', 'petugas' => 'DAL'],
            ['tanggal_order' => '2026-03-04', 'nomor_pelanggan' => '1531-1150', 'nama' => 'HENDRA ABDUL JALIL', 'alamat' => 'DESA GENTING GUNUNG GADUNG GG II', 'keluhan' => 'AIR TIDAK MENGALIR', 'realisasi' => 'AIR SUDAH MENGALIR', 'petugas' => 'DAL'],
            ['tanggal_order' => '2026-03-05', 'nomor_pelanggan' => '2056-1021', 'nama' => 'MUAMAR SANUSI', 'alamat' => 'JL RAYA SUKABUMI WARUNG NANGKA', 'keluhan' => 'AIR TIDAK MENGALIR', 'realisasi' => 'AIR SUDAH MENGALIR', 'petugas' => 'DAL'],
            ['tanggal_order' => '2026-03-07', 'nomor_pelanggan' => '1765-1054', 'nama' => 'MAKMUR WIJAYA', 'alamat' => 'KP BANTAR PEUTEUY TAJUR TANGAN TANUWIJAYA 32', 'keluhan' => 'AIR TIDAK MENGALIR', 'realisasi' => 'SUDAH DI FLUSHING AIR SUDAH JERNIH', 'petugas' => 'DAL'],
            ['tanggal_order' => '2026-03-08', 'nomor_pelanggan' => '1753-1240', 'nama' => 'HJ SITI MARYAMAH AMINAH', 'alamat' => 'JL RAYA SUKABUMI WARUNG NANGKA', 'keluhan' => 'AIR TIDAK MENGALIR', 'realisasi' => 'AIR SUDAH MENGALIR', 'petugas' => 'DAL'],
            ['tanggal_order' => '2026-03-11', 'nomor_pelanggan' => '2082-1374', 'nama' => 'BRENDON SAIFINDRO', 'alamat' => 'ROYAL TAJUR RESIDENCE AYEBURUNG NO 5', 'keluhan' => 'AIR TIDAK MENGALIR', 'realisasi' => 'DAMPAK FLUSHING AIR SUDAH MENGALIR', 'petugas' => 'DAL'],
            ['tanggal_order' => '2026-03-11', 'nomor_pelanggan' => '1438-1014', 'nama' => 'ZULFIKAR', 'alamat' => 'JL SUKASARI UJUNG NO 7 A', 'keluhan' => 'AIR TIDAK MENGALIR', 'realisasi' => 'AIR SUDAH MENGALIR', 'petugas' => 'DAL'],
            ['tanggal_order' => '2026-03-13', 'nomor_pelanggan' => '1765-1183', 'nama' => 'R CUCU SUMINAR', 'alamat' => 'KP BANTAR PEUTEUY TAJUR GG MASJID', 'keluhan' => 'AIR TIDAK MENGALIR', 'realisasi' => 'BALL VALVE DINAS TERTUTUP AIR SUDAH MENGALIR', 'petugas' => 'DAL'],
            ['tanggal_order' => '2026-03-13', 'nomor_pelanggan' => '1540-1501', 'nama' => 'IMAM KAMALUDIN', 'alamat' => 'JL ASHARI JAYA AGUS TAJUR LEBAK SARI', 'keluhan' => 'AIR TIDAK MENGALIR', 'realisasi' => 'AIR SUDAH MENGALIR', 'petugas' => 'DAL'],
            ['tanggal_order' => '2026-03-14', 'nomor_pelanggan' => '1542-1404', 'nama' => 'MUSAN HIDAYAT SH', 'alamat' => 'ROYAL TAJUR RESIDENCE CLUSTER KUBUR V NO 8', 'keluhan' => 'AIR TIDAK MENGALIR', 'realisasi' => 'DAMPAK PEMADAMAN POMPA CIPINANG GADING MATI', 'petugas' => 'DAL'],
            ['tanggal_order' => '2026-03-16', 'nomor_pelanggan' => '1760-1786', 'nama' => 'PANTER TAMIDI ROJON', 'alamat' => 'WARUNG PALA NO 73 (IBU BONBON)', 'keluhan' => 'AIR TIDAK MENGALIR', 'realisasi' => 'AIR SUDAH MENGALIR', 'petugas' => 'DAL'],
            ['tanggal_order' => '2026-03-16', 'nomor_pelanggan' => '1200-1272', 'nama' => 'PT INTI KARYAJAYA', 'alamat' => 'JL PAJAJARAN SUKASARI SAMPING WIHARA', 'keluhan' => 'AIR TIDAK MENGALIR', 'realisasi' => 'AIR SUDAH MENGALIR', 'petugas' => 'DAL'],
            ['tanggal_order' => '2026-03-17', 'nomor_pelanggan' => '1375-1139', 'nama' => 'KUAT', 'alamat' => 'ASRAMA PASKHAS TNI AU NO 191/66', 'keluhan' => 'AIR TIDAK MENGALIR', 'realisasi' => 'AIR SUDAH MENGALIR', 'petugas' => 'DAL'],
            ['tanggal_order' => '2026-03-18', 'nomor_pelanggan' => '1709-1310', 'nama' => 'EIMAN SULAEMAN', 'alamat' => 'GG BABADAK TAJUR KP MUARA', 'keluhan' => 'AIR TIDAK MENGALIR', 'realisasi' => 'AIR SUDAH MENGALIR', 'petugas' => 'DAL'],
            ['tanggal_order' => '2026-03-20', 'nomor_pelanggan' => '1765-1105', 'nama' => 'TITI SUGIATI', 'alamat' => 'GG BABADAK TAJUR KP MUARA', 'keluhan' => 'AIR TIDAK MENGALIR', 'realisasi' => 'DAMPAK POMPA CIPINANG GADING MATI AIR SUDAH MENGALIR', 'petugas' => 'DAL'],
            ['tanggal_order' => '2026-03-21', 'nomor_pelanggan' => '1207-1308', 'nama' => 'RUSMEDI', 'alamat' => 'GG BABADAK TAJUR KP MUARA', 'keluhan' => 'AIR TIDAK MENGALIR', 'realisasi' => 'AIR SUDAH MENGALIR', 'petugas' => 'DAL'],
            ['tanggal_order' => '2026-03-21', 'nomor_pelanggan' => '1760-2106', 'nama' => 'NUNUNG NURAENI', 'alamat' => 'WARUNG PALA KP ANJAR', 'keluhan' => 'AIR TIDAK MENGALIR', 'realisasi' => 'AIR SUDAH MENGALIR', 'petugas' => 'DAL'],
            ['tanggal_order' => '2026-03-22', 'nomor_pelanggan' => '1754-1545', 'nama' => 'DENI MARDIANI', 'alamat' => 'JL RAYA WANGUN GG SABILILAH', 'keluhan' => 'AIR TIDAK MENGALIR', 'realisasi' => 'GATE VALVE TERTUTUP AIR SUDAH MENGALIR', 'petugas' => 'DAL'],
            ['tanggal_order' => '2026-03-23', 'nomor_pelanggan' => '1887-1024', 'nama' => 'IR IGNATIUS TALLULEMBANG', 'alamat' => 'PERUM MONTECARLO TARUMANEGARA RAYA 29', 'keluhan' => 'AIR TIDAK MENGALIR', 'realisasi' => 'DAMPAK POMPA INTAN PAKUAN MATI AIR SUDAH MENGALIR', 'petugas' => 'DAL'],
            ['tanggal_order' => '2026-03-23', 'nomor_pelanggan' => '1306-1179', 'nama' => 'DONI KURNIANTA', 'alamat' => 'PERUMAHAN INTAN PAKUAN JL NO 7', 'keluhan' => 'AIR TIDAK MENGALIR', 'realisasi' => 'DAMPAK POMPA INTAN PAKUAN MATI AIR SUDAH MENGALIR', 'petugas' => 'DAL'],
            ['tanggal_order' => '2026-03-24', 'nomor_pelanggan' => '2061-1264', 'nama' => 'IKA KARTIKA', 'alamat' => 'KP BOJONG PESANTREN', 'keluhan' => 'AIR TIDAK MENGALIR', 'realisasi' => 'JAM PUNCAK PEMAKAIAN AIR SUDAH MENGALIR', 'petugas' => 'DAL'],
            ['tanggal_order' => '2026-03-24', 'nomor_pelanggan' => '1792-1268', 'nama' => 'REGI SUHARJONO', 'alamat' => 'PERUMAHAN UNITEX JL MAWARI C2 NO 3', 'keluhan' => 'AIR TIDAK MENGALIR', 'realisasi' => 'AIR SUDAH MENGALIR', 'petugas' => 'DAL'],
            ['tanggal_order' => '2026-03-24', 'nomor_pelanggan' => '1792-1255', 'nama' => 'KOBAS', 'alamat' => 'PERUMAHAN UNITEX JL MAWARI 5/A 6 NO 12', 'keluhan' => 'AIR TIDAK MENGALIR', 'realisasi' => 'AIR SUDAH MENGALIR', 'petugas' => 'DAL'],
            ['tanggal_order' => '2026-03-24', 'nomor_pelanggan' => '1792-1272', 'nama' => 'SUHARTO BILAL', 'alamat' => 'PERUMAHAN UNITEX JL MAWARI 1 C NO 13', 'keluhan' => 'AIR TIDAK MENGALIR', 'realisasi' => 'AIR SUDAH MENGALIR', 'petugas' => 'DAL'],
            ['tanggal_order' => '2026-03-26', 'nomor_pelanggan' => '1794-2051', 'nama' => 'SITI MUJIATI', 'alamat' => 'JL RAYA WANGUN', 'keluhan' => 'AIR TIDAK MENGALIR', 'realisasi' => 'DAMPAK POMPA MATI AIR SUDAH MENGALIR', 'petugas' => 'DAL'],
            ['tanggal_order' => '2026-03-26', 'nomor_pelanggan' => '2026-1587', 'nama' => 'SUTIYO KISWARA PUTRA R', 'alamat' => 'PERUM PAKUAN HILL RAVENIA BLOK INO 16', 'keluhan' => 'AIR TIDAK MENGALIR', 'realisasi' => 'DAMPAK PEMASANGAN PRV DEKENG AIR SUDAH MENGALIR', 'petugas' => 'DAL'],
            ['tanggal_order' => '2026-03-26', 'nomor_pelanggan' => '2028-1273', 'nama' => 'LISA AGUSTIANA SH', 'alamat' => 'PERUM PAKUAN HILL RAVENIA BLOK E NO 17', 'keluhan' => 'AIR TIDAK MENGALIR', 'realisasi' => 'DAMPAK PEMASANGAN PRV DEKENG AIR SUDAH MENGALIR', 'petugas' => 'DAL'],
            ['tanggal_order' => '2026-03-26', 'nomor_pelanggan' => '2028-1480', 'nama' => 'DARWIS', 'alamat' => 'PERUM PAKUAN HILL BISMA RKIA BLOK F NO 6', 'keluhan' => 'AIR TIDAK MENGALIR', 'realisasi' => 'DAMPAK PEMASANGAN PRV DEKENG AIR SUDAH MENGALIR', 'petugas' => 'DAL'],
            ['tanggal_order' => '2026-03-26', 'nomor_pelanggan' => '2028-1498', 'nama' => 'DARMAWI BUDIMAN', 'alamat' => 'PERUM PAKUAN HILL CLUSTER BLOK PKO 2', 'keluhan' => 'AIR TIDAK MENGALIR', 'realisasi' => 'DAMPAK PEMASANGAN PRV DEKENG AIR SUDAH MENGALIR', 'petugas' => 'DAL'],
            ['tanggal_order' => '2026-03-26', 'nomor_pelanggan' => '2020-1365', 'nama' => 'ROS SATRIAWI BISMARCKIA', 'alamat' => 'PERUM PAKUAN HILL CLUSTER BISMARKIA', 'keluhan' => 'AIR TIDAK MENGALIR', 'realisasi' => 'AIR SUDAH MENGALIR', 'petugas' => 'DAL'],
            ['tanggal_order' => '2026-03-28', 'nomor_pelanggan' => '1598-1125', 'nama' => 'ASEP', 'alamat' => 'PERUMAHAN INTAN PAKUAN V NO 26', 'keluhan' => 'AIR TIDAK MENGALIR', 'realisasi' => 'AIR SUDAH MENGALIR', 'petugas' => 'DAL'],
            ['tanggal_order' => '2026-03-28', 'nomor_pelanggan' => '1598-1129', 'nama' => 'BUDI SURYATINA', 'alamat' => 'PERUMAHAN INTAN PAKUAN XII NO 7', 'keluhan' => 'AIR TIDAK MENGALIR', 'realisasi' => 'AIR SUDAH MENGALIR', 'petugas' => 'DAL'],
            ['tanggal_order' => '2026-03-28', 'nomor_pelanggan' => '1200-1284', 'nama' => 'PT INTI KARYAJAYA', 'alamat' => 'JL PAJAJARAN SUKASARI NO 1 YS', 'keluhan' => 'AIR TIDAK MENGALIR', 'realisasi' => 'AIR SUDAH MENGALIR', 'petugas' => 'DAL'],
            ['tanggal_order' => '2026-03-28', 'nomor_pelanggan' => '1200-1264', 'nama' => 'RAMA DWIWIANTO', 'alamat' => 'JL PAJAJARAN SUKASARI NO 1 YS', 'keluhan' => 'AIR TIDAK MENGALIR', 'realisasi' => 'AIR SUDAH MENGALIR', 'petugas' => 'DAL'],
            ['tanggal_order' => '2026-03-28', 'nomor_pelanggan' => '1736-1215', 'nama' => 'UMI GOAT KAWIN', 'alamat' => 'CIPAKU KP CIMANENGAH NO 8', 'keluhan' => 'AIR TIDAK MENGALIR', 'realisasi' => 'AIR SUDAH MENGALIR', 'petugas' => 'DAL'],
            ['tanggal_order' => '2026-03-28', 'nomor_pelanggan' => '1738-1149', 'nama' => 'ANDI LUSNAWATI LIGATOS', 'alamat' => 'CIPAKU KP CIMANENGAH', 'keluhan' => 'AIR TIDAK MENGALIR', 'realisasi' => 'AIR SUDAH MENGALIR', 'petugas' => 'DAL'],
            ['tanggal_order' => '2026-03-28', 'nomor_pelanggan' => '2028-1259', 'nama' => 'DIAN IUNASTI LUSTYORINI', 'alamat' => 'PERUM PAKUAN HILL RAVENIA BLOK C NO 21', 'keluhan' => 'AIR TIDAK MENGALIR', 'realisasi' => 'KERUSAKAN DI MESIN POMPA AIR SUDAH MENGALIR', 'petugas' => 'DAL'],
            ['tanggal_order' => '2026-03-31', 'nomor_pelanggan' => '1562-1185', 'nama' => 'GUNTORO 2', 'alamat' => 'KP CIPAKU BABAKAN ANYAR SKIP', 'keluhan' => 'AIR TIDAK MENGALIR', 'realisasi' => 'AIR SUDAH MENGALIR', 'petugas' => 'DAL'],
        ];

        foreach ($data as $item) {
            Pengaliran::create($item);
        }

        $this->command->info('Data DAL Maret berhasil ditambahkan: ' . count($data) . ' records');
    }
}
