<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ProsesDrum extends Model
{
    use HasFactory;

    protected $table = 'proses_drum';

    protected $primaryKey = 'id_proses';

    protected $fillable = [
        'id_barang_masuk',
        'tgl_proses',
        'tahap_proses',
        'jumlah_diproses',
        'jumlah_rusak',
        'status_proses',
        'catatan',
    ];

    protected function casts(): array
    {
        return [
            'tgl_proses' => 'date',
            'jumlah_diproses' => 'integer',
            'jumlah_rusak' => 'integer',
        ];
    }

    public function getKodeProsesAttribute(): string
    {
        $ym = $this->tgl_proses ? $this->tgl_proses->format('Ym') : date('Ym');

        return 'PR-'.$ym.'-'.str_pad((string) $this->id_proses, 3, '0', STR_PAD_LEFT);
    }

    public function getLabelTahapAttribute(): string
    {
        return match ($this->tahap_proses) {
            'penyortiran' => 'Penyortiran',
            'peniupan' => 'Peniupan (Denting)',
            'pencucian' => 'Pencucian',
            'pengecatan' => 'Pengecatan',
            default => ucfirst((string) $this->tahap_proses),
        };
    }

    public function getJumlahLayakAttribute(): int
    {
        return max(0, (int) $this->jumlah_diproses - (int) $this->jumlah_rusak);
    }

    public function barangMasuk(): BelongsTo
    {
        return $this->belongsTo(BarangMasuk::class, 'id_barang_masuk', 'id_barang_masuk');
    }
}
