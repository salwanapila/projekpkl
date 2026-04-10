<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Pengaliran;

class DALDataFebruariSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            ['tanggal_order' => '2026-02-01', 'nomor_pelanggan' => '1546-1945', 'nama' => 'SAKI HERMANSYAH/ELITA', 'alamat' => 'JL ASHARI JAYA', 'keluhan' => 'AIR TIDAK MENGALIR', 'realisasi' => 'AIR SUDAH MENGALIR', 'petugas' => 'DAL'],
            ['tanggal_order' => '2026-02-04', 'nomor_pelanggan' => '1558-1125', 'nama' => 'ASIP', 'alamat' => 'PERUMAHAN INTAN PAKUAN VI NO 36', 'keluhan' => 'AIR TIDAK MENGALIR', 'realisasi' => 'DAMPAK POMPA CIPINANG GADING MATI', 'petugas' => 'DAL'],
            ['tanggal_order' => '2026-02-04', 'nomor_pelanggan' => '1558-1069', 'nama' => 'A SUSILAWATI', 'alamat' => 'PERUMAHAN INTAN PAKUAN VI NO 9', 'keluhan' => 'AIR TIDAK MENGALIR', 'realisasi' => 'DAMPAK POMPA INTAN PAKUAN MATI', 'petugas' => 'DAL'],
            ['tanggal_order' => '2026-02-05', 'nomor_pelanggan' => '2225-1034', 'nama' => 'MUSLIHAT', 'alamat' => 'KP LEBAK KUNGSRI', 'keluhan' => 'AIR TIDAK MENGALIR', 'realisasi' => 'AIR SUDAH MENGALIR STOP GATE VALVE TERTUTUP', 'petugas' => 'DAL'],
            ['tanggal_order' => '2026-02-05', 'nomor_pelanggan' => '1111-2178', 'nama' => 'HASANAH DARMAYANTI/IKI', 'alamat' => 'PERUMAHAN INTAN PAKUAN JL INTAN PAKUAN NO 32', 'keluhan' => 'AIR TIDAK MENGALIR', 'realisasi' => 'DAMPAK POMPA INTAN PAKUAN MATI', 'petugas' => 'DAL'],
            ['tanggal_order' => '2026-02-06', 'nomor_pelanggan' => '1754-1204', 'nama' => 'SUHAIMAT', 'alamat' => 'JL RAYA WANGUN', 'keluhan' => 'AIR TIDAK MENGALIR', 'realisasi' => 'DAMPAK BODOR AREA RANCAMAYA', 'petugas' => 'DAL'],
            ['tanggal_order' => '2026-02-06', 'nomor_pelanggan' => '1754-1145', 'nama' => 'ADANG SUPENA', 'alamat' => 'JL RAYA WANGUN Tengah GG KUDUS', 'keluhan' => 'AIR TIDAK MENGALIR', 'realisasi' => 'DAMPAK BODOR AREA RANCAMAYA', 'petugas' => 'DAL'],
            ['tanggal_order' => '2026-02-06', 'nomor_pelanggan' => '1755-1798', 'nama' => 'AEF SAEPUDIN', 'alamat' => 'JL RAYA WANGUN JL SINDANGSARI', 'keluhan' => 'AIR TIDAK MENGALIR', 'realisasi' => 'DAMPAK BODOR AREA RANCAMAYA', 'petugas' => 'DAL'],
            ['tanggal_order' => '2026-02-06', 'nomor_pelanggan' => '1755-2015', 'nama' => 'DODI SUDARNI', 'alamat' => 'JL RAYA WANGUN SDAMI MUARA PENDEUY', 'keluhan' => 'AIR TIDAK MENGALIR', 'realisasi' => 'DAMPAK BODOR AREA RANCAMAYA', 'petugas' => 'DAL'],
            ['tanggal_order' => '2026-02-06', 'nomor_pelanggan' => '1754-1595', 'nama' => 'YATI RUSLANTI', 'alamat' => 'JL RAYA WANGUN Tengah GG LIMEX', 'keluhan' => 'AIR TIDAK MENGALIR', 'realisasi' => 'DAMPAK BODOR AREA RANCAMAYA', 'petugas' => 'DAL'],
            ['tanggal_order' => '2026-02-06', 'nomor_pelanggan' => '1754-1388', 'nama' => 'NURLELAH', 'alamat' => 'JL RAYA WANGUN NO 38', 'keluhan' => 'AIR TIDAK MENGALIR', 'realisasi' => 'DAMPAK BODOR AREA RANCAMAYA', 'petugas' => 'DAL'],
            ['tanggal_order' => '2026-02-06', 'nomor_pelanggan' => '1754-1999', 'nama' => 'RODIAH', 'alamat' => 'JL RAYA WANGUN KP MUARA PENDEUY', 'keluhan' => 'AIR TIDAK MENGALIR', 'realisasi' => 'DAMPAK BODOR AREA RANCAMAYA', 'petugas' => 'DAL'],
            ['tanggal_order' => '2026-02-06', 'nomor_pelanggan' => '1754-1728', 'nama' => 'SRI ROMLAH SETIAWATI', 'alamat' => 'JL RAYA WANGUN WIRAKARYA LEBAKSARI', 'keluhan' => 'AIR TIDAK MENGALIR', 'realisasi' => 'DAMPAK BODOR PIPA 8', 'petugas' => 'DAL'],
            ['tanggal_order' => '2026-02-06', 'nomor_pelanggan' => '1754-2166', 'nama' => 'MADAMINAH BORIS', 'alamat' => 'JL RAYA WANGUN KPALARI', 'keluhan' => 'AIR TIDAK MENGALIR', 'realisasi' => 'DAMPAK PERBAIKAN KEBOCORAN PIPA ACP 400 mm', 'petugas' => 'DAL'],
            ['tanggal_order' => '2026-02-06', 'nomor_pelanggan' => '1754-2005', 'nama' => 'SITI ROHAYATI', 'alamat' => 'JL RAYA WANGUN KPALARI', 'keluhan' => 'AIR TIDAK MENGALIR', 'realisasi' => 'DAMPAK PERBAIKAN KEBOCORAN PIPA ACP 400 mm', 'petugas' => 'DAL'],
            ['tanggal_order' => '2026-02-06', 'nomor_pelanggan' => '1752-1156', 'nama' => 'KURNIAWAN', 'alamat' => 'JL RAYA CIAWI SUKABUMI KP GIRANGSARI', 'keluhan' => 'AIR TIDAK MENGALIR', 'realisasi' => 'DAMPAK PERBAIKAN KEBOCORAN PIPA ACP 400 mm', 'petugas' => 'DAL'],
            ['tanggal_order' => '2026-02-06', 'nomor_pelanggan' => '1752-1007', 'nama' => 'NY IYOS', 'alamat' => 'JL RAYA CIAWI SUKABUMI PRAPATAN GS H GOPUR', 'keluhan' => 'AIR TIDAK MENGALIR', 'realisasi' => 'DAMPAK PERBAIKAN KEBOCORAN PIPA ACP 400 mm', 'petugas' => 'DAL'],
            ['tanggal_order' => '2026-02-06', 'nomor_pelanggan' => '1755-1518', 'nama' => 'ARIE PRANATA', 'alamat' => 'JL RAYA WANGUN TOKO SEMBKO (DEPAN SUZUKI)', 'keluhan' => 'AIR TIDAK MENGALIR', 'realisasi' => 'DAMPAK PERBAIKAN KEBOCORAN', 'petugas' => 'DAL'],
            ['tanggal_order' => '2026-02-06', 'nomor_pelanggan' => '1855-1024', 'nama' => 'JENNY PERDANA (I)', 'alamat' => 'PERUMAHAN TERAS HIJAU BLOK A 1 NO 5A', 'keluhan' => 'AIR TIDAK MENGALIR', 'realisasi' => 'DAMPAK PERBAIKAN KEBOCORAN', 'petugas' => 'DAL'],
            ['tanggal_order' => '2026-02-07', 'nomor_pelanggan' => '1828-1025', 'nama' => 'IENY SRIYATI (II)', 'alamat' => 'PERUMAHAN TERAS HIJAU BLOK A 1 NO 25', 'keluhan' => 'AIR TIDAK MENGALIR', 'realisasi' => 'AIR SUDAH MENGALIR NORMAL', 'petugas' => 'DAL'],
            ['tanggal_order' => '2026-02-07', 'nomor_pelanggan' => '1754-1543', 'nama' => 'ABDUL MUFAKIR', 'alamat' => 'JL RAYA WANGUN GG SABILILAH', 'keluhan' => 'AIR TIDAK MENGALIR', 'realisasi' => 'JAM PUNCAK PEMAKAIAN', 'petugas' => 'DAL'],
            ['tanggal_order' => '2026-02-07', 'nomor_pelanggan' => '1547-1753', 'nama' => 'KUSDIAN TINI', 'alamat' => 'DESA SINDANG RASA KP MUARA', 'keluhan' => 'AIR TIDAK MENGALIR', 'realisasi' => 'DAMPAK KEBOCORAN', 'petugas' => 'DAL'],
            ['tanggal_order' => '2026-02-07', 'nomor_pelanggan' => '1547-2227', 'nama' => 'DESTI HANDAYANI', 'alamat' => 'KP MUARA TEGAL', 'keluhan' => 'AIR TIDAK MENGALIR', 'realisasi' => 'DAMPAK KEBOCORAN', 'petugas' => 'DAL'],
            ['tanggal_order' => '2026-02-09', 'nomor_pelanggan' => '1735-1457', 'nama' => 'ANTON KURNIAWAN III', 'alamat' => 'JL RAYA TAJUR NO 26', 'keluhan' => 'AIR TIDAK MENGALIR', 'realisasi' => 'DAMPAK PERBAIKAN KEBOCORAN PIPA ACP 400 mm', 'petugas' => 'DAL'],
            ['tanggal_order' => '2026-02-09', 'nomor_pelanggan' => '1760-1138', 'nama' => 'NASYWA', 'alamat' => 'WARUNG PALA KP ANJAR', 'keluhan' => 'AIR TIDAK MENGALIR', 'realisasi' => 'DAMPAK PERBAIKAN KEBOCORAN', 'petugas' => 'DAL'],
            ['tanggal_order' => '2026-02-09', 'nomor_pelanggan' => '1549-1196', 'nama' => 'RACHMAT', 'alamat' => 'JL RULTA GG KIRAY NO 20', 'keluhan' => 'AIR TIDAK MENGALIR', 'realisasi' => 'DAMPAK PERBAIKAN KEBOCORAN', 'petugas' => 'DAL'],
            ['tanggal_order' => '2026-02-09', 'nomor_pelanggan' => '9998-9855', 'nama' => 'DIKI', 'alamat' => 'JL MUARA NO 34', 'keluhan' => 'AIR TIDAK MENGALIR', 'realisasi' => 'DAMPAK PERBAIKAN KEBOCORAN', 'petugas' => 'DAL'],
            ['tanggal_order' => '2026-02-09', 'nomor_pelanggan' => '2036-1284', 'nama' => 'HARYANTO SUTAMAN', 'alamat' => 'KP PABUARAN HAJI LAWENIA BLOK B NO 5', 'keluhan' => 'AIR TIDAK MENGALIR', 'realisasi' => 'DAMPAK PERBAIKAN KEBOCORAN', 'petugas' => 'DAL'],
            ['tanggal_order' => '2026-02-10', 'nomor_pelanggan' => '1860-1050', 'nama' => 'SABRINA', 'alamat' => 'PERUM ALAM TAJUR RESIDEN BLOK C NO 3', 'keluhan' => 'AIR TIDAK MENGALIR', 'realisasi' => 'DAMPAK PERBAIKAN KEBOCORAN PIPA ACP 400 mm', 'petugas' => 'DAL'],
            ['tanggal_order' => '2026-02-10', 'nomor_pelanggan' => '1547-1175', 'nama' => 'FELIZABETH BADAL', 'alamat' => 'DESA SINDANG RASA KP MUARA TAJUR', 'keluhan' => 'AIR TIDAK MENGALIR', 'realisasi' => 'DAMPAK PERBAIKAN KEBOCORAN PIPA ACP 400 mm', 'petugas' => 'DAL'],
            ['tanggal_order' => '2026-02-10', 'nomor_pelanggan' => '1783-1208', 'nama' => 'H OMAN MANSUR', 'alamat' => 'KP MARGA BHAKTI', 'keluhan' => 'AIR TIDAK MENGALIR', 'realisasi' => 'DAMPAK PERBAIKAN KEBOCORAN PIPA ACP 400 mm', 'petugas' => 'DAL'],
            ['tanggal_order' => '2026-02-10', 'nomor_pelanggan' => '1760-1968', 'nama' => 'DEDE WAHYUDIN', 'alamat' => 'WARUNG PALA KP REGARSARI', 'keluhan' => 'AIR TIDAK MENGALIR', 'realisasi' => 'DAMPAK PERBAIKAN KEBOCORAN PIPA ACP 400 mm', 'petugas' => 'DAL'],
            ['tanggal_order' => '2026-02-10', 'nomor_pelanggan' => '2052-1255', 'nama' => 'MURNI HARTATIK', 'alamat' => 'KP MARGA BHAKTI GG SAPIH II NO 36', 'keluhan' => 'AIR TIDAK MENGALIR', 'realisasi' => 'DAMPAK PERBAIKAN KEBOCORAN PIPA PVC 16', 'petugas' => 'DAL'],
            ['tanggal_order' => '2026-02-10', 'nomor_pelanggan' => '1783-1267', 'nama' => 'ARRY SEPTIANDI', 'alamat' => 'KP MARGA BHAKTI GG GAPURA', 'keluhan' => 'AIR TIDAK MENGALIR', 'realisasi' => 'DAMPAK PERBAIKAN KEBOCORAN PIPA PVC 16', 'petugas' => 'DAL'],
            ['tanggal_order' => '2026-02-10', 'nomor_pelanggan' => '1783-1308', 'nama' => 'YUHANAH', 'alamat' => 'KP MARGA BHAKTI GG KLINIK ABU HUSADA', 'keluhan' => 'AIR TIDAK MENGALIR', 'realisasi' => 'DAMPAK PERBAIKAN KEBOCORAN PIPA PVC 16', 'petugas' => 'DAL'],
            ['tanggal_order' => '2026-02-10', 'nomor_pelanggan' => '1754-1893', 'nama' => 'PT IAKARTA INTILAND', 'alamat' => 'JL RAYA WANGUN RAMAYANA DEPT STORE', 'keluhan' => 'AIR TIDAK MENGALIR', 'realisasi' => 'DAMPAK PERBAIKAN KEBOCORAN PIPA PVC 16', 'petugas' => 'DAL'],
            ['tanggal_order' => '2026-02-10', 'nomor_pelanggan' => '1760-2414', 'nama' => 'SITI UMMU ATMAH', 'alamat' => 'WARUNG PALA KP HANGARA', 'keluhan' => 'AIR TIDAK MENGALIR', 'realisasi' => 'DAMPAK PERBAIKAN KEBOCORAN PIPA PVC 16', 'petugas' => 'DAL'],
            ['tanggal_order' => '2026-02-10', 'nomor_pelanggan' => '2103-1182', 'nama' => 'HULI', 'alamat' => 'KP IELBUK NANGKA D3 GENTENG', 'keluhan' => 'AIR TIDAK MENGALIR', 'realisasi' => 'DAMPAK PERBAIKAN KEBOCORAN PIPA PVC 16', 'petugas' => 'DAL'],
            ['tanggal_order' => '2026-02-10', 'nomor_pelanggan' => '1760-2385', 'nama' => 'CICIH SUKARSIH', 'alamat' => 'WARUNG PALA KP ANJAR', 'keluhan' => 'AIR TIDAK MENGALIR', 'realisasi' => 'DAMPAK PERBAIKAN KEBOCORAN PIPA PVC 16', 'petugas' => 'DAL'],
            ['tanggal_order' => '2026-02-10', 'nomor_pelanggan' => '1798-1057', 'nama' => 'GINO RESUKI', 'alamat' => 'KOMP KEHUTANAN TAJUR', 'keluhan' => 'AIR TIDAK MENGALIR', 'realisasi' => 'DAMPAK PERBAIKAN KEBOCORAN PIPA PVC 16', 'petugas' => 'DAL'],
            ['tanggal_order' => '2026-02-10', 'nomor_pelanggan' => '1546-1414', 'nama' => 'NURLANAH', 'alamat' => 'JL ASHARI JAYA KP INDUK SARI', 'keluhan' => 'AIR TIDAK MENGALIR', 'realisasi' => 'DAMPAK PERBAIKAN KEBOCORAN PIPA PVC 16', 'petugas' => 'DAL'],
        ];

        foreach ($data as $item) {
            Pengaliran::create($item);
        }

        $this->command->info('Data DAL Februari berhasil ditambahkan: ' . count($data) . ' records');
    }
}
