<div class="space-y-6">
    <!-- Header Sambutan -->
    <div data-gsap-header>
        <x-admin.dashboard-greeting
            :prefix="$isOwner ? 'Ringkasan Pemantauan Gudang' : 'Pusat Operasional Gudang'"
            :subtitle="$isOwner
                ? 'Pantau kedatangan drum, hasil sortir retur, progres rekondisi, serta kelola master barang, pemasok, dan akun pengguna.'
                : 'Catat transaksi barang masuk dari pemasok, kelola retur drum, dan perbarui progres tahapan rekondisi gudang.'"
        >
            <div class="inline-flex items-center gap-2 rounded-lg border bg-card px-3 py-2 text-xs text-muted-foreground whitespace-nowrap">
                <x-icon name="calendar" class="h-3.5 w-3.5 shrink-0" />
                <span>{{ \Carbon\Carbon::now()->locale('id')->isoFormat('dddd, D MMMM Y') }}</span>
            </div>
            @if ($isOwner)
                <a href="{{ route('owner.barang') }}" wire:navigate class="btn btn-primary min-h-[40px] cursor-pointer">
                    <x-icon name="package" class="h-4 w-4" />
                    <span>Master Barang</span>
                </a>
            @else
                <a href="{{ route('gudang.barang-masuk') }}" wire:navigate class="btn btn-primary min-h-[40px] cursor-pointer">
                    <x-icon name="plus" class="h-4 w-4" />
                    <span>Catat Barang Masuk</span>
                </a>
            @endif
        </x-admin.dashboard-greeting>
    </div>

    <!-- Baris 1: 4 Kartu Metrik Utama (Asli dari Database) -->
    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4">
        <div data-gsap-card class="card p-4 transition-colors hover:border-primary/40">
            <div class="flex items-center justify-between gap-2">
                <p class="truncate text-xs font-medium text-muted-foreground">Total Drum Diterima</p>
                <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-info-soft text-info">
                    <x-icon name="arrow-down-left" class="h-4 w-4" />
                </span>
            </div>
            <h3 class="mt-2 text-2xl font-semibold leading-tight tabular-nums text-foreground">
                <x-animated-number :value="$totalDrumDiterima" />
            </h3>
            <div class="mt-3 flex items-center justify-between border-t pt-2.5 text-xs">
                <span class="font-medium text-foreground">{{ number_format($totalTransaksiMasuk, 0, ',', '.') }} transaksi</span>
                <span class="text-muted-foreground">{{ number_format($totalDrumRetur, 0, ',', '.') }} retur</span>
            </div>
        </div>

        <div data-gsap-card class="card p-4 transition-colors hover:border-primary/40">
            <div class="flex items-center justify-between gap-2">
                <p class="truncate text-xs font-medium text-muted-foreground">Sedang Diproses</p>
                <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-warning-soft text-warning">
                    <x-icon name="layers" class="h-4 w-4" />
                </span>
            </div>
            <h3 class="mt-2 text-2xl font-semibold leading-tight tabular-nums text-foreground">
                <x-animated-number :value="$totalSedangDiproses" />
            </h3>
            <div class="mt-3 flex items-center justify-between border-t pt-2.5 text-xs">
                <span class="font-medium text-foreground">{{ number_format($totalSelesaiDiproses, 0, ',', '.') }} selesai</span>
                <span class="text-muted-foreground">Tahap rekondisi</span>
            </div>
        </div>

        <div data-gsap-card class="card p-4 transition-colors hover:border-primary/40">
            <div class="flex items-center justify-between gap-2">
                <p class="truncate text-xs font-medium text-muted-foreground">Drum Rusak Proses</p>
                <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-danger-soft text-danger">
                    <x-icon name="triangle-alert" class="h-4 w-4" />
                </span>
            </div>
            <h3 class="mt-2 text-2xl font-semibold leading-tight tabular-nums text-foreground">
                <x-animated-number :value="$totalDrumRusak" />
            </h3>
            <div class="mt-3 flex items-center justify-between border-t pt-2.5 text-xs">
                <span class="font-medium text-danger">Gagal saat proses</span>
                <span class="text-muted-foreground">Terpisah dari retur</span>
            </div>
        </div>

        @if ($isOwner)
            <div data-gsap-card class="card p-4 transition-colors hover:border-primary/40">
                <div class="flex items-center justify-between gap-2">
                    <p class="truncate text-xs font-medium text-muted-foreground">Estimasi Nilai Jasa</p>
                    <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-success-soft text-success">
                        <x-icon name="trending-up" class="h-4 w-4" />
                    </span>
                </div>
                <h3 class="mt-2 text-xl font-semibold leading-tight tabular-nums text-foreground sm:text-2xl">
                    Rp {{ number_format($estimasiNilaiJasa, 0, ',', '.') }}
                </h3>
                <div class="mt-3 flex items-center justify-between border-t pt-2.5 text-xs">
                    <span class="font-medium text-foreground">{{ $totalMasterBarang }} jenis drum</span>
                    <span class="text-muted-foreground">{{ $totalMasterPemasok }} pemasok</span>
                </div>
            </div>
        @else
            <div data-gsap-card class="card p-4 transition-colors hover:border-primary/40">
                <div class="flex items-center justify-between gap-2">
                    <p class="truncate text-xs font-medium text-muted-foreground">Referensi Master Aktif</p>
                    <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-success-soft text-success">
                        <x-icon name="package" class="h-4 w-4" />
                    </span>
                </div>
                <h3 class="mt-2 text-2xl font-semibold leading-tight tabular-nums text-foreground">
                    {{ $totalMasterBarang }} Jenis
                </h3>
                <div class="mt-3 flex items-center justify-between border-t pt-2.5 text-xs">
                    <span class="font-medium text-foreground">{{ $totalMasterPemasok }} pemasok terdaftar</span>
                    <span class="text-muted-foreground">Dikelola Owner</span>
                </div>
            </div>
        @endif
    </div>

    <!-- Baris 2: Grafik 8 Hari Terakhir (2 kolom) + Distribusi 4 Tahap Proses (1 kolom) -->
    <div class="grid grid-cols-1 gap-6 lg:grid-cols-3">
        <div
            data-gsap-panel
            x-data="{
                activeIdx: null,
                showMasuk: true,
                showProses: true,
                showRusak: true,
                days: @js($trackerData)
            }"
            class="card flex flex-col justify-between p-5 lg:col-span-2"
        >
            <div class="mb-4 flex flex-col justify-between gap-3 sm:flex-row sm:items-center">
                <div class="min-w-0">
                    <h2 class="text-sm font-semibold text-foreground">Volume Barang Masuk &amp; Proses Drum (8 Hari Terakhir)</h2>
                    <p class="mt-0.5 text-xs text-muted-foreground">Arahkan kursor atau ketuk titik tanggal untuk rincian harian</p>
                </div>
                <div class="flex flex-wrap items-center gap-3 text-xs text-muted-foreground">
                    <button type="button" @click="showMasuk = !showMasuk" :class="showMasuk ? 'opacity-100 font-medium text-foreground' : 'opacity-40'" class="inline-flex cursor-pointer items-center gap-1.5 transition">
                        <span class="h-2.5 w-2.5 rounded-full bg-[#2563EB]"></span>
                        <span>Masuk</span>
                    </button>
                    <button type="button" @click="showProses = !showProses" :class="showProses ? 'opacity-100 font-medium text-foreground' : 'opacity-40'" class="inline-flex cursor-pointer items-center gap-1.5 transition">
                        <span class="h-2.5 w-2.5 rounded-full bg-[#10B981]"></span>
                        <span>Diproses</span>
                    </button>
                    <button type="button" @click="showRusak = !showRusak" :class="showRusak ? 'opacity-100 font-medium text-foreground' : 'opacity-40'" class="inline-flex cursor-pointer items-center gap-1.5 transition">
                        <span class="h-2.5 w-2.5 rounded-full bg-[#EF4444]"></span>
                        <span>Rusak</span>
                    </button>
                </div>
            </div>

            <div class="relative w-full select-none pt-1" @mouseleave="activeIdx = null">
                <div
                    x-show="activeIdx !== null"
                    x-cloak
                    x-transition.opacity.duration.150ms
                    :style="activeIdx !== null ? (activeIdx > 4 ? 'right: ' + (100 - days[activeIdx].pctX + 3) + '%; left: auto;' : 'left: ' + Math.max(6, days[activeIdx].pctX + 3) + '%;') : ''"
                    class="pointer-events-none absolute top-2 z-20 w-48 rounded-xl border bg-popover p-3 text-xs text-popover-foreground shadow-lg"
                >
                    <template x-if="activeIdx !== null">
                        <div class="space-y-1.5">
                            <div class="border-b pb-1.5 text-[11px] font-semibold text-muted-foreground" x-text="days[activeIdx].fullDate"></div>
                            <div class="flex items-center justify-between" x-show="showMasuk">
                                <span class="text-muted-foreground">Barang Masuk</span>
                                <span class="font-semibold tabular-nums text-foreground" x-text="days[activeIdx].masuk + ' unit'"></span>
                            </div>
                            <div class="flex items-center justify-between" x-show="showProses">
                                <span class="text-muted-foreground">Diproses</span>
                                <span class="font-semibold tabular-nums text-foreground" x-text="days[activeIdx].proses + ' unit'"></span>
                            </div>
                            <div class="flex items-center justify-between" x-show="showRusak">
                                <span class="text-muted-foreground">Rusak Proses</span>
                                <span class="font-semibold tabular-nums text-danger" x-text="days[activeIdx].rusak + ' unit'"></span>
                            </div>
                        </div>
                    </template>
                </div>

                <svg viewBox="0 0 640 205" class="h-52 w-full overflow-visible">
                    <defs>
                        <linearGradient id="gradMasukPkdi" x1="0" y1="0" x2="0" y2="1">
                            <stop offset="0%" stop-color="#2563EB" stop-opacity="0.18" />
                            <stop offset="100%" stop-color="#2563EB" stop-opacity="0.0" />
                        </linearGradient>
                        <linearGradient id="gradProsesPkdi" x1="0" y1="0" x2="0" y2="1">
                            <stop offset="0%" stop-color="#10B981" stop-opacity="0.18" />
                            <stop offset="100%" stop-color="#10B981" stop-opacity="0.0" />
                        </linearGradient>
                    </defs>

                    @foreach ([1, 0.75, 0.5, 0.25, 0] as $ratio)
                        @php
                            $yPos = round(176 - ($ratio * 158), 1);
                            $yVal = (int) round($yMax * $ratio);
                        @endphp
                        <line x1="42" y1="{{ $yPos }}" x2="620" y2="{{ $yPos }}" stroke="currentColor" class="text-border" stroke-width="1" />
                        <text x="34" y="{{ $yPos + 4 }}" text-anchor="end" class="fill-muted-foreground text-[10px] font-medium">{{ $yVal }}</text>
                    @endforeach

                    @foreach ($chartMasuk['points'] as $idx => $pt)
                        <text
                            x="{{ $pt['x'] }}"
                            y="196"
                            text-anchor="middle"
                            :class="activeIdx === {{ $idx }} ? 'fill-primary font-bold' : 'fill-muted-foreground font-medium'"
                            class="text-[10px] transition-colors"
                        >{{ $xLabels[$idx] }}</text>
                    @endforeach

                    <path x-show="showMasuk" d="{{ $chartMasuk['area'] }}" fill="url(#gradMasukPkdi)" />
                    <path x-show="showProses" d="{{ $chartProses['area'] }}" fill="url(#gradProsesPkdi)" />

                    <path x-show="showMasuk" d="{{ $chartMasuk['line'] }}" fill="none" stroke="#2563EB" stroke-width="2.2" stroke-linecap="round" />
                    <path x-show="showProses" d="{{ $chartProses['line'] }}" fill="none" stroke="#10B981" stroke-width="2.2" stroke-linecap="round" />
                    <path x-show="showRusak" d="{{ $chartRusak['line'] }}" fill="none" stroke="#EF4444" stroke-width="1.8" stroke-dasharray="4 3" stroke-linecap="round" />

                    @foreach ($chartMasuk['points'] as $idx => $pt)
                        <circle x-show="showMasuk" cx="{{ $pt['x'] }}" cy="{{ $pt['y'] }}" :r="activeIdx === {{ $idx }} ? 5 : 3.2" fill="#2563EB" stroke="hsl(var(--card))" stroke-width="1.5" />
                    @endforeach

                    @foreach ($chartProses['points'] as $idx => $pt)
                        <circle x-show="showProses" cx="{{ $pt['x'] }}" cy="{{ $pt['y'] }}" :r="activeIdx === {{ $idx }} ? 5 : 3.2" fill="#10B981" stroke="hsl(var(--card))" stroke-width="1.5" />
                    @endforeach

                    @foreach ($chartMasuk['points'] as $idx => $pt)
                        @php
                            $colWidth = 72;
                            $rectX = max(36, round($pt['x'] - ($colWidth / 2), 1));
                        @endphp
                        <rect
                            x="{{ $rectX }}"
                            y="10"
                            width="{{ $colWidth }}"
                            height="185"
                            fill="transparent"
                            class="cursor-pointer"
                            @mouseenter="activeIdx = {{ $idx }}"
                            @click="activeIdx = activeIdx === {{ $idx }} ? null : {{ $idx }}"
                        />
                    @endforeach
                </svg>
            </div>
        </div>

        <!-- Ringkasan 4 Tahap Rekondisi -->
        <div data-gsap-panel class="card flex flex-col justify-between p-5">
            <div>
                <h2 class="text-sm font-semibold text-foreground">Distribusi 4 Tahap Proses</h2>
                <p class="mt-0.5 text-xs text-muted-foreground">Akumulasi unit pada lini rekondisi drum</p>

                <div class="mt-5 space-y-4">
                    @php
                        $stages = [
                            ['label' => 'Penyortiran', 'val' => $tahapSummary['penyortiran'], 'bar' => 'bg-blue-600'],
                            ['label' => 'Peniupan (Denting)', 'val' => $tahapSummary['peniupan'], 'bar' => 'bg-amber-500'],
                            ['label' => 'Pencucian', 'val' => $tahapSummary['pencucian'], 'bar' => 'bg-cyan-600'],
                            ['label' => 'Pengecatan', 'val' => $tahapSummary['pengecatan'], 'bar' => 'bg-emerald-600'],
                        ];
                    @endphp
                    @foreach ($stages as $stage)
                        @php $pct = (int) round(($stage['val'] / $totalUnitTerproses) * 100); @endphp
                        <div class="space-y-1.5">
                            <div class="flex items-center justify-between text-xs">
                                <span class="font-medium text-foreground">{{ $stage['label'] }}</span>
                                <span class="tabular-nums text-muted-foreground">{{ number_format($stage['val'], 0, ',', '.') }} unit ({{ $pct }}%)</span>
                            </div>
                            <div class="h-2 w-full overflow-hidden rounded-full bg-muted">
                                <div class="h-full rounded-full {{ $stage['bar'] }} transition-all duration-500" style="width: {{ $pct }}%"></div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            @if ($isOwner)
                <div class="mt-6 flex items-center justify-between border-t pt-3.5 text-xs">
                    <span class="text-muted-foreground">Akun aktif terdaftar</span>
                    <a href="{{ route('owner.pengguna') }}" wire:navigate class="font-semibold text-primary hover:underline">
                        {{ $totalPenggunaAktif }} Pengguna
                    </a>
                </div>
            @else
                <div class="mt-6 border-t pt-3.5">
                    <a href="{{ route('gudang.proses-drum') }}" wire:navigate class="btn btn-outline w-full min-h-[40px] cursor-pointer text-xs">
                        <span>Buka Halaman Proses Drum</span>
                    </a>
                </div>
            @endif
        </div>
    </div>

    <!-- Baris 3: Barang Masuk Terbaru & Proses Drum Terbaru -->
    <div class="grid grid-cols-1 gap-6 lg:grid-cols-2">
        <!-- Barang Masuk Terbaru -->
        <div data-gsap-panel class="card overflow-hidden">
            <div class="flex items-center justify-between border-b px-5 py-3.5">
                <div>
                    <h2 class="text-sm font-semibold text-foreground">Transaksi Barang Masuk Terbaru</h2>
                    <p class="text-xs text-muted-foreground">Kedatangan drum terakhir beserta retur sortir</p>
                </div>
                <a href="{{ route($isOwner ? 'owner.barang-masuk' : 'gudang.barang-masuk') }}" wire:navigate class="text-xs font-semibold text-primary hover:underline">
                    Lihat Semua
                </a>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs">
                    <thead class="border-b bg-muted/50 text-[11px] font-semibold uppercase tracking-wide text-muted-foreground">
                        <tr>
                            <th class="px-4 py-2.5 whitespace-nowrap">Kode</th>
                            <th class="px-4 py-2.5 whitespace-nowrap">Pemasok</th>
                            <th class="px-4 py-2.5 whitespace-nowrap">Tanggal</th>
                            <th class="px-4 py-2.5 text-right whitespace-nowrap">Diterima</th>
                            <th class="px-4 py-2.5 text-right whitespace-nowrap">Retur</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y">
                        @forelse ($latestMasuk as $bm)
                            <tr class="transition-colors hover:bg-muted/40">
                                <td class="px-4 py-3 font-mono font-semibold text-foreground whitespace-nowrap">{{ $bm->kode_transaksi }}</td>
                                <td class="px-4 py-3 text-foreground">
                                    <span class="block max-w-[180px] truncate font-medium">{{ $bm->pemasok?->nama_pemasok ?? '-' }}</span>
                                    <span class="text-[11px] text-muted-foreground">{{ $bm->details->count() }} jenis drum</span>
                                </td>
                                <td class="px-4 py-3 tabular-nums text-muted-foreground whitespace-nowrap">{{ $bm->tgl_masuk?->format('d/m/Y') }}</td>
                                <td class="px-4 py-3 text-right font-semibold tabular-nums text-foreground whitespace-nowrap">{{ number_format($bm->total_diterima, 0, ',', '.') }}</td>
                                <td class="px-4 py-3 text-right tabular-nums whitespace-nowrap {{ $bm->total_retur > 0 ? 'font-semibold text-danger' : 'text-muted-foreground' }}">
                                    {{ number_format($bm->total_retur, 0, ',', '.') }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-4 py-8 text-center text-xs text-muted-foreground">
                                    Belum ada transaksi barang masuk yang tercatat.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Proses Drum Terbaru -->
        <div data-gsap-panel class="card overflow-hidden">
            <div class="flex items-center justify-between border-b px-5 py-3.5">
                <div>
                    <h2 class="text-sm font-semibold text-foreground">Aktivitas Proses Drum Terbaru</h2>
                    <p class="text-xs text-muted-foreground">Progres pengerjaan rekondisi berdasarkan barang masuk</p>
                </div>
                <a href="{{ route($isOwner ? 'owner.proses-drum' : 'gudang.proses-drum') }}" wire:navigate class="text-xs font-semibold text-primary hover:underline">
                    Lihat Semua
                </a>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs">
                    <thead class="border-b bg-muted/50 text-[11px] font-semibold uppercase tracking-wide text-muted-foreground">
                        <tr>
                            <th class="px-4 py-2.5 whitespace-nowrap">Kode Proses</th>
                            <th class="px-4 py-2.5 whitespace-nowrap">Tahap</th>
                            <th class="px-4 py-2.5 text-right whitespace-nowrap">Diproses</th>
                            <th class="px-4 py-2.5 text-right whitespace-nowrap">Rusak</th>
                            <th class="px-4 py-2.5 whitespace-nowrap">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y">
                        @forelse ($latestProses as $pr)
                            <tr class="transition-colors hover:bg-muted/40">
                                <td class="px-4 py-3 whitespace-nowrap">
                                    <span class="block font-mono font-semibold text-foreground">{{ $pr->kode_proses }}</span>
                                    <span class="text-[11px] text-muted-foreground">{{ $pr->barangMasuk?->kode_transaksi ?? '-' }}</span>
                                </td>
                                <td class="px-4 py-3 whitespace-nowrap">
                                    <span class="font-medium text-foreground">{{ $pr->label_tahap }}</span>
                                    <span class="block text-[11px] text-muted-foreground">{{ $pr->tgl_proses?->format('d/m/Y') }}</span>
                                </td>
                                <td class="px-4 py-3 text-right font-semibold tabular-nums text-foreground whitespace-nowrap">{{ number_format($pr->jumlah_diproses, 0, ',', '.') }}</td>
                                <td class="px-4 py-3 text-right tabular-nums whitespace-nowrap {{ $pr->jumlah_rusak > 0 ? 'font-semibold text-danger' : 'text-muted-foreground' }}">
                                    {{ number_format($pr->jumlah_rusak, 0, ',', '.') }}
                                </td>
                                <td class="px-4 py-3 whitespace-nowrap">
                                    @if ($pr->status_proses === 'selesai')
                                        <span class="badge badge-success">Selesai</span>
                                    @else
                                        <span class="badge badge-warning">Dalam Proses</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-4 py-8 text-center text-xs text-muted-foreground">
                                    Belum ada catatan proses rekondisi drum.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
