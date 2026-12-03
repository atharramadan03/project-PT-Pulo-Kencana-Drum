<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Barang extends Model
{
    use HasFactory;

    protected $table = 'barang';

    protected $primaryKey = 'id_barang';

    protected $fillable = [
        'nama_barang',
        'jenis_drum',
        'kapasitas',
        'harga_jasa',
    ];

    protected function casts(): array
    {
        return [
            'harga_jasa' => 'integer',
        ];
    }

    public function getKodeBarangAttribute(): string
    {
        return 'BRG-'.str_pad((string) $this->id_barang, 3, '0', STR_PAD_LEFT);
    }

    public function getFormattedHargaAttribute(): string
    {
        return 'Rp '.number_format((int) $this->harga_jasa, 0, ',', '.');
    }

    public function barangMasuk(): BelongsToMany
    {
        return $this->belongsToMany(BarangMasuk::class, 'detail_barang_masuk', 'id_barang', 'id_barang_masuk')
            ->withPivot(['jumlah_diterima', 'jumlah_retur']);
    }

    public function detailBarangMasuk(): HasMany
    {
        return $this->hasMany(DetailBarangMasuk::class, 'id_barang', 'id_barang');
    }
}
