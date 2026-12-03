<?php

namespace App\Livewire;

use App\Models\Barang;
use Illuminate\Database\QueryException;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Livewire\WithPagination;

#[Layout('layouts.app')]
class BarangIndex extends Component
{
    use WithPagination;

    public string $search = '';

    public bool $showModal = false;

    public bool $isEdit = false;

    public ?int $editId = null;

    public string $nama_barang = '';

    public string $jenis_drum = '';

    public string $kapasitas = '200 Liter';

    public int $harga_jasa = 0;

    public bool $showDeleteModal = false;

    public ?int $deleteId = null;

    public string $deleteNama = '';

    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    protected function rules(): array
    {
        return [
            'nama_barang' => ['required', 'string', 'max:150'],
            'jenis_drum' => ['required', 'string', 'max:100'],
            'kapasitas' => ['required', 'string', 'max:50'],
            'harga_jasa' => ['required', 'integer', 'min:0'],
        ];
    }

    protected function messages(): array
    {
        return [
            'nama_barang.required' => 'Nama barang wajib diisi.',
            'jenis_drum.required' => 'Jenis drum wajib diisi.',
            'kapasitas.required' => 'Kapasitas drum wajib diisi.',
            'harga_jasa.required' => 'Harga jasa rekondisi wajib diisi.',
            'harga_jasa.min' => 'Harga jasa tidak boleh negatif.',
        ];
    }

    public function bukaTambah(): void
    {
        abort_unless(auth()->user()->isOwner(), 403);

        $this->resetValidation();
        $this->isEdit = false;
        $this->editId = null;
        $this->nama_barang = '';
        $this->jenis_drum = '';
        $this->kapasitas = '200 Liter';
        $this->harga_jasa = 85000;
        $this->showModal = true;
    }

    public function bukaEdit(int $id): void
    {
        abort_unless(auth()->user()->isOwner(), 403);

        $this->resetValidation();
        $barang = Barang::findOrFail($id);
        $this->isEdit = true;
        $this->editId = $barang->id_barang;
        $this->nama_barang = $barang->nama_barang;
        $this->jenis_drum = $barang->jenis_drum;
        $this->kapasitas = $barang->kapasitas;
        $this->harga_jasa = $barang->harga_jasa;
        $this->showModal = true;
    }

    public function simpan(): void
    {
        abort_unless(auth()->user()->isOwner(), 403);

        $validated = $this->validate();

        if ($this->isEdit && $this->editId) {
            Barang::findOrFail($this->editId)->update($validated);
            session()->flash('success', 'Data master barang berhasil diperbarui.');
        } else {
            Barang::create($validated);
            session()->flash('success', 'Jenis barang baru berhasil ditambahkan ke master.');
        }

        $this->showModal = false;
    }

    public function konfirmasiHapus(int $id): void
    {
        abort_unless(auth()->user()->isOwner(), 403);

        $barang = Barang::findOrFail($id);
        $this->deleteId = $barang->id_barang;
        $this->deleteNama = $barang->nama_barang;
        $this->showDeleteModal = true;
    }

    public function hapus(): void
    {
        abort_unless(auth()->user()->isOwner(), 403);

        if (! $this->deleteId) {
            return;
        }

        try {
            Barang::findOrFail($this->deleteId)->delete();
            session()->flash('success', 'Data master barang berhasil dihapus.');
        } catch (QueryException) {
            session()->flash('error', 'Barang tidak dapat dihapus karena sudah digunakan pada transaksi barang masuk.');
        }

        $this->showDeleteModal = false;
        $this->deleteId = null;
    }

    public function render()
    {
        $items = Barang::query()
            ->withSum('detailBarangMasuk as total_diterima_sum', 'jumlah_diterima')
            ->when($this->search !== '', function ($q) {
                $term = '%'.$this->search.'%';
                $q->where('nama_barang', 'like', $term)
                    ->orWhere('jenis_drum', 'like', $term)
                    ->orWhere('kapasitas', 'like', $term);
            })
            ->orderBy('id_barang', 'asc')
            ->paginate(10);

        return view('livewire.barang-index', [
            'items' => $items,
            'isOwner' => auth()->user()->isOwner(),
            'totalJenis' => Barang::count(),
            'rataHarga' => (int) round((float) Barang::avg('harga_jasa')),
        ]);
    }
}
