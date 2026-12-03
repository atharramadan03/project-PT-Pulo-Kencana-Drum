<div class="space-y-6">
    <!-- Header Halaman -->
    <div data-gsap-header class="flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
        <div class="min-w-0">
            <h1 class="text-xl font-semibold tracking-tight text-foreground">Laporan &amp; Ekspor Gudang</h1>
            <p class="mt-0.5 text-xs text-muted-foreground">
                Rekapitulasi transaksi barang masuk, retur, dan progres proses rekondisi drum sesuai rentang tanggal.
            </p>
        </div>

        <div class="flex flex-wrap items-center gap-2">
            <a
                href="{{ route('laporan.ekspor.pdf', ['start_date' => $startDate, 'end_date' => $endDate]) }}"
                target="_blank"
                class="btn btn-primary min-h-[42px] cursor-pointer"
            >
                <x-icon name="printer" class="h-4 w-4" />
                <span>Cetak PDF</span>
            </a>
            <a
                href="{{ route('laporan.ekspor.excel-semua', ['start_date' => $startDate, 'end_date' => $endDate]) }}"
                class="btn btn-outline min-h-[42px] cursor-pointer"
            >
                <x-icon name="file-spreadsheet" class="h-4 w-4" />
                <span>Unduh Excel (.xlsx)</span>
            </a>
        </div>
    </div>

    <!-- Filter Periode -->
    <div data-gsap-panel class="card p-4">
        <div class="grid grid-cols-1 items-end gap-4 sm:grid-cols-3">
            <div class="space-y-1.5">
                <label for="lap_start" class="label block text-xs">Tanggal Mulai</label>
                <input wire:model.live="startDate" id="lap_start" type="date" class="input text-xs" />
            </div>
            <div class="space-y-1.5">
                <label for="lap_end" class="label block text-xs">Tanggal Akhir</label>
                <input wire:model.live="endDate" id="lap_end" type="date" class="input text-xs" />
            </div>
            <div class="flex items-center gap-2">
                <button type="button" wire:click="resetPeriode" class="btn btn-outline min-h-[40px] cursor-pointer text-xs">
                    Bulan Berjalan
                </button>
            </div>
        </div>
    </div>

    <!-- Ringkasan Periode -->
    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4">
        <div data-gsap-card class="card p-4">
            <p class="text-xs font-medium text-muted-foreground">Drum Diterima</p>
            <p class="mt-1 text-2xl font-semibold tabular-nums text-foreground">{{ number_format($totalDiterima, 0, ',', '.') }} unit</p>
            <p class="mt-1 text-[11px] text-muted-foreground">{{ $barangMasuk->count() }} transaksi masuk</p>
        </div>
        <div data-gsap-card class="card p-4">
            <p class="text-xs font-medium text-muted-foreground">Drum Diretur</p>
            <p class="mt-1 text-2xl font-semibold tabular-nums text-danger">{{ number_format($totalRetur, 0, ',', '.') }} unit</p>
            <p class="mt-1 text-[11px] text-muted-foreground">Ditolak saat kedatangan</p>
        </div>
        <div data-gsap-card class="card p-4">
            <p class="text-xs font-medium text-muted-foreground">Diproses / Rusak</p>
            <p class="mt-1 text-2xl font-semibold tabular-nums text-foreground">{{ number_format($totalDiproses, 0, ',', '.') }} unit</p>
            <p class="mt-1 text-[11px] text-danger">{{ number_format($totalRusak, 0, ',', '.') }} unit rusak saat proses</p>
        </div>
        <div data-gsap-card class="card p-4">
            <p class="text-xs font-medium text-muted-foreground">Estimasi Nilai Jasa</p>
            <p class="mt-1 text-xl font-semibold tabular-nums text-success sm:text-2xl">Rp {{ number_format($estimasiNilai, 0, ',', '.') }}</p>
            <p class="mt-1 text-[11px] text-muted-foreground">Berdasarkan tarif master barang</p>
        </div>
    </div>

    <!-- Tabel Preview Barang Masuk -->
    <div data-gsap-panel class="card overflow-hidden">
        <div class="flex flex-col justify-between gap-2 border-b px-5 py-3.5 sm:flex-row sm:items-center">
            <h2 class="text-sm font-semibold text-foreground">Rekap Barang Masuk ({{ $barangMasuk->count() }})</h2>
            <a href="{{ route('laporan.ekspor.excel-barang-masuk', ['start_date' => $startDate, 'end_date' => $endDate]) }}" class="text-xs font-semibold text-primary hover:underline">
                Ekspor Excel Barang Masuk
            </a>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="border-b bg-muted/50 text-[11px] font-semibold uppercase tracking-wide text-muted-foreground">
                    <tr>
                        <th class="px-4 py-2.5 whitespace-nowrap">Kode</th>
                        <th class="px-4 py-2.5 whitespace-nowrap">Tanggal</th>
                        <th class="px-4 py-2.5 whitespace-nowrap">Pemasok</th>
                        <th class="px-4 py-2.5 whitespace-nowrap">Petugas</th>
                        <th class="px-4 py-2.5 text-right whitespace-nowrap">Diterima</th>
                        <th class="px-4 py-2.5 text-right whitespace-nowrap">Retur</th>
                    </tr>
                </thead>
                <tbody class="divide-y">
                    @forelse ($barangMasuk as $bm)
                        <tr>
                            <td class="px-4 py-2.5 font-mono font-semibold text-foreground whitespace-nowrap">{{ $bm->kode_transaksi }}</td>
                            <td class="px-4 py-2.5 tabular-nums text-muted-foreground whitespace-nowrap">{{ $bm->tgl_masuk?->format('d/m/Y') }}</td>
                            <td class="px-4 py-2.5 font-medium text-foreground whitespace-nowrap">{{ $bm->pemasok?->nama_pemasok ?? '-' }}</td>
                            <td class="px-4 py-2.5 text-muted-foreground whitespace-nowrap">{{ $bm->pengguna?->nama_pengguna ?? '-' }}</td>
                            <td class="px-4 py-2.5 text-right font-semibold tabular-nums text-foreground whitespace-nowrap">{{ number_format($bm->total_diterima, 0, ',', '.') }}</td>
                            <td class="px-4 py-2.5 text-right tabular-nums whitespace-nowrap {{ $bm->total_retur > 0 ? 'font-semibold text-danger' : 'text-muted-foreground' }}">{{ number_format($bm->total_retur, 0, ',', '.') }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-4 py-8 text-center text-xs text-muted-foreground">
                                Tidak ada transaksi barang masuk pada rentang tanggal yang dipilih.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Tabel Preview Proses Drum -->
    <div data-gsap-panel class="card overflow-hidden">
        <div class="flex flex-col justify-between gap-2 border-b px-5 py-3.5 sm:flex-row sm:items-center">
            <h2 class="text-sm font-semibold text-foreground">Rekap Proses Drum ({{ $prosesList->count() }})</h2>
            <a href="{{ route('laporan.ekspor.excel-proses', ['start_date' => $startDate, 'end_date' => $endDate]) }}" class="text-xs font-semibold text-primary hover:underline">
                Ekspor Excel Proses Drum
            </a>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="border-b bg-muted/50 text-[11px] font-semibold uppercase tracking-wide text-muted-foreground">
                    <tr>
                        <th class="px-4 py-2.5 whitespace-nowrap">Kode Proses</th>
                        <th class="px-4 py-2.5 whitespace-nowrap">Barang Masuk</th>
                        <th class="px-4 py-2.5 whitespace-nowrap">Tanggal</th>
                        <th class="px-4 py-2.5 whitespace-nowrap">Tahap</th>
                        <th class="px-4 py-2.5 text-right whitespace-nowrap">Diproses</th>
                        <th class="px-4 py-2.5 text-right whitespace-nowrap">Rusak</th>
                        <th class="px-4 py-2.5 whitespace-nowrap">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y">
                    @forelse ($prosesList as $pr)
                        <tr>
                            <td class="px-4 py-2.5 font-mono font-semibold text-foreground whitespace-nowrap">{{ $pr->kode_proses }}</td>
                            <td class="px-4 py-2.5 font-mono text-muted-foreground whitespace-nowrap">{{ $pr->barangMasuk?->kode_transaksi ?? '-' }}</td>
                            <td class="px-4 py-2.5 tabular-nums text-muted-foreground whitespace-nowrap">{{ $pr->tgl_proses?->format('d/m/Y') }}</td>
                            <td class="px-4 py-2.5 text-foreground whitespace-nowrap">{{ $pr->label_tahap }}</td>
                            <td class="px-4 py-2.5 text-right font-semibold tabular-nums text-foreground whitespace-nowrap">{{ number_format($pr->jumlah_diproses, 0, ',', '.') }}</td>
                            <td class="px-4 py-2.5 text-right tabular-nums whitespace-nowrap {{ $pr->jumlah_rusak > 0 ? 'font-semibold text-danger' : 'text-muted-foreground' }}">{{ number_format($pr->jumlah_rusak, 0, ',', '.') }}</td>
                            <td class="px-4 py-2.5 whitespace-nowrap">
                                <span class="badge {{ $pr->status_proses === 'selesai' ? 'badge-success' : 'badge-warning' }}">
                                    {{ $pr->status_proses === 'selesai' ? 'Selesai' : 'Dalam Proses' }}
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-4 py-8 text-center text-xs text-muted-foreground">
                                Tidak ada catatan proses drum pada rentang tanggal yang dipilih.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
