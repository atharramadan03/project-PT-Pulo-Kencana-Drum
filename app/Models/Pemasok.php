<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Pemasok extends Model
{
    use HasFactory;

    protected $table = 'pemasok';

    protected $primaryKey = 'id_pemasok';

    protected $fillable = [
        'nama_pemasok',
        'alamat',
        'no_telepon',
    ];

    public function getKodePemasokAttribute(): string
    {
        return 'PMK-'.str_pad((string) $this->id_pemasok, 3, '0', STR_PAD_LEFT);
    }

    public function barangMasuk(): HasMany
    {
        return $this->hasMany(BarangMasuk::class, 'id_pemasok', 'id_pemasok');
    }
}
