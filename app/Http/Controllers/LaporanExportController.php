<?php

namespace App\Http\Controllers;

use App\Models\BarangMasuk;
use App\Models\ProsesDrum;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
use ZipArchive;

class LaporanExportController extends Controller
{
    public function exportPdf(Request $request)
    {
        $startDate = $request->query('start_date', now()->startOfMonth()->format('Y-m-d'));
        $endDate = $request->query('end_date', now()->endOfMonth()->format('Y-m-d'));

        $start = Carbon::parse($startDate);
        $end = Carbon::parse($endDate);

        $barangMasuk = BarangMasuk::with(['pemasok', 'pengguna', 'details.barang'])
            ->whereDate('tgl_masuk', '>=', $startDate)
            ->whereDate('tgl_masuk', '<=', $endDate)
            ->orderByDesc('tgl_masuk')
            ->get();

        $prosesList = ProsesDrum::with(['barangMasuk.pemasok'])
            ->whereDate('tgl_proses', '>=', $startDate)
            ->whereDate('tgl_proses', '<=', $endDate)
            ->orderByDesc('tgl_proses')
            ->get();

        $metrics = [
            'total_transaksi' => $barangMasuk->count(),
            'total_diterima' => $barangMasuk->sum(fn ($bm) => $bm->total_diterima),
            'total_retur' => $barangMasuk->sum(fn ($bm) => $bm->total_retur),
            'total_diproses' => (int) $prosesList->sum('jumlah_diproses'),
            'total_rusak' => (int) $prosesList->sum('jumlah_rusak'),
            'estimasi_nilai' => $barangMasuk->sum(fn ($bm) => $bm->details->sum(fn ($d) => (int) $d->jumlah_diterima * (int) ($d->barang?->harga_jasa ?? 0))),
        ];

        $pdf = Pdf::loadView('laporan.pdf', [
            'startDate' => $start->format('d/m/Y'),
            'endDate' => $end->format('d/m/Y'),
            'barangMasuk' => $barangMasuk,
            'prosesList' => $prosesList,
            'metrics' => $metrics,
            'generatedAt' => now()->locale('id')->translatedFormat('d F Y, H:i'),
            'dicetakOleh' => auth()->user()->nama_pengguna.' ('.auth()->user()->label_level.')',
        ])->setPaper('a4', 'portrait');

        return $pdf->download('Laporan-Gudang-PKDI-'.$start->format('Ymd').'-'.$end->format('Ymd').'.pdf');
    }

    public function exportAllExcel(Request $request): BinaryFileResponse
    {
        $startDate = $request->query('start_date', now()->startOfMonth()->format('Y-m-d'));
        $endDate = $request->query('end_date', now()->endOfMonth()->format('Y-m-d'));

        return $this->downloadXlsx([
            ['name' => 'Barang Masuk', 'rows' => $this->getBarangMasukRows($startDate, $endDate)],
            ['name' => 'Proses Drum', 'rows' => $this->getProsesRows($startDate, $endDate)],
        ], 'Rekap-Gudang-PKDI-'.$startDate.'-sd-'.$endDate.'.xlsx');
    }

    public function exportBarangMasukExcel(Request $request): BinaryFileResponse
    {
        $startDate = $request->query('start_date', now()->startOfMonth()->format('Y-m-d'));
        $endDate = $request->query('end_date', now()->endOfMonth()->format('Y-m-d'));

        return $this->downloadXlsx([
            ['name' => 'Barang Masuk', 'rows' => $this->getBarangMasukRows($startDate, $endDate)],
        ], 'Rekap-Barang-Masuk-PKDI-'.$startDate.'-sd-'.$endDate.'.xlsx');
    }

    public function exportProsesExcel(Request $request): BinaryFileResponse
    {
        $startDate = $request->query('start_date', now()->startOfMonth()->format('Y-m-d'));
        $endDate = $request->query('end_date', now()->endOfMonth()->format('Y-m-d'));

        return $this->downloadXlsx([
            ['name' => 'Proses Drum', 'rows' => $this->getProsesRows($startDate, $endDate)],
        ], 'Rekap-Proses-Drum-PKDI-'.$startDate.'-sd-'.$endDate.'.xlsx');
    }

    private function getBarangMasukRows(string $startDate, string $endDate): array
    {
        $rows = [[
            'No',
            'Kode Transaksi',
            'Tanggal Masuk',
            'Pemasok',
            'Petugas Gudang',
            'Rincian Jenis Drum',
            'Jumlah Diterima',
            'Jumlah Retur',
            'Keterangan',
        ]];

        $list = BarangMasuk::with(['pemasok', 'pengguna', 'details.barang'])
            ->whereDate('tgl_masuk', '>=', $startDate)
            ->whereDate('tgl_masuk', '<=', $endDate)
            ->orderByDesc('tgl_masuk')
            ->get();

        foreach ($list as $i => $bm) {
            $detailStr = $bm->details->map(fn ($d) => ($d->barang?->nama_barang ?? '-').' ('.$d->jumlah_diterima.' diterima, '.$d->jumlah_retur.' retur)')->implode('; ');
            $rows[] = [
                $i + 1,
                $bm->kode_transaksi,
                $bm->tgl_masuk?->format('d/m/Y') ?? '-',
                $bm->pemasok?->nama_pemasok ?? '-',
                $bm->pengguna?->nama_pengguna ?? '-',
                $detailStr ?: '-',
                $bm->total_diterima,
                $bm->total_retur,
                $bm->keterangan ?? '-',
            ];
        }

        return $rows;
    }

