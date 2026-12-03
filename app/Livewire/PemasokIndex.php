<?php

namespace App\Livewire;

use App\Models\Pemasok;
use Illuminate\Database\QueryException;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Livewire\WithPagination;

#[Layout('layouts.app')]
class PemasokIndex extends Component
{
    use WithPagination;

    public string $search = '';

    public bool $showModal = false;

    public bool $isEdit = false;

    public ?int $editId = null;

    public string $nama_pemasok = '';

    public string $alamat = '';

    public string $no_telepon = '';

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
            'nama_pemasok' => ['required', 'string', 'max:150'],
            'alamat' => ['required', 'string', 'max:500'],
            'no_telepon' => ['required', 'string', 'max:30'],
        ];
    }

    protected function messages(): array
    {
        return [
            'nama_pemasok.required' => 'Nama pemasok wajib diisi.',
            'alamat.required' => 'Alamat pemasok wajib diisi.',
            'no_telepon.required' => 'Nomor telepon pemasok wajib diisi.',
        ];
    }

    public function bukaTambah(): void
    {
        abort_unless(auth()->user()->isOwner(), 403);

        $this->resetValidation();
        $this->isEdit = false;
        $this->editId = null;
        $this->nama_pemasok = '';
        $this->alamat = '';
        $this->no_telepon = '';
        $this->showModal = true;
    }

    public function bukaEdit(int $id): void
    {
        abort_unless(auth()->user()->isOwner(), 403);

        $this->resetValidation();
        $pemasok = Pemasok::findOrFail($id);
        $this->isEdit = true;
        $this->editId = $pemasok->id_pemasok;
        $this->nama_pemasok = $pemasok->nama_pemasok;
        $this->alamat = $pemasok->alamat;
        $this->no_telepon = $pemasok->no_telepon;
        $this->showModal = true;
    }

    public function simpan(): void
    {
        abort_unless(auth()->user()->isOwner(), 403);

        $validated = $this->validate();

        if ($this->isEdit && $this->editId) {
            Pemasok::findOrFail($this->editId)->update($validated);
            session()->flash('success', 'Data pemasok berhasil diperbarui.');
        } else {
            Pemasok::create($validated);
            session()->flash('success', 'Data pemasok baru berhasil ditambahkan.');
        }

        $this->showModal = false;
    }

    public function konfirmasiHapus(int $id): void
    {
        abort_unless(auth()->user()->isOwner(), 403);

        $pemasok = Pemasok::findOrFail($id);
        $this->deleteId = $pemasok->id_pemasok;
        $this->deleteNama = $pemasok->nama_pemasok;
        $this->showDeleteModal = true;
    }

    public function hapus(): void
    {
        abort_unless(auth()->user()->isOwner(), 403);

        if (! $this->deleteId) {
            return;
        }

        try {
            Pemasok::findOrFail($this->deleteId)->delete();
            session()->flash('success', 'Data pemasok berhasil dihapus.');
        } catch (QueryException) {
            session()->flash('error', 'Pemasok tidak dapat dihapus karena masih memiliki riwayat barang masuk.');
        }

        $this->showDeleteModal = false;
        $this->deleteId = null;
    }

    public function render()
    {
        $items = Pemasok::query()
            ->withCount('barangMasuk')
            ->withSum('barangMasuk as total_drum_sum', 'total_jumlah')
            ->when($this->search !== '', function ($q) {
                $term = '%'.$this->search.'%';
                $q->where('nama_pemasok', 'like', $term)
                    ->orWhere('alamat', 'like', $term)
                    ->orWhere('no_telepon', 'like', $term);
            })
            ->orderBy('id_pemasok', 'asc')
            ->paginate(10);

        return view('livewire.pemasok-index', [
            'items' => $items,
            'isOwner' => auth()->user()->isOwner(),
            'totalPemasok' => Pemasok::count(),
        ]);
    }
}
