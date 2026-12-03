<?php

namespace App\Livewire;

use App\Models\Barang;
use App\Models\BarangMasuk;
use App\Models\DetailBarangMasuk;
use App\Models\Pemasok;
use App\Models\Pengguna;
use App\Models\ProsesDrum;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('layouts.app')]
class DashboardUtama extends Component
{
    public function render()
    {
        $isOwner = auth()->user()?->isOwner() ?? false;

        $totalTransaksiMasuk = BarangMasuk::count();
        $totalDrumDiterima = (int) DetailBarangMasuk::sum('jumlah_diterima');
        $totalDrumRetur = (int) DetailBarangMasuk::sum('jumlah_retur');

        $totalSedangDiproses = (int) ProsesDrum::where('status_proses', 'dalam_proses')->sum('jumlah_diproses');
        $totalSelesaiDiproses = (int) ProsesDrum::where('status_proses', 'selesai')->sum('jumlah_diproses');
        $totalDrumRusak = (int) ProsesDrum::sum('jumlah_rusak');

        $totalMasterBarang = Barang::count();
        $totalMasterPemasok = Pemasok::count();
        $totalPenggunaAktif = Pengguna::where('status_akun', 'aktif')->count();

        // Estimasi nilai jasa dari total drum diterima x harga_jasa master barang
        $estimasiNilaiJasa = (int) DetailBarangMasuk::query()
            ->join('barang', 'barang.id_barang', '=', 'detail_barang_masuk.id_barang')
            ->selectRaw('COALESCE(SUM(detail_barang_masuk.jumlah_diterima * barang.harga_jasa), 0) as total')
            ->value('total');

        $latestMasuk = BarangMasuk::with(['pemasok', 'pengguna', 'details.barang'])
            ->latest('tgl_masuk')
            ->latest('id_barang_masuk')
            ->take(5)
            ->get();

        $latestProses = ProsesDrum::with(['barangMasuk.pemasok'])
            ->latest('tgl_proses')
            ->latest('id_proses')
            ->take(5)
            ->get();

        // Data 8 Hari Terakhir Real-Time untuk Grafik Operasional Gudang
        $chartDates = collect(range(7, 0))->map(fn ($i) => now()->subDays($i));
        $startDate = now()->subDays(7)->toDateString();

        $rawMasuk = BarangMasuk::whereDate('tgl_masuk', '>=', $startDate)
            ->selectRaw('DATE(tgl_masuk) as tgl, SUM(total_jumlah) as total')
            ->groupBy('tgl')
            ->pluck('total', 'tgl');

        $rawProses = ProsesDrum::whereDate('tgl_proses', '>=', $startDate)
            ->selectRaw('DATE(tgl_proses) as tgl, SUM(jumlah_diproses) as diproses, SUM(jumlah_rusak) as rusak')
            ->groupBy('tgl')
            ->get()
            ->keyBy('tgl');

        $seriesMasuk = [];
        $seriesProses = [];
        $seriesRusak = [];
        $xLabels = [];
        $fullDateLabels = [];

        foreach ($chartDates as $dateObj) {
            $dateStr = $dateObj->toDateString();
            $xLabels[] = $dateObj->locale('id')->isoFormat('D MMM');
            $fullDateLabels[] = $dateObj->locale('id')->isoFormat('dddd, D MMMM Y');

            $seriesMasuk[] = (int) ($rawMasuk[$dateStr] ?? 0);
            $seriesProses[] = (int) ($rawProses[$dateStr]->diproses ?? 0);
            $seriesRusak[] = (int) ($rawProses[$dateStr]->rusak ?? 0);
        }

        $peakVal = max(50, max($seriesMasuk), max($seriesProses), max($seriesRusak));
        $yMax = (int) (ceil(($peakVal * 1.15) / 25) * 25);

        $buildSmoothChart = function (array $values, int $maxVal, float $visualOffsetPx = 0.0) {
            $leftX = 42;
            $rightX = 620;
            $topY = 18;
            $bottomY = 176;
            $count = count($values);
            $stepX = ($rightX - $leftX) / max(1, $count - 1);

            $pts = [];
            foreach ($values as $i => $val) {
                $x = round($leftX + ($i * $stepX), 1);
                $ratio = $maxVal > 0 ? min(1, max(0, $val / $maxVal)) : 0;
                $rawY = $bottomY - ($ratio * ($bottomY - $topY));
                $y = round($val > 0 ? $rawY + $visualOffsetPx : $bottomY, 1);
                $pts[] = ['x' => $x, 'y' => $y, 'val' => $val];
            }

            $path = 'M '.$pts[0]['x'].','.$pts[0]['y'];
            for ($i = 0; $i < $count - 1; $i++) {
                $p0 = $pts[$i];
                $p1 = $pts[$i + 1];
                $midX = round(($p0['x'] + $p1['x']) / 2, 1);
                $path .= ' C '.$midX.','.$p0['y'].' '.$midX.','.$p1['y'].' '.$p1['x'].','.$p1['y'];
            }

            $area = $path.' L '.$pts[$count - 1]['x'].','.$bottomY.' L '.$pts[0]['x'].','.$bottomY.' Z';

            return ['line' => $path, 'area' => $area, 'points' => $pts];
        };

        $chartMasuk = $buildSmoothChart($seriesMasuk, $yMax, -2.0);
        $chartProses = $buildSmoothChart($seriesProses, $yMax, 0.0);
        $chartRusak = $buildSmoothChart($seriesRusak, $yMax, 2.0);

        $trackerData = [];
        foreach ($xLabels as $idx => $shortLabel) {
            $trackerData[] = [
                'shortDate' => $shortLabel,
                'fullDate' => $fullDateLabels[$idx],
                'pctX' => round((($chartMasuk['points'][$idx]['x'] - 42) / (620 - 42)) * 100, 1),
                'masuk' => $seriesMasuk[$idx],
                'proses' => $seriesProses[$idx],
                'rusak' => $seriesRusak[$idx],
            ];
        }

        // Ringkasan 4 tahap proses
        $tahapSummary = [
            'penyortiran' => (int) ProsesDrum::where('tahap_proses', 'penyortiran')->sum('jumlah_diproses'),
            'peniupan' => (int) ProsesDrum::where('tahap_proses', 'peniupan')->sum('jumlah_diproses'),
            'pencucian' => (int) ProsesDrum::where('tahap_proses', 'pencucian')->sum('jumlah_diproses'),
            'pengecatan' => (int) ProsesDrum::where('tahap_proses', 'pengecatan')->sum('jumlah_diproses'),
        ];

        $totalUnitTerproses = max(1, array_sum($tahapSummary));

        return view('livewire.dashboard-utama', compact(
            'isOwner',
            'totalTransaksiMasuk',
            'totalDrumDiterima',
            'totalDrumRetur',
            'totalSedangDiproses',
            'totalSelesaiDiproses',
            'totalDrumRusak',
            'totalMasterBarang',
            'totalMasterPemasok',
            'totalPenggunaAktif',
            'estimasiNilaiJasa',
            'latestMasuk',
            'latestProses',
            'chartMasuk',
            'chartProses',
            'chartRusak',
            'trackerData',
            'xLabels',
            'yMax',
            'tahapSummary',
            'totalUnitTerproses',
        ));
    }
}
