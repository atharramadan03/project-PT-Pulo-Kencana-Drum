<?php

namespace Database\Seeders;

use App\Models\Barang;
use App\Models\BarangMasuk;
use App\Models\Pemasok;
use App\Models\Pengguna;
use App\Models\ProsesDrum;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Akun Pengguna (Owner & Gudang)
        $owner = Pengguna::updateOrCreate(
            ['email' => 'owner@pkdi.co.id'],
            [
                'nama_pengguna' => 'Hendra Wijaya',
                'username' => 'owner_pkdi',
                'password' => Hash::make('password123'),
                'level_akses' => 'owner',
                'status_akun' => 'aktif',
            ]
        );

        $gudang = Pengguna::updateOrCreate(
            ['email' => 'gudang@pkdi.co.id'],
            [
                'nama_pengguna' => 'Budi Santoso',
                'username' => 'admin_gudang',
                'password' => Hash::make('password123'),
                'level_akses' => 'gudang',
                'status_akun' => 'aktif',
            ]
        );

        // 2. Master Pemasok (Supplier / Klien Tetap Pengirim Drum)
        $pemasok1 = Pemasok::firstOrCreate(
            ['nama_pemasok' => 'PT Mitra Logam Bersama'],
            [
                'alamat' => 'Kawasan Industri Jababeka Tahap II, Cikarang, Bekasi',
                'no_telepon' => '0812-9876-5432',
            ]
        );

        $pemasok2 = Pemasok::firstOrCreate(
            ['nama_pemasok' => 'PT Agro Pelita Nusantara'],
            [
                'alamat' => 'Jl. Raya Industri Karawang Barat No. 18, Karawang',
                'no_telepon' => '0813-8451-2209',
            ]
        );

        $pemasok3 = Pemasok::firstOrCreate(
            ['nama_pemasok' => 'CV Sumber Kimia Cikarang'],
            [
                'alamat' => 'Jl. Raya Cakung Cilincing KM 4, Jakarta Utara',
                'no_telepon' => '0815-7721-9040',
            ]
        );

        $pemasok4 = Pemasok::firstOrCreate(
            ['nama_pemasok' => 'PT Petro Kimia Nusantara'],
            [
                'alamat' => 'Kawasan Berikat Marunda Blok C-12, Jakarta Utara',
                'no_telepon' => '0811-2340-8891',
            ]
        );

        // 3. Master Barang (Jenis-Jenis Drum yang Dikelola Owner)
        $brg1 = Barang::firstOrCreate(
            ['nama_barang' => 'Drum Besi Open Top 200L'],
            [
                'jenis_drum' => 'Drum Besi Open Top',
                'kapasitas' => '200 Liter',
                'harga_jasa' => 85000,
            ]
        );

        $brg2 = Barang::firstOrCreate(
            ['nama_barang' => 'Drum Besi Tight Head 200L'],
            [
                'jenis_drum' => 'Drum Besi Tight Head',
                'kapasitas' => '200 Liter',
                'harga_jasa' => 95000,
            ]
        );

        $brg3 = Barang::firstOrCreate(
            ['nama_barang' => 'Drum Plastik Poligen 200L'],
            [
                'jenis_drum' => 'Poligen / HDPE',
                'kapasitas' => '200 Liter',
                'harga_jasa' => 65000,
            ]
        );

        $brg4 = Barang::firstOrCreate(
            ['nama_barang' => 'Drum Kimia Heavy Duty 210L'],
            [
                'jenis_drum' => 'Drum Besi Coating',
                'kapasitas' => '210 Liter',
                'harga_jasa' => 115000,
            ]
        );

        // 4. Transaksi Barang Masuk + Detail & Retur (Multi-item selama 7 hari terakhir)
        if (BarangMasuk::count() === 0) {
            $transaksiSeed = [
                [
                    'id_pengguna' => $gudang->id_pengguna,
                    'id_pemasok' => $pemasok1->id_pemasok,
                    'tgl_masuk' => now()->subDays(6)->toDateString(),
                    'keterangan' => 'Pengiriman rutin tahap 1 dari Jababeka, kondisi mayoritas layak rekondisi.',
                    'items' => [
                        ['id_barang' => $brg1->id_barang, 'jumlah_diterima' => 80, 'jumlah_retur' => 4],
                        ['id_barang' => $brg2->id_barang, 'jumlah_diterima' => 40, 'jumlah_retur' => 2],
                    ],
                ],
                [
                    'id_pengguna' => $gudang->id_pengguna,
                    'id_pemasok' => $pemasok2->id_pemasok,
                    'tgl_masuk' => now()->subDays(5)->toDateString(),
                    'keterangan' => 'Drum bekas bahan agro cair, 5 unit penyok parah langsung diretur.',
                    'items' => [
                        ['id_barang' => $brg3->id_barang, 'jumlah_diterima' => 95, 'jumlah_retur' => 5],
                    ],
                ],
                [
                    'id_pengguna' => $gudang->id_pengguna,
                    'id_pemasok' => $pemasok3->id_pemasok,
                    'tgl_masuk' => now()->subDays(4)->toDateString(),
                    'keterangan' => 'Kiriman campuran drum besi dan drum kimia coating.',
                    'items' => [
                        ['id_barang' => $brg2->id_barang, 'jumlah_diterima' => 60, 'jumlah_retur' => 0],
                        ['id_barang' => $brg4->id_barang, 'jumlah_diterima' => 45, 'jumlah_retur' => 3],
                    ],
                ],
                [
                    'id_pengguna' => $gudang->id_pengguna,
                    'id_pemasok' => $pemasok4->id_pemasok,
                    'tgl_masuk' => now()->subDays(2)->toDateString(),
                    'keterangan' => 'Pengiriman depo Marunda untuk pencucian dan pengecatan biru.',
                    'items' => [
                        ['id_barang' => $brg1->id_barang, 'jumlah_diterima' => 70, 'jumlah_retur' => 2],
                        ['id_barang' => $brg3->id_barang, 'jumlah_diterima' => 50, 'jumlah_retur' => 1],
                    ],
                ],
                [
                    'id_pengguna' => $gudang->id_pengguna,
                    'id_pemasok' => $pemasok1->id_pemasok,
                    'tgl_masuk' => now()->subDay()->toDateString(),
                    'keterangan' => 'Tambahan pasokan drum besi tight head akhir pekan.',
                    'items' => [
                        ['id_barang' => $brg2->id_barang, 'jumlah_diterima' => 85, 'jumlah_retur' => 3],
                    ],
                ],
                [
                    'id_pengguna' => $gudang->id_pengguna,
                    'id_pemasok' => $pemasok2->id_pemasok,
                    'tgl_masuk' => now()->toDateString(),
                    'keterangan' => 'Kedatangan pagi untuk antrean sortir hari ini.',
                    'items' => [
                        ['id_barang' => $brg4->id_barang, 'jumlah_diterima' => 60, 'jumlah_retur' => 0],
                        ['id_barang' => $brg1->id_barang, 'jumlah_diterima' => 40, 'jumlah_retur' => 2],
                    ],
                ],
            ];

            $createdMasuk = [];
            foreach ($transaksiSeed as $trx) {
                $totalDiterima = collect($trx['items'])->sum('jumlah_diterima');

                $bm = BarangMasuk::create([
                    'id_pengguna' => $trx['id_pengguna'],
                    'id_pemasok' => $trx['id_pemasok'],
                    'tgl_masuk' => $trx['tgl_masuk'],
                    'total_jumlah' => $totalDiterima,
                    'keterangan' => $trx['keterangan'],
                ]);

                $attachData = [];
                foreach ($trx['items'] as $item) {
                    $attachData[$item['id_barang']] = [
                        'jumlah_diterima' => $item['jumlah_diterima'],
                        'jumlah_retur' => $item['jumlah_retur'],
                    ];
                }
                $bm->barang()->attach($attachData);
                $createdMasuk[] = $bm;
            }

            // 5. Transaksi Proses Drum (Tarik dari id_barang_masuk)
            $prosesSeed = [
                [
                    'id_barang_masuk' => $createdMasuk[0]->id_barang_masuk,
                    'tgl_proses' => now()->subDays(5)->toDateString(),
                    'tahap_proses' => 'penyortiran',
                    'jumlah_diproses' => 120,
                    'jumlah_rusak' => 2,
                    'status_proses' => 'selesai',
                    'catatan' => 'Sortir fisik awal selesai, 2 drum bocor halus di dasar.',
                ],
                [
                    'id_barang_masuk' => $createdMasuk[0]->id_barang_masuk,
                    'tgl_proses' => now()->subDays(4)->toDateString(),
                    'tahap_proses' => 'pencucian',
                    'jumlah_diproses' => 118,
                    'jumlah_rusak' => 0,
                    'status_proses' => 'selesai',
                    'catatan' => 'Pencucian kimia dan pembilasan selesai bersih.',
                ],
                [
                    'id_barang_masuk' => $createdMasuk[0]->id_barang_masuk,
                    'tgl_proses' => now()->subDays(3)->toDateString(),
                    'tahap_proses' => 'pengecatan',
                    'jumlah_diproses' => 118,
                    'jumlah_rusak' => 1,
                    'status_proses' => 'selesai',
                    'catatan' => 'Coating biru oven selesai dan lulus uji kebocoran.',
                ],
                [
                    'id_barang_masuk' => $createdMasuk[1]->id_barang_masuk,
                    'tgl_proses' => now()->subDays(4)->toDateString(),
                    'tahap_proses' => 'pencucian',
                    'jumlah_diproses' => 95,
                    'jumlah_rusak' => 1,
                    'status_proses' => 'selesai',
                    'catatan' => 'Pencucian drum poligen menggunakan air bertekanan.',
                ],
                [
                    'id_barang_masuk' => $createdMasuk[2]->id_barang_masuk,
                    'tgl_proses' => now()->subDays(3)->toDateString(),
                    'tahap_proses' => 'peniupan',
                    'jumlah_diproses' => 105,
                    'jumlah_rusak' => 3,
                    'status_proses' => 'selesai',
                    'catatan' => 'Peniupan ulang badan drum penyok, 3 unit retak.',
                ],
                [
                    'id_barang_masuk' => $createdMasuk[2]->id_barang_masuk,
                    'tgl_proses' => now()->subDays(2)->toDateString(),
                    'tahap_proses' => 'pengecatan',
                    'jumlah_diproses' => 102,
                    'jumlah_rusak' => 0,
                    'status_proses' => 'dalam_proses',
                    'catatan' => 'Sedang dalam antrean oven pengecatan gelombang 2.',
                ],
                [
                    'id_barang_masuk' => $createdMasuk[3]->id_barang_masuk,
                    'tgl_proses' => now()->subDay()->toDateString(),
                    'tahap_proses' => 'penyortiran',
                    'jumlah_diproses' => 120,
                    'jumlah_rusak' => 2,
                    'status_proses' => 'dalam_proses',
                    'catatan' => 'Pemisahan drum besi dan poligen sebelum dicuci.',
                ],
                [
                    'id_barang_masuk' => $createdMasuk[4]->id_barang_masuk,
                    'tgl_proses' => now()->toDateString(),
                    'tahap_proses' => 'peniupan',
                    'jumlah_diproses' => 85,
                    'jumlah_rusak' => 1,
                    'status_proses' => 'dalam_proses',
                    'catatan' => 'Sedang berlangsung di line denting 2.',
                ],
            ];

            foreach ($prosesSeed as $pr) {
                ProsesDrum::create($pr);
            }
        }
    }
}
