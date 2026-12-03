<?php

namespace App\Livewire;

use App\Models\BarangMasuk;
use App\Models\ProsesDrum;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Livewire\WithPagination;

#[Layout('layouts.app')]
class ProsesDrumIndex extends Component
{
    use WithPagination;

    public string $search = '';

    public string $filterTahap = '';

    public string $filterStatus = '';

    public bool $showModal = false;

    public bool $isEdit = false;

    public ?int $editId = null;

    public ?int $id_barang_masuk = null;

    public string $tgl_proses = '';

    public string $tahap_proses = 'penyortiran';

    public int $jumlah_diproses = 50;

    public int $jumlah_rusak = 0;

    public string $status_proses = 'dalam_proses';

    public string $catatan = '';

    public bool $showDeleteModal = false;

    public ?int $deleteId = null;

    public string $deleteKode = '';

    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    public function updatingFilterTahap(): void
    {
        $this->resetPage();
    }

    public function updatingFilterStatus(): void
    {
        $this->resetPage();
    }

    public function bukaTambah(): void
    {
        abort_unless(auth()->user()->isGudang(), 403);

        $this->resetValidation();
        $this->isEdit = false;
        $this->editId = null;
        $latestBm = BarangMasuk::orderByDesc('tgl_masuk')->orderByDesc('id_barang_masuk')->first();
        $this->id_barang_masuk = $latestBm?->id_barang_masuk;
        $this->tgl_proses = now()->toDateString();
        $this->tahap_proses = 'penyortiran';
        $this->jumlah_diproses = $latestBm ? max(1, (int) $latestBm->total_jumlah) : 1;
        $this->jumlah_rusak = 0;
        $this->status_proses = 'dalam_proses';
        $this->catatan = '';
        $this->showModal = true;
    }

    public function bukaEdit(int $id): void
    {
        abort_unless(auth()->user()->isGudang(), 403);

        $this->resetValidation();
        $proses = ProsesDrum::findOrFail($id);
        $this->isEdit = true;
        $this->editId = $proses->id_proses;
        $this->id_barang_masuk = $proses->id_barang_masuk;
        $this->tgl_proses = $proses->tgl_proses->toDateString();
        $this->tahap_proses = $proses->tahap_proses;
        $this->jumlah_diproses = (int) $proses->jumlah_diproses;
        $this->jumlah_rusak = (int) $proses->jumlah_rusak;
        $this->status_proses = $proses->status_proses;
        $this->catatan = (string) ($proses->catatan ?? '');
        $this->showModal = true;
    }

    public function simpan(): void
    {
        abort_unless(auth()->user()->isGudang(), 403);

        $validated = $this->validate([
            'id_barang_masuk' => ['required', 'exists:barang_masuk,id_barang_masuk'],
            'tgl_proses' => ['required', 'date'],
            'tahap_proses' => ['required', 'in:penyortiran,peniupan,pencucian,pengecatan'],
            'jumlah_diproses' => ['required', 'integer', 'min:1'],
            'jumlah_rusak' => ['required', 'integer', 'min:0'],
            'status_proses' => ['required', 'in:dalam_proses,selesai'],
            'catatan' => ['nullable', 'string', 'max:500'],
        ], [
            'id_barang_masuk.required' => 'Pilih transaksi barang masuk yang akan diproses.',
            'tgl_proses.required' => 'Tanggal proses wajib diisi.',
            'jumlah_diproses.min' => 'Jumlah diproses minimal 1 unit.',
            'jumlah_rusak.min' => 'Jumlah rusak tidak boleh negatif.',
        ]);

        if ($validated['jumlah_rusak'] > $validated['jumlah_diproses']) {
            $this->addError('jumlah_rusak', 'Jumlah rusak tidak boleh melebihi jumlah drum yang diproses.');

            return;
        }

        $validated['catatan'] = $validated['catatan'] !== '' ? $validated['catatan'] : null;

        if ($this->isEdit && $this->editId) {
            ProsesDrum::findOrFail($this->editId)->update($validated);
            session()->flash('success', 'Data proses rekondisi drum berhasil diperbarui.');
        } else {
            ProsesDrum::create($validated);
            session()->flash('success', 'Tahapan proses rekondisi drum berhasil dicatat.');
        }

        $this->showModal = false;
    }

    public function tandaiSelesai(int $id): void
    {
        abort_unless(auth()->user()->isGudang(), 403);

        $proses = ProsesDrum::findOrFail($id);
        $proses->update([
            'status_proses' => $proses->status_proses === 'selesai' ? 'dalam_proses' : 'selesai',
        ]);

        session()->flash('success', 'Status proses '.$proses->kode_proses.' berhasil diperbarui.');
    }

    public function konfirmasiHapus(int $id): void
    {
        abort_unless(auth()->user()->isGudang(), 403);

        $proses = ProsesDrum::findOrFail($id);
        $this->deleteId = $proses->id_proses;
        $this->deleteKode = $proses->kode_proses;
        $this->showDeleteModal = true;
    }

    public function hapus(): void
    {
        abort_unless(auth()->user()->isGudang(), 403);

        if ($this->deleteId) {
            ProsesDrum::findOrFail($this->deleteId)->delete();
            session()->flash('success', 'Catatan proses drum berhasil dihapus.');
        }

        $this->showDeleteModal = false;
        $this->deleteId = null;
    }

    public function render()
    {
        $items = ProsesDrum::query()
            ->with(['barangMasuk.pemasok', 'barangMasuk.details.barang'])
            ->when($this->search !== '', function ($q) {
                $term = '%'.$this->search.'%';
                $q->where('catatan', 'like', $term)
                    ->orWhere('tahap_proses', 'like', $term)
                    ->orWhereHas('barangMasuk.pemasok', fn ($pq) => $pq->where('nama_pemasok', 'like', $term));
            })
            ->when($this->filterTahap !== '', fn ($q) => $q->where('tahap_proses', $this->filterTahap))
            ->when($this->filterStatus !== '', fn ($q) => $q->where('status_proses', $this->filterStatus))
            ->orderByDesc('tgl_proses')
            ->orderByDesc('id_proses')
            ->paginate(10);

        return view('livewire.proses-drum-index', [
            'items' => $items,
            'isGudang' => auth()->user()->isGudang(),
            'barangMasukList' => BarangMasuk::with('pemasok')
                ->orderByDesc('tgl_masuk')
                ->orderByDesc('id_barang_masuk')
                ->get(),
            'totalDalamProses' => ProsesDrum::where('status_proses', 'dalam_proses')->count(),
            'totalSelesai' => ProsesDrum::where('status_proses', 'selesai')->count(),
            'totalRusak' => (int) ProsesDrum::sum('jumlah_rusak'),
            'totalDiproses' => (int) ProsesDrum::sum('jumlah_diproses'),
        ]);
    }
}
