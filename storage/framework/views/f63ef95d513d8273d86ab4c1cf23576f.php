<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Gudang Drum - PT Pulo Kencana Drum Industri</title>
    <style>
        @page { margin: 1.4cm 1.5cm; font-family: Arial, Helvetica, sans-serif; font-size: 9pt; color: #1e293b; }
        body { font-family: Arial, Helvetica, sans-serif; font-size: 9pt; line-height: 1.4; color: #1e293b; }
        .kop { width: 100%; border-bottom: 2px solid #0f172a; padding-bottom: 8px; margin-bottom: 14px; }
        .company { font-size: 13pt; font-weight: bold; color: #0f172a; text-transform: uppercase; }
        .sub { font-size: 8pt; color: #64748b; }
        .title { text-align: center; font-size: 11.5pt; font-weight: bold; text-transform: uppercase; margin: 10px 0 3px; }
        .period { text-align: center; font-size: 8.5pt; color: #475569; margin-bottom: 14px; }
        .summary { width: 100%; border-collapse: collapse; margin-bottom: 14px; }
        .summary td { border: 1px solid #cbd5e1; padding: 7px; text-align: center; background: #f8fafc; width: 25%; }
        .summary-label { font-size: 7.5pt; text-transform: uppercase; color: #64748b; font-weight: bold; }
        .summary-val { font-size: 11.5pt; font-weight: bold; color: #0f172a; margin-top: 2px; }
        .section { font-size: 9.5pt; font-weight: bold; text-transform: uppercase; border-bottom: 1px solid #94a3b8; padding-bottom: 3px; margin: 14px 0 8px; }
        table.data { width: 100%; border-collapse: collapse; margin-bottom: 12px; font-size: 8pt; }
        table.data th { background: #f1f5f9; border: 1px solid #cbd5e1; padding: 5px; text-align: left; font-size: 7.5pt; text-transform: uppercase; }
        table.data td { border: 1px solid #cbd5e1; padding: 4px 5px; vertical-align: top; }
        .right { text-align: right; }
        .center { text-align: center; }
        .ttd { width: 100%; margin-top: 24px; page-break-inside: avoid; }
        .ttd td { width: 50%; text-align: center; vertical-align: top; }
    </style>
</head>
<body>
    <table class="kop">
        <tr>
            <td>
                <div class="company">PT Pulo Kencana Drum Industri</div>
                <div class="sub">Sistem Manajemen Gudang &amp; Rekondisi Drum Industri</div>
            </td>
            <td class="right sub">
                Dicetak: <?php echo e($generatedAt); ?><br>
                Oleh: <?php echo e($dicetakOleh); ?>

            </td>
        </tr>
    </table>

    <div class="title">Laporan Rekapitulasi Operasional Gudang</div>
    <div class="period">Periode: <?php echo e($startDate); ?> s.d. <?php echo e($endDate); ?></div>

    <table class="summary">
        <tr>
            <td>
                <div class="summary-label">Drum Diterima</div>
                <div class="summary-val"><?php echo e(number_format($metrics['total_diterima'], 0, ',', '.')); ?> unit</div>
            </td>
            <td>
                <div class="summary-label">Drum Diretur</div>
                <div class="summary-val"><?php echo e(number_format($metrics['total_retur'], 0, ',', '.')); ?> unit</div>
            </td>
            <td>
                <div class="summary-label">Diproses / Rusak</div>
                <div class="summary-val"><?php echo e(number_format($metrics['total_diproses'], 0, ',', '.')); ?> / <?php echo e(number_format($metrics['total_rusak'], 0, ',', '.')); ?></div>
            </td>
            <td>
                <div class="summary-label">Estimasi Nilai Jasa</div>
                <div class="summary-val">Rp <?php echo e(number_format($metrics['estimasi_nilai'], 0, ',', '.')); ?></div>
            </td>
        </tr>
    </table>

    <div class="section">1. Daftar Transaksi Barang Masuk &amp; Retur</div>
    <table class="data">
        <thead>
            <tr>
                <th class="center">No</th>
                <th>Kode</th>
                <th>Tanggal</th>
                <th>Pemasok</th>
                <th>Petugas</th>
                <th class="right">Diterima</th>
                <th class="right">Retur</th>
            </tr>
        </thead>
        <tbody>
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $barangMasuk; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i => $bm): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <tr>
                    <td class="center"><?php echo e($i + 1); ?></td>
                    <td><?php echo e($bm->kode_transaksi); ?></td>
                    <td><?php echo e($bm->tgl_masuk?->format('d/m/Y')); ?></td>
                    <td><?php echo e($bm->pemasok?->nama_pemasok ?? '-'); ?></td>
                    <td><?php echo e($bm->pengguna?->nama_pengguna ?? '-'); ?></td>
                    <td class="right"><?php echo e(number_format($bm->total_diterima, 0, ',', '.')); ?></td>
                    <td class="right"><?php echo e(number_format($bm->total_retur, 0, ',', '.')); ?></td>
                </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <tr><td colspan="7" class="center">Tidak ada data barang masuk pada periode ini.</td></tr>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        </tbody>
    </table>

    <div class="section">2. Daftar Proses Rekondisi Drum</div>
    <table class="data">
        <thead>
            <tr>
                <th class="center">No</th>
                <th>Kode Proses</th>
                <th>Barang Masuk</th>
                <th>Tanggal</th>
                <th>Tahap</th>
                <th class="right">Diproses</th>
                <th class="right">Rusak</th>
                <th class="center">Status</th>
            </tr>
        </thead>
        <tbody>
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $prosesList; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i => $pr): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <tr>
                    <td class="center"><?php echo e($i + 1); ?></td>
                    <td><?php echo e($pr->kode_proses); ?></td>
                    <td><?php echo e($pr->barangMasuk?->kode_transaksi ?? '-'); ?></td>
                    <td><?php echo e($pr->tgl_proses?->format('d/m/Y')); ?></td>
                    <td><?php echo e($pr->label_tahap); ?></td>
                    <td class="right"><?php echo e(number_format($pr->jumlah_diproses, 0, ',', '.')); ?></td>
                    <td class="right"><?php echo e(number_format($pr->jumlah_rusak, 0, ',', '.')); ?></td>
                    <td class="center"><?php echo e($pr->status_proses === 'selesai' ? 'Selesai' : 'Dalam Proses'); ?></td>
                </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <tr><td colspan="8" class="center">Tidak ada data proses drum pada periode ini.</td></tr>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        </tbody>
    </table>

    <table class="ttd">
        <tr>
            <td>
                Dilaporkan Oleh,<br><strong>Bagian Gudang</strong>
                <br><br><br><br>
                ( _________________________ )
            </td>
            <td>
                Mengetahui,<br><strong>Owner PT PKDI</strong>
                <br><br><br><br>
                ( _________________________ )
            </td>
        </tr>
    </table>
</body>
</html>
<?php /**PATH C:\Project_Akhir\resources\views/laporan/pdf.blade.php ENDPATH**/ ?>