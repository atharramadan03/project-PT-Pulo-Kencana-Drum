<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class BarangMasuk extends Model
{
    use HasFactory;

    protected $table = 'barang_masuk';

    protected $primaryKey = 'id_barang_masuk';

    protected $fillable = [
        'id_pengguna',
        'id_pemasok',
        'tgl_masuk',
        'total_jumlah',
        'keterangan',
    ];

    protected function casts(): array
    {
        return [
            'tgl_masuk' => 'date',
            'total_jumlah' => 'integer',
        ];
    }

    public function getKodeTransaksiAttribute(): string
    {
        $ym = $this->tgl_masuk ? $this->tgl_masuk->format('Ym') : date('Ym');

        return 'BM-'.$ym.'-'.str_pad((string) $this->id_barang_masuk, 3, '0', STR_PAD_LEFT);
    }

    public function pengguna(): BelongsTo
    {
        return $this->belongsTo(Pengguna::class, 'id_pengguna', 'id_pengguna');
    }

    public function pemasok(): BelongsTo
    {
        return $this->belongsTo(Pemasok::class, 'id_pemasok', 'id_pemasok');
    }

    public function barang(): BelongsToMany
    {
        return $this->belongsToMany(Barang::class, 'detail_barang_masuk', 'id_barang_masuk', 'id_barang')
            ->withPivot(['jumlah_diterima', 'jumlah_retur']);
    }

    public function details(): HasMany
    {
        return $this->hasMany(DetailBarangMasuk::class, 'id_barang_masuk', 'id_barang_masuk');
    }

    public function prosesDrum(): HasMany
    {
        return $this->hasMany(ProsesDrum::class, 'id_barang_masuk', 'id_barang_masuk');
    }

    public function getTotalDiterimaAttribute(): int
    {
        if ($this->relationLoaded('details')) {
            return (int) $this->details->sum('jumlah_diterima');
        }

        return (int) $this->details()->sum('jumlah_diterima');
    }

    public function getTotalReturAttribute(): int
    {
        if ($this->relationLoaded('details')) {
            return (int) $this->details->sum('jumlah_retur');
        }

        return (int) $this->details()->sum('jumlah_retur');
    }
}