    private function getProsesRows(string $startDate, string $endDate): array
    {
        $rows = [[
            'No',
            'Kode Proses',
            'Kode Barang Masuk',
            'Pemasok',
            'Tanggal Proses',
            'Tahap Proses',
            'Jumlah Diproses',
            'Jumlah Rusak',
            'Jumlah Layak',
            'Status',
            'Catatan',
        ]];

        $list = ProsesDrum::with(['barangMasuk.pemasok'])
            ->whereDate('tgl_proses', '>=', $startDate)
            ->whereDate('tgl_proses', '<=', $endDate)
            ->orderByDesc('tgl_proses')
            ->get();

        foreach ($list as $i => $pr) {
            $rows[] = [
                $i + 1,
                $pr->kode_proses,
                $pr->barangMasuk?->kode_transaksi ?? '-',
                $pr->barangMasuk?->pemasok?->nama_pemasok ?? '-',
                $pr->tgl_proses?->format('d/m/Y') ?? '-',
                $pr->label_tahap,
                (int) $pr->jumlah_diproses,
                (int) $pr->jumlah_rusak,
                $pr->jumlah_layak,
                $pr->status_proses === 'selesai' ? 'Selesai' : 'Dalam Proses',
                $pr->catatan ?? '-',
            ];
        }

        return $rows;
    }

    /**
     * Generator file .xlsx murni tanpa dependensi eksternal.
     */
    private function downloadXlsx(array $sheets, string $filename): BinaryFileResponse
    {
        $tempFile = tempnam(sys_get_temp_dir(), 'pkdi_xlsx_');
        $zip = new ZipArchive;
        $zip->open($tempFile, ZipArchive::CREATE | ZipArchive::OVERWRITE);

        $contentTypes = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            .'<Types xmlns="http://schemas.openxmlformats.org/package/2006/content-types">'
            .'<Default Extension="rels" ContentType="application/vnd.openxmlformats-package.relationships+xml"/>'
            .'<Default Extension="xml" ContentType="application/xml"/>'
            .'<Override PartName="/xl/workbook.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.sheet.main+xml"/>';

        $workbookSheets = '';
        $workbookRels = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            .'<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">';

        foreach ($sheets as $idx => $sheet) {
            $num = $idx + 1;
            $sheetName = htmlspecialchars(mb_substr($sheet['name'], 0, 31), ENT_XML1);
            $contentTypes .= '<Override PartName="/xl/worksheets/sheet'.$num.'.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.worksheet+xml"/>';
            $workbookSheets .= '<sheet name="'.$sheetName.'" sheetId="'.$num.'" r:id="rId'.$num.'"/>';
            $workbookRels .= '<Relationship Id="rId'.$num.'" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/worksheet" Target="worksheets/sheet'.$num.'.xml"/>';

            $xmlRows = '';
            foreach ($sheet['rows'] as $rIdx => $row) {
                $rowNum = $rIdx + 1;
                $xmlRows .= '<row r="'.$rowNum.'">';
                foreach ($row as $cIdx => $cellVal) {
                    $colLetter = $this->colLetter($cIdx);
                    if (is_int($cellVal) || is_float($cellVal)) {
                        $xmlRows .= '<c r="'.$colLetter.$rowNum.'"><v>'.$cellVal.'</v></c>';
                    } else {
                        $escaped = htmlspecialchars((string) $cellVal, ENT_XML1);
                        $xmlRows .= '<c r="'.$colLetter.$rowNum.'" t="inlineStr"><is><t>'.$escaped.'</t></is></c>';
                    }
                }
                $xmlRows .= '</row>';
            }

            $sheetXml = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
                .'<worksheet xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main"><sheetData>'.$xmlRows.'</sheetData></worksheet>';
            $zip->addFromString('xl/worksheets/sheet'.$num.'.xml', $sheetXml);
        }

        $contentTypes .= '</Types>';
        $workbookRels .= '</Relationships>';

        $workbookXml = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            .'<workbook xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main" xmlns:r="http://schemas.openxmlformats.org/officeDocument/2006/relationships">'
            .'<sheets>'.$workbookSheets.'</sheets></workbook>';

        $rootRels = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            .'<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">'
            .'<Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/officeDocument" Target="xl/workbook.xml"/>'
            .'</Relationships>';

        $zip->addFromString('[Content_Types].xml', $contentTypes);
        $zip->addFromString('_rels/.rels', $rootRels);
        $zip->addFromString('xl/workbook.xml', $workbookXml);
        $zip->addFromString('xl/_rels/workbook.xml.rels', $workbookRels);
        $zip->close();

        return response()->download($tempFile, $filename, [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
        ])->deleteFileAfterSend(true);
    }

    private function colLetter(int $index): string
    {
        $letter = '';
        while ($index >= 0) {
            $letter = chr(($index % 26) + 65).$letter;
            $index = intdiv($index, 26) - 1;
        }

        return $letter;
    }
}
