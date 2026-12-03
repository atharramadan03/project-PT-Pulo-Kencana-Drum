<?php

namespace App\Livewire;

use App\Models\Barang;
use App\Models\BarangMasuk;
use App\Models\DetailBarangMasuk;
use App\Models\Pemasok;
use Illuminate\Support\Facades\DB;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Livewire\WithPagination;

#[Layout('layouts.app')]
class BarangMasukIndex extends Component
{
    use WithPagination;

    public string $search = '';

    public string $filterPemasok = '';

    public bool $showModal = false;

    public bool $isEdit = false;

    public ?int $editId = null;

    public ?int $id_pemasok = null;

    public string $tgl_masuk = '';

    public string $keterangan = '';

    /** @var array<int, array{id_barang: int|string, jumlah_diterima: int, jumlah_retur: int}> */
    public array $rincian = [];

    public bool $showDetailModal = false;

    public ?BarangMasuk $selectedTransaksi = null;

    public bool $showDeleteModal = false;

    public ?int $deleteId = null;

    public string $deleteKode = '';

    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    public function updatingFilterPemasok(): void
    {
        $this->resetPage();
    }

    public function bukaTambah(): void
    {
        abort_unless(auth()->user()->isGudang(), 403);

        $this->resetValidation();
        $this->isEdit = false;
        $this->editId = null;
        $this->id_pemasok = Pemasok::orderBy('id_pemasok')->value('id_pemasok');
        $this->tgl_masuk = now()->toDateString();
        $this->keterangan = '';
        $firstBarang = Barang::orderBy('id_barang')->value('id_barang') ?? '';
        $this->rincian = [
            ['id_barang' => $firstBarang, 'jumlah_diterima' => 50, 'jumlah_retur' => 0],
        ];
        $this->showModal = true;
    }

    public function bukaEdit(int $id): void
    {
        abort_unless(auth()->user()->isGudang(), 403);

        $this->resetValidation();
        $bm = BarangMasuk::with('details')->findOrFail($id);
        $this->isEdit = true;
        $this->editId = $bm->id_barang_masuk;
        $this->id_pemasok = $bm->id_pemasok;
        $this->tgl_masuk = $bm->tgl_masuk->toDateString();
        $this->keterangan = (string) ($bm->keterangan ?? '');
        $this->rincian = $bm->details->map(fn ($d) => [
            'id_barang' => $d->id_barang,
            'jumlah_diterima' => (int) $d->jumlah_diterima,
            'jumlah_retur' => (int) $d->jumlah_retur,
        ])->values()->all();

        if (empty($this->rincian)) {
            $firstBarang = Barang::orderBy('id_barang')->value('id_barang') ?? '';
            $this->rincian = [
                ['id_barang' => $firstBarang, 'jumlah_diterima' => 0, 'jumlah_retur' => 0],
            ];
        }

        $this->showModal = true;
    }

    public function tambahBaris(): void
    {
        $usedIds = collect($this->rincian)->pluck('id_barang')->filter()->map(fn ($v) => (int) $v)->all();
        $nextBarang = Barang::whereNotIn('id_barang', $usedIds)->orderBy('id_barang')->value('id_barang')
            ?? Barang::orderBy('id_barang')->value('id_barang')
            ?? '';

        $this->rincian[] = [
            'id_barang' => $nextBarang,
            'jumlah_diterima' => 10,
            'jumlah_retur' => 0,
        ];
    }

    public function hapusBaris(int $index): void
    {
        if (count($this->rincian) <= 1) {
            return;
        }

        unset($this->rincian[$index]);
        $this->rincian = array_values($this->rincian);
    }

