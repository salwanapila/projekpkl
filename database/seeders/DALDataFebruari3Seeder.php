<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Pengaliran;

class DALDataFebruari3Seeder extends Seeder
{
    public function run(): void
    {
        $data = [
            ['tanggal_order' => '2026-02-16', 'nomor_pelanggan' => '1754-1798', 'nama' => 'AEF SAEPUDIN', 'alamat' => 'JL RAYA WANGUN KP SINDANGSARI', 'keluhan' => 'AIR TIDAK MENGALIR', 'realisasi' => 'AIR SUDAH MENGALIR', 'petugas' => 'DAL'],
            ['tanggal_order' => '2026-02-16', 'nomor_pelanggan' => '1547-1777', 'nama' => 'AHMAD MURIS', 'alamat' => 'DESA SINDANG RASA KP MUARA', 'keluhan' => 'AIR TIDAK MENGALIR', 'realisasi' => 'AIR SUDAH MENGALIR', 'petugas' => 'DAL'],
            ['tanggal_order' => '2026-02-16', 'nomor_pelanggan' => '1540-1448', 'nama' => 'NOVI RISWATI', 'alamat' => 'JL ASHARI JAYA KP SINAGALIH', 'keluhan' => 'AIR TIDAK MENGALIR', 'realisasi' => 'AIR SUDAH MENGALIR', 'petugas' => 'DAL'],
            ['tanggal_order' => '2026-02-16', 'nomor_pelanggan' => '1546-1427', 'nama' => 'NOVI SARTIKA', 'alamat' => 'JL ASHARI JAYA GG SUKAJADI AGUSTUS TAYLOR', 'keluhan' => 'AIR TIDAK MENGALIR', 'realisasi' => 'AIR SUDAH MENGALIR', 'petugas' => 'DAL'],
            ['tanggal_order' => '2026-02-16', 'nomor_pelanggan' => '1546-1445', 'nama' => 'YAYA SUMANTA', 'alamat' => 'JL ASHARI JAYA GG AGUS TAYLOR', 'keluhan' => 'AIR TIDAK MENGALIR', 'realisasi' => 'AIR SUDAH MENGALIR', 'petugas' => 'DAL'],
            ['tanggal_order' => '2026-02-16', 'nomor_pelanggan' => '1546-1425', 'nama' => 'DIAN HANDAYANI', 'alamat' => 'JL ASHARI JAYA KP SINAGALIH NO 27', 'keluhan' => 'AIR TIDAK MENGALIR', 'realisasi' => 'AIR SUDAH MENGALIR', 'petugas' => 'DAL'],
            ['tanggal_order' => '2026-02-16', 'nomor_pelanggan' => '1754-1893', 'nama' => 'PT JAKARTA INTILAND', 'alamat' => 'JL RAYA WANGUN RAMAYANA', 'keluhan' => 'AIR TIDAK MENGALIR', 'realisasi' => 'AIR SUDAH MENGALIR', 'petugas' => 'DAL'],
            ['tanggal_order' => '2026-02-17', 'nomor_pelanggan' => '1754-1355', 'nama' => 'AGUS HENDRAWAN', 'alamat' => 'JL RULTA KP BABADAK INDAH', 'keluhan' => 'AIR TIDAK MENGALIR', 'realisasi' => 'AIR SUDAH MENGALIR', 'petugas' => 'DAL'],
            ['tanggal_order' => '2026-02-17', 'nomor_pelanggan' => '1792-1360', 'nama' => 'HJ NUR INTAN SAFITRI SE', 'alamat' => 'PERUMAHAN UNITEX JL MAWAR III NO 9', 'keluhan' => 'AIR TIDAK MENGALIR', 'realisasi' => 'AIR SUDAH MENGALIR', 'petugas' => 'DAL'],
            ['tanggal_order' => '2026-02-17', 'nomor_pelanggan' => '1760-1826', 'nama' => 'HJ MARLINA', 'alamat' => 'GG BABADAK TAJUR KP MUARA', 'keluhan' => 'AIR TIDAK MENGALIR', 'realisasi' => 'DAMPAK PERBAIKAN KEBOCORAN PIPA PVC 16', 'petugas' => 'DAL'],
            ['tanggal_order' => '2026-02-17', 'nomor_pelanggan' => '1754-1910', 'nama' => 'SIDI PURNAMA', 'alamat' => 'JL RAYA WANGUN GG LIMAS', 'keluhan' => 'AIR TIDAK MENGALIR', 'realisasi' => 'AIR SUDAH MENGALIR', 'petugas' => 'DAL'],
            ['tanggal_order' => '2026-02-17', 'nomor_pelanggan' => '1546-1394', 'nama' => 'HJ ASIH JAYA', 'alamat' => 'JL ASHARI JAYA KP INDUK SARI', 'keluhan' => 'AIR TIDAK MENGALIR', 'realisasi' => 'DAMPAK POMPA CIPINANG GADING MATI', 'petugas' => 'DAL'],
            ['tanggal_order' => '2026-02-17', 'nomor_pelanggan' => '2182-1014', 'nama' => 'NOVA BRAHMANYA', 'alamat' => 'GREEN BAMBOO TERRACE BLOK F NO 2', 'keluhan' => 'AIR TIDAK MENGALIR', 'realisasi' => 'TEKANAN AIR SUDAH NORMAL', 'petugas' => 'DAL'],
            ['tanggal_order' => '2026-02-17', 'nomor_pelanggan' => '1767-1093', 'nama' => 'NENENG', 'alamat' => 'GS WIRA UTAMA MOTOR KP TAJUR', 'keluhan' => 'AIR TIDAK MENGALIR', 'realisasi' => 'DAMPAK PERBAIKAN KEBOCORAN PIPA PVC 16', 'petugas' => 'DAL'],
            ['tanggal_order' => '2026-02-17', 'nomor_pelanggan' => '1767-1305', 'nama' => 'HENI', 'alamat' => 'PERUMAHAN UNITEX JL MAWAR 7 C1 NO 8', 'keluhan' => 'AIR TIDAK MENGALIR', 'realisasi' => 'AIR SUDAH MENGALIR', 'petugas' => 'DAL'],
            ['tanggal_order' => '2026-02-18', 'nomor_pelanggan' => '1762-1170', 'nama' => 'HEKEL', 'alamat' => 'JL SUKAJAYA TAJUR III', 'keluhan' => 'AIR TIDAK MENGALIR', 'realisasi' => 'AIR SUDAH MENGALIR', 'petugas' => 'DAL'],
            ['tanggal_order' => '2026-02-18', 'nomor_pelanggan' => '1759-1491', 'nama' => 'TAUFIK HIDAYAT', 'alamat' => 'KOMP KEHUTANAN TAJUR LAP UNITEX', 'keluhan' => 'AIR TIDAK MENGALIR', 'realisasi' => 'AIR SUDAH MENGALIR DAMPAK POMPA DIAMATKAN LEVEL RENDAH', 'petugas' => 'DAL'],
            ['tanggal_order' => '2026-02-18', 'nomor_pelanggan' => '1763-1170', 'nama' => 'M IQBAL NURMAULANA', 'alamat' => 'JL SUKAJAYA TAJUR III', 'keluhan' => 'AIR TIDAK MENGALIR', 'realisasi' => 'AIR SUDAH MENGALIR DAMPAK POMPA DIAMATKAN LEVEL RENDAH', 'petugas' => 'DAL'],
            ['tanggal_order' => '2026-02-18', 'nomor_pelanggan' => '1547-1717', 'nama' => 'AHMAD MURIS', 'alamat' => 'DESA SINDANG RASA KP MUARA', 'keluhan' => 'AIR TIDAK MENGALIR', 'realisasi' => 'AIR SUDAH MENGALIR', 'petugas' => 'DAL'],
            ['tanggal_order' => '2026-02-18', 'nomor_pelanggan' => '1547-1217', 'nama' => 'RONALD ANDI SAPARUL 08', 'alamat' => 'DESA SINDANG RASA KONTRAKAN MAWAR 8', 'keluhan' => 'AIR TIDAK MENGALIR', 'realisasi' => 'AIR SUDAH MENGALIR', 'petugas' => 'DAL'],
            ['tanggal_order' => '2026-02-18', 'nomor_pelanggan' => '1547-1389', 'nama' => 'SOTYAN HADI WIJAYA SE', 'alamat' => 'DESA SINDANG RASA KP MUARA BABADAK', 'keluhan' => 'AIR TIDAK MENGALIR', 'realisasi' => 'AIR SUDAH MENGALIR', 'petugas' => 'DAL'],
            ['tanggal_order' => '2026-02-18', 'nomor_pelanggan' => '1549-1162', 'nama' => 'IS ITA ISTAAT', 'alamat' => 'JL RULTA', 'keluhan' => 'AIR TIDAK MENGALIR', 'realisasi' => 'AIR SUDAH MENGALIR', 'petugas' => 'DAL'],
            ['tanggal_order' => '2026-02-18', 'nomor_pelanggan' => '1762-1278', 'nama' => 'CHRIS RUDI ARPATRIA', 'alamat' => 'PERUMAHAN UNITEX MELATI 2 BLOK B3-10', 'keluhan' => 'AIR TIDAK MENGALIR', 'realisasi' => 'AIR SUDAH MENGALIR DAMPAK POMPA', 'petugas' => 'DAL'],
            ['tanggal_order' => '2026-02-18', 'nomor_pelanggan' => '1792-1255', 'nama' => 'KOBAS', 'alamat' => 'PERUMAHAN UNITEX JL MAWAR S/A NO 12', 'keluhan' => 'AIR TIDAK MENGALIR', 'realisasi' => 'AIR SUDAH MENGALIR DAMPAK POMPA', 'petugas' => 'DAL'],
            ['tanggal_order' => '2026-02-18', 'nomor_pelanggan' => '1792-1247', 'nama' => 'EDDY SOETEDJO', 'alamat' => 'PERUMAHAN UNITEX JL MAWAR 2 B7/11', 'keluhan' => 'AIR TIDAK MENGALIR', 'realisasi' => 'AIR SUDAH MENGALIR', 'petugas' => 'DAL'],
            ['tanggal_order' => '2026-02-19', 'nomor_pelanggan' => '1767-1093', 'nama' => 'NENENG', 'alamat' => 'GS WIRA UTAMA MOTOR KP TAJUR', 'keluhan' => 'AIR TIDAK MENGALIR', 'realisasi' => 'DAMPAK PERBAIKAN KEBOCORAN PIPA PVC 16', 'petugas' => 'DAL'],
            ['tanggal_order' => '2026-02-19', 'nomor_pelanggan' => '1752-1305', 'nama' => 'HJ NUR INTAN SAFITRI SE', 'alamat' => 'PERUMAHAN UNITEX JL MAWAR 7 C1 NO 8', 'keluhan' => 'AIR TIDAK MENGALIR', 'realisasi' => 'AIR SUDAH MENGALIR', 'petugas' => 'DAL'],
            ['tanggal_order' => '2026-02-20', 'nomor_pelanggan' => '1754-1699', 'nama' => 'RISYA', 'alamat' => 'PERUMAHAN UNITEX JL MAWAR 9 NO 9', 'keluhan' => 'AIR TIDAK MENGALIR', 'realisasi' => 'AIR SUDAH MENGALIR', 'petugas' => 'DAL'],
            ['tanggal_order' => '2026-02-20', 'nomor_pelanggan' => '1774-1102', 'nama' => 'ETHI HENDRAWATI', 'alamat' => 'JL TAJUR KP GANDOK', 'keluhan' => 'AIR TIDAK MENGALIR', 'realisasi' => 'AIR SUDAH MENGALIR DAMPAK PEMADAMAN POMPA', 'petugas' => 'DAL'],
            ['tanggal_order' => '2026-02-20', 'nomor_pelanggan' => '1752-1210', 'nama' => 'SUPENDI BASUNI', 'alamat' => 'PERUM UNITEX JL MAWAR I C2 NO 2', 'keluhan' => 'AIR TIDAK MENGALIR', 'realisasi' => 'AIR SUDAH MENGALIR DAMPAK PEMADAMAN POMPA', 'petugas' => 'DAL'],
            ['tanggal_order' => '2026-02-21', 'nomor_pelanggan' => '1111-2503', 'nama' => 'M KARYAKARYA', 'alamat' => 'JL PALAJARAN SUKASARI SAMPING WIHARA', 'keluhan' => 'AIR TIDAK MENGALIR', 'realisasi' => 'AIR SUDAH MENGALIR', 'petugas' => 'DAL'],
            ['tanggal_order' => '2026-02-21', 'nomor_pelanggan' => '1400-1265', 'nama' => 'INTI MUHARTI', 'alamat' => 'JL PALAJARAN SUKASARI SAMPING WIHARA', 'keluhan' => 'AIR TIDAK MENGALIR', 'realisasi' => 'DARI DINAS MENGALIR NORMAL INDIKASI JALUR PERSIL TERSUMBAT', 'petugas' => 'DAL'],
            ['tanggal_order' => '2026-02-21', 'nomor_pelanggan' => '2028-1428', 'nama' => 'HJ MUHARTI', 'alamat' => 'PERUM PAKUAN HILL CAROYA NO 33', 'keluhan' => 'AIR TIDAK MENGALIR', 'realisasi' => 'AIR SUDAH MENGALIR STOP GATE VALVE TERTUTUP', 'petugas' => 'DAL'],
            ['tanggal_order' => '2026-02-21', 'nomor_pelanggan' => '9998-9994', 'nama' => 'ALFIAN', 'alamat' => 'WILAYAH KARAWACI', 'keluhan' => 'AIR TIDAK MENGALIR', 'realisasi' => 'BUKAN PELANGGAN KOTA BOGOR', 'petugas' => 'DAL'],
            ['tanggal_order' => '2026-02-22', 'nomor_pelanggan' => '2200-1072', 'nama' => 'MOELYADI', 'alamat' => 'AMADEA KINAS VILLA RANCAMAYA AD 2 NO 17', 'keluhan' => 'AIR TIDAK MENGALIR', 'realisasi' => 'AIR SUDAH MENGALIR PERMASALAHAN ADA PADA SARINGAN FILTER PER', 'petugas' => 'DAL'],
            ['tanggal_order' => '2026-02-22', 'nomor_pelanggan' => '1754-1012', 'nama' => 'HARI SUTANTO ALI', 'alamat' => 'DESA SINDANG RASA', 'keluhan' => 'AIR TIDAK MENGALIR', 'realisasi' => 'SUDAH DI FLUSHING AIR SUDAH MENGALIR DAMPAK TEKANAN RANCAMAYA', 'petugas' => 'DAL'],
            ['tanggal_order' => '2026-02-25', 'nomor_pelanggan' => '1476-1654', 'nama' => 'MUHAMMAD YUSUF NASUTION', 'alamat' => 'JL SUKASARI III NO 25', 'keluhan' => 'AIR TIDAK MENGALIR', 'realisasi' => 'AIR SUDAH MENGALIR', 'petugas' => 'DAL'],
            ['tanggal_order' => '2026-02-25', 'nomor_pelanggan' => '1754-1798', 'nama' => 'AEF SAEPUDIN', 'alamat' => 'JL RAYA WANGUN KP SINDANGSARI', 'keluhan' => 'AIR TIDAK MENGALIR', 'realisasi' => 'AIR SUDAH MENGALIR', 'petugas' => 'DAL'],
            ['tanggal_order' => '2026-02-25', 'nomor_pelanggan' => '1200-1265', 'nama' => 'INTI KARYAKARYA', 'alamat' => 'JL PALAJARAN SUKASARI SAMPING WIHARA', 'keluhan' => 'AIR TIDAK MENGALIR', 'realisasi' => 'DAMPAK PENGATURAN PENGALIRAN', 'petugas' => 'DAL'],
            ['tanggal_order' => '2026-02-25', 'nomor_pelanggan' => '1725-1667', 'nama' => 'SUSAN INDRAWAN', 'alamat' => 'JL KP TANJUNG GENTING NO 27', 'keluhan' => 'AIR TIDAK MENGALIR', 'realisasi' => 'AIR SUDAH MENGALIR', 'petugas' => 'DAL'],
            ['tanggal_order' => '2026-02-27', 'nomor_pelanggan' => '1792-1162', 'nama' => 'M NURDIN', 'alamat' => 'PERUMAHAN UNITEX JL MELATI I BS NO 3', 'keluhan' => 'AIR TIDAK MENGALIR', 'realisasi' => 'STOP VALVE TERTUTUP AIR SUDAH MENGALIR', 'petugas' => 'DAL'],
        ];

        foreach ($data as $item) {
            Pengaliran::create($item);
        }

        $this->command->info('Data DAL Februari (bagian 3) berhasil ditambahkan: ' . count($data) . ' records');
    }
}
