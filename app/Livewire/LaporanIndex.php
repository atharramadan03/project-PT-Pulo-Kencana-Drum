<?php

namespace App\Livewire;

use App\Models\BarangMasuk;
use App\Models\ProsesDrum;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('layouts.app')]
class LaporanIndex extends Component
{
    public string $startDate = '';

    public string $endDate = '';

    public function mount(): void
    {
        $this->startDate = now()->startOfMonth()->toDateString();
        $this->endDate = now()->endOfMonth()->toDateString();
    }

    public function resetPeriode(): void
    {
        $this->startDate = now()->startOfMonth()->toDateString();
        $this->endDate = now()->endOfMonth()->toDateString();
    }

    public function render()
    {
        $barangMasuk = BarangMasuk::with(['pemasok', 'pengguna', 'details.barang'])
            ->whereDate('tgl_masuk', '>=', $this->startDate)
            ->whereDate('tgl_masuk', '<=', $this->endDate)
            ->orderByDesc('tgl_masuk')
            ->orderByDesc('id_barang_masuk')
            ->get();

        $prosesList = ProsesDrum::with(['barangMasuk.pemasok'])
            ->whereDate('tgl_proses', '>=', $this->startDate)
            ->whereDate('tgl_proses', '<=', $this->endDate)
            ->orderByDesc('tgl_proses')
            ->orderByDesc('id_proses')
            ->get();

        $totalDiterima = $barangMasuk->sum(fn ($bm) => $bm->total_diterima);
        $totalRetur = $barangMasuk->sum(fn ($bm) => $bm->total_retur);
        $totalDiproses = (int) $prosesList->sum('jumlah_diproses');
        $totalRusak = (int) $prosesList->sum('jumlah_rusak');

        $estimasiNilai = $barangMasuk->sum(function ($bm) {
            return $bm->details->sum(fn ($d) => (int) $d->jumlah_diterima * (int) ($d->barang?->harga_jasa ?? 0));
        });

        return view('livewire.laporan-index', [
            'barangMasuk' => $barangMasuk,
            'prosesList' => $prosesList,
            'totalDiterima' => $totalDiterima,
            'totalRetur' => $totalRetur,
            'totalDiproses' => $totalDiproses,
            'totalRusak' => $totalRusak,
            'estimasiNilai' => $estimasiNilai,
            'isOwner' => auth()->user()->isOwner(),
        ]);
    }
}
