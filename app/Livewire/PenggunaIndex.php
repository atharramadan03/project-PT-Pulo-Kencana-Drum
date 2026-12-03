<?php

namespace App\Livewire;

use App\Models\Pengguna;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Livewire\WithPagination;

#[Layout('layouts.app')]
class PenggunaIndex extends Component
{
    use WithPagination;

    public string $search = '';

    public string $filterLevel = '';

    public bool $showModal = false;

    public bool $isEdit = false;

    public ?int $editId = null;

    public string $nama_pengguna = '';

    public string $username = '';

    public string $email = '';

    public string $password = '';

    public string $level_akses = 'gudang';

    public string $status_akun = 'aktif';

    public bool $showDeleteModal = false;

    public ?int $deleteId = null;

    public string $deleteNama = '';

    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    public function updatingFilterLevel(): void
    {
        $this->resetPage();
    }

    protected function rules(): array
    {
        $uniqueUsername = Rule::unique('pengguna', 'username');
        $uniqueEmail = Rule::unique('pengguna', 'email');

        if ($this->isEdit && $this->editId) {
            $uniqueUsername = $uniqueUsername->ignore($this->editId, 'id_pengguna');
            $uniqueEmail = $uniqueEmail->ignore($this->editId, 'id_pengguna');
        }

        return [
            'nama_pengguna' => ['required', 'string', 'max:120'],
            'username' => ['required', 'string', 'max:80', $uniqueUsername],
            'email' => ['required', 'email', 'max:150', $uniqueEmail],
            'password' => [$this->isEdit ? 'nullable' : 'required', 'string', 'min:6'],
            'level_akses' => ['required', 'in:owner,gudang'],
            'status_akun' => ['required', 'in:aktif,nonaktif'],
        ];
    }

    protected function messages(): array
    {
        return [
            'nama_pengguna.required' => 'Nama pengguna wajib diisi.',
            'username.required' => 'Username login wajib diisi.',
            'username.unique' => 'Username sudah dipakai akun lain.',
            'email.required' => 'Alamat email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'email.unique' => 'Email sudah terdaftar di sistem.',
            'password.required' => 'Kata sandi awal wajib diisi.',
            'password.min' => 'Kata sandi minimal 6 karakter.',
        ];
    }

    public function bukaTambah(): void
    {
        abort_unless(auth()->user()->isOwner(), 403);

        $this->resetValidation();
        $this->isEdit = false;
        $this->editId = null;
        $this->nama_pengguna = '';
        $this->username = '';
        $this->email = '';
        $this->password = '';
        $this->level_akses = 'gudang';
        $this->status_akun = 'aktif';
        $this->showModal = true;
    }

    public function bukaEdit(int $id): void
    {
        abort_unless(auth()->user()->isOwner(), 403);

        $this->resetValidation();
        $akun = Pengguna::findOrFail($id);
        $this->isEdit = true;
        $this->editId = $akun->id_pengguna;
        $this->nama_pengguna = $akun->nama_pengguna;
        $this->username = $akun->username;
        $this->email = $akun->email;
        $this->password = '';
        $this->level_akses = $akun->level_akses;
        $this->status_akun = $akun->status_akun;
        $this->showModal = true;
    }

    public function simpan(): void
    {
        abort_unless(auth()->user()->isOwner(), 403);

        $validated = $this->validate();

        if ($this->isEdit && $this->editId) {
            $akun = Pengguna::findOrFail($this->editId);

            if ($akun->id_pengguna === auth()->user()->id_pengguna && $validated['status_akun'] === 'nonaktif') {
                $this->addError('status_akun', 'Anda tidak dapat menonaktifkan akun yang sedang dipakai login.');

                return;
            }

            $payload = [
                'nama_pengguna' => $validated['nama_pengguna'],
                'username' => $validated['username'],
                'email' => $validated['email'],
                'level_akses' => $validated['level_akses'],
                'status_akun' => $validated['status_akun'],
            ];

            if (! empty($validated['password'])) {
                $payload['password'] = Hash::make($validated['password']);
            }

            $akun->update($payload);
            session()->flash('success', 'Data akun pengguna berhasil diperbarui.');
        } else {
            Pengguna::create([
                'nama_pengguna' => $validated['nama_pengguna'],
                'username' => $validated['username'],
                'email' => $validated['email'],
                'password' => Hash::make($validated['password']),
                'level_akses' => $validated['level_akses'],
                'status_akun' => $validated['status_akun'],
            ]);
            session()->flash('success', 'Akun pengguna baru berhasil dibuat.');
        }

        $this->showModal = false;
    }

    public function toggleStatus(int $id): void
    {
        abort_unless(auth()->user()->isOwner(), 403);

        $akun = Pengguna::findOrFail($id);

        if ($akun->id_pengguna === auth()->user()->id_pengguna) {
            session()->flash('error', 'Anda tidak dapat menonaktifkan akun Anda sendiri.');

            return;
        }

        $akun->update([
            'status_akun' => $akun->status_akun === 'aktif' ? 'nonaktif' : 'aktif',
        ]);

        session()->flash('success', 'Status akun '.$akun->nama_pengguna.' berhasil diubah.');
    }

    public function konfirmasiHapus(int $id): void
    {
        abort_unless(auth()->user()->isOwner(), 403);

        $akun = Pengguna::findOrFail($id);
        if ($akun->id_pengguna === auth()->user()->id_pengguna) {
            session()->flash('error', 'Akun yang sedang aktif login tidak dapat dihapus.');

            return;
        }

        $this->deleteId = $akun->id_pengguna;
        $this->deleteNama = $akun->nama_pengguna;
        $this->showDeleteModal = true;
    }

    public function hapus(): void
    {
        abort_unless(auth()->user()->isOwner(), 403);

        if (! $this->deleteId) {
            return;
        }

        try {
            Pengguna::findOrFail($this->deleteId)->delete();
            session()->flash('success', 'Akun pengguna berhasil dihapus.');
        } catch (QueryException) {
            session()->flash('error', 'Akun tidak dapat dihapus karena masih tercatat pada transaksi barang masuk. Gunakan status Nonaktif.');
        }

        $this->showDeleteModal = false;
        $this->deleteId = null;
    }

    public function render()
    {
        $items = Pengguna::query()
            ->withCount('barangMasuk')
            ->when($this->search !== '', function ($q) {
                $term = '%'.$this->search.'%';
                $q->where('nama_pengguna', 'like', $term)
                    ->orWhere('username', 'like', $term)
                    ->orWhere('email', 'like', $term);
            })
            ->when($this->filterLevel !== '', fn ($q) => $q->where('level_akses', $this->filterLevel))
            ->orderBy('id_pengguna', 'asc')
            ->paginate(10);

        return view('livewire.pengguna-index', [
            'items' => $items,
            'totalOwner' => Pengguna::where('level_akses', 'owner')->count(),
            'totalGudang' => Pengguna::where('level_akses', 'gudang')->count(),
            'totalAktif' => Pengguna::where('status_akun', 'aktif')->count(),
        ]);
    }
}
