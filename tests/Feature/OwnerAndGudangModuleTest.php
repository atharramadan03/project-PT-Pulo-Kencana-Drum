<?php

namespace Tests\Feature;

use App\Livewire\BarangIndex;
use App\Livewire\BarangMasukIndex;
use App\Livewire\PemasokIndex;
use App\Livewire\PenggunaIndex;
use App\Livewire\ProsesDrumIndex;
use App\Models\Barang;
use App\Models\BarangMasuk;
use App\Models\Pemasok;
use App\Models\Pengguna;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class OwnerAndGudangModuleTest extends TestCase
{
    use RefreshDatabase;

    private Pengguna $owner;

    private Pengguna $gudang;

    protected function setUp(): void
    {
        parent::setUp();

        $this->owner = Pengguna::factory()->owner()->create([
            'nama_pengguna' => 'Owner Test',
            'username' => 'owner_test',
            'email' => 'owner@test.local',
        ]);

        $this->gudang = Pengguna::factory()->gudang()->create([
            'nama_pengguna' => 'Gudang Test',
            'username' => 'gudang_test',
            'email' => 'gudang@test.local',
        ]);
    }

    public function test_owner_can_access_all_owner_pages(): void
    {
        $this->actingAs($this->owner);

        $this->get(route('owner.dashboard'))->assertOk();
        $this->get(route('owner.barang'))->assertOk();
        $this->get(route('owner.pemasok'))->assertOk();
        $this->get(route('owner.pengguna'))->assertOk();
        $this->get(route('owner.barang-masuk'))->assertOk();
        $this->get(route('owner.proses-drum'))->assertOk();
        $this->get(route('owner.laporan'))->assertOk();
        $this->get(route('profile'))->assertOk();
    }

    public function test_gudang_can_access_all_gudang_pages_and_cannot_access_owner_only_routes(): void
    {
        $this->actingAs($this->gudang);

        $this->get(route('gudang.dashboard'))->assertOk();
        $this->get(route('gudang.barang-masuk'))->assertOk();
        $this->get(route('gudang.proses-drum'))->assertOk();
        $this->get(route('gudang.laporan'))->assertOk();
        $this->get(route('gudang.barang'))->assertOk();
        $this->get(route('gudang.pemasok'))->assertOk();

        // Gudang diarahkan balik saat mencoba akses rute khusus Owner
        $this->get(route('owner.pengguna'))->assertRedirect(route('gudang.dashboard'));
        $this->get(route('owner.dashboard'))->assertRedirect(route('gudang.dashboard'));
    }

    public function test_owner_can_crud_master_barang_pemasok_and_pengguna(): void
    {
        $this->actingAs($this->owner);

        Livewire::test(BarangIndex::class)
            ->call('bukaTambah')
            ->set('nama_barang', 'Drum Besi Uji 200L')
            ->set('jenis_drum', 'Drum Besi')
            ->set('kapasitas', '200 Liter')
            ->set('harga_jasa', 90000)
            ->call('simpan')
            ->assertHasNoErrors();

        $this->assertDatabaseHas('barang', ['nama_barang' => 'Drum Besi Uji 200L', 'harga_jasa' => 90000]);

        Livewire::test(PemasokIndex::class)
            ->call('bukaTambah')
            ->set('nama_pemasok', 'PT Uji Pemasok')
            ->set('alamat', 'Cikarang Barat')
            ->set('no_telepon', '081200001111')
            ->call('simpan')
            ->assertHasNoErrors();

        $this->assertDatabaseHas('pemasok', ['nama_pemasok' => 'PT Uji Pemasok']);

        Livewire::test(PenggunaIndex::class)
            ->call('bukaTambah')
            ->set('nama_pengguna', 'Staff Baru')
            ->set('username', 'staff_baru')
            ->set('email', 'staff.baru@test.local')
            ->set('password', 'password123')
            ->set('level_akses', 'gudang')
            ->set('status_akun', 'aktif')
            ->call('simpan')
            ->assertHasNoErrors();

        $this->assertDatabaseHas('pengguna', ['username' => 'staff_baru', 'level_akses' => 'gudang']);
    }

    public function test_gudang_can_record_barang_masuk_multi_item_and_proses_drum(): void
    {
        $pemasok = Pemasok::create([
            'nama_pemasok' => 'PT Sumber Drum',
            'alamat' => 'Bekasi',
            'no_telepon' => '08123456789',
        ]);

        $b1 = Barang::create([
            'nama_barang' => 'Drum Besi 200L',
            'jenis_drum' => 'Open Top',
            'kapasitas' => '200 Liter',
            'harga_jasa' => 85000,
        ]);

        $b2 = Barang::create([
            'nama_barang' => 'Drum Poligen 200L',
            'jenis_drum' => 'Poligen',
            'kapasitas' => '200 Liter',
            'harga_jasa' => 65000,
        ]);

        $this->actingAs($this->gudang);

        Livewire::test(BarangMasukIndex::class)
            ->call('bukaTambah')
            ->set('id_pemasok', $pemasok->id_pemasok)
            ->set('tgl_masuk', now()->toDateString())
            ->set('rincian', [
                ['id_barang' => $b1->id_barang, 'jumlah_diterima' => 40, 'jumlah_retur' => 2],
                ['id_barang' => $b2->id_barang, 'jumlah_diterima' => 30, 'jumlah_retur' => 1],
            ])
            ->set('keterangan', 'Pengiriman uji coba')
            ->call('simpan')
            ->assertHasNoErrors();

        $bm = BarangMasuk::firstOrFail();
        $this->assertSame(70, $bm->total_jumlah);
        $this->assertSame(3, $bm->total_retur);

        Livewire::test(ProsesDrumIndex::class)
            ->call('bukaTambah')
            ->set('id_barang_masuk', $bm->id_barang_masuk)
            ->set('tgl_proses', now()->toDateString())
            ->set('tahap_proses', 'pencucian')
            ->set('jumlah_diproses', 70)
            ->set('jumlah_rusak', 2)
            ->set('status_proses', 'selesai')
            ->call('simpan')
            ->assertHasNoErrors();

        $this->assertDatabaseHas('proses_drum', [
            'id_barang_masuk' => $bm->id_barang_masuk,
            'tahap_proses' => 'pencucian',
            'jumlah_diproses' => 70,
            'jumlah_rusak' => 2,
            'status_proses' => 'selesai',
        ]);

        // Validasi ekspor PDF & Excel berhasil
        $this->get(route('laporan.ekspor.pdf'))->assertOk();
        $this->get(route('laporan.ekspor.excel-semua'))->assertOk();
    }
}