    public function simpan(): void
    {
        abort_unless(auth()->user()->isGudang(), 403);

        $this->validate([
            'id_pemasok' => ['required', 'exists:pemasok,id_pemasok'],
            'tgl_masuk' => ['required', 'date'],
            'keterangan' => ['nullable', 'string', 'max:500'],
            'rincian' => ['required', 'array', 'min:1'],
            'rincian.*.id_barang' => ['required', 'exists:barang,id_barang'],
            'rincian.*.jumlah_diterima' => ['required', 'integer', 'min:0'],
            'rincian.*.jumlah_retur' => ['required', 'integer', 'min:0'],
        ], [
            'id_pemasok.required' => 'Pilih pemasok pengirim barang.',
            'tgl_masuk.required' => 'Tanggal barang masuk wajib diisi.',
            'rincian.min' => 'Minimal harus ada 1 rincian jenis drum.',
            'rincian.*.id_barang.required' => 'Pilih jenis barang drum.',
            'rincian.*.jumlah_diterima.required' => 'Isi jumlah diterima (minimal 0).',
            'rincian.*.jumlah_retur.required' => 'Isi jumlah retur (minimal 0).',
        ]);

        // Pastikan tidak ada jenis barang ganda dalam 1 transaksi (sesuai composite PK detail_barang_masuk)
        $barangIds = collect($this->rincian)->pluck('id_barang')->map(fn ($v) => (int) $v);
        if ($barangIds->count() !== $barangIds->unique()->count()) {
            $this->addError('rincian', 'Jenis drum yang sama tidak boleh dipilih dua kali dalam satu transaksi.');

            return;
        }

        $totalDiterima = collect($this->rincian)->sum(fn ($r) => (int) $r['jumlah_diterima']);
        $totalRetur = collect($this->rincian)->sum(fn ($r) => (int) $r['jumlah_retur']);

        if (($totalDiterima + $totalRetur) <= 0) {
            $this->addError('rincian', 'Total jumlah diterima atau retur minimal harus lebih dari 0 unit.');

            return;
        }

        DB::transaction(function () use ($totalDiterima) {
            if ($this->isEdit && $this->editId) {
                $bm = BarangMasuk::findOrFail($this->editId);
                $bm->update([
                    'id_pemasok' => $this->id_pemasok,
                    'tgl_masuk' => $this->tgl_masuk,
                    'total_jumlah' => $totalDiterima,
                    'keterangan' => $this->keterangan !== '' ? $this->keterangan : null,
                ]);
            } else {
                $bm = BarangMasuk::create([
                    'id_pengguna' => auth()->user()->id_pengguna,
                    'id_pemasok' => $this->id_pemasok,
                    'tgl_masuk' => $this->tgl_masuk,
                    'total_jumlah' => $totalDiterima,
                    'keterangan' => $this->keterangan !== '' ? $this->keterangan : null,
                ]);
            }

            $syncData = [];
            foreach ($this->rincian as $row) {
                $syncData[(int) $row['id_barang']] = [
                    'jumlah_diterima' => (int) $row['jumlah_diterima'],
                    'jumlah_retur' => (int) $row['jumlah_retur'],
                ];
            }

            $bm->barang()->sync($syncData);
        });

        session()->flash('success', $this->isEdit
            ? 'Transaksi barang masuk dan rinciannya berhasil diperbarui.'
            : 'Transaksi barang masuk berhasil dicatat.');

        $this->showModal = false;
    }

    public function lihatDetail(int $id): void
    {
        $this->selectedTransaksi = BarangMasuk::with(['pemasok', 'pengguna', 'details.barang', 'prosesDrum'])
            ->findOrFail($id);
        $this->showDetailModal = true;
    }

    public function konfirmasiHapus(int $id): void
    {
        abort_unless(auth()->user()->isGudang(), 403);

        $bm = BarangMasuk::findOrFail($id);
        $this->deleteId = $bm->id_barang_masuk;
        $this->deleteKode = $bm->kode_transaksi;
        $this->showDeleteModal = true;
    }

    public function hapus(): void
    {
        abort_unless(auth()->user()->isGudang(), 403);

        if ($this->deleteId) {
            BarangMasuk::findOrFail($this->deleteId)->delete();
            session()->flash('success', 'Transaksi barang masuk beserta rinciannya berhasil dihapus.');
        }

        $this->showDeleteModal = false;
        $this->deleteId = null;
    }

    public function render()
    {
        $items = BarangMasuk::query()
            ->with(['pemasok', 'pengguna', 'details.barang'])
            ->withCount('prosesDrum')
            ->when($this->search !== '', function ($q) {
                $term = '%'.$this->search.'%';
                $q->where('keterangan', 'like', $term)
                    ->orWhereHas('pemasok', fn ($pq) => $pq->where('nama_pemasok', 'like', $term))
                    ->orWhereHas('barang', fn ($bq) => $bq->where('nama_barang', 'like', $term));
            })
            ->when($this->filterPemasok !== '', fn ($q) => $q->where('id_pemasok', $this->filterPemasok))
            ->orderByDesc('tgl_masuk')
            ->orderByDesc('id_barang_masuk')
            ->paginate(10);

        return view('livewire.barang-masuk-index', [
            'items' => $items,
            'isGudang' => auth()->user()->isGudang(),
            'pemasokList' => Pemasok::orderBy('nama_pemasok')->get(),
            'barangList' => Barang::orderBy('nama_barang')->get(),
            'totalTransaksi' => BarangMasuk::count(),
            'totalDiterima' => (int) DetailBarangMasuk::sum('jumlah_diterima'),
            'totalRetur' => (int) DetailBarangMasuk::sum('jumlah_retur'),
        ]);
    }
}
