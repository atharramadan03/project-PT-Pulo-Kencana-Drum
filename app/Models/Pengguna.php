<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class Pengguna extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    protected static function newFactory(): UserFactory
    {
        return UserFactory::new();
    }

    protected $table = 'pengguna';

    protected $primaryKey = 'id_pengguna';

    protected $fillable = [
        'nama_pengguna',
        'username',
        'email',
        'password',
        'level_akses',
        'status_akun',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    /**
     * Alias kompatibilitas `name` <-> `nama_pengguna`
     */
    protected function name(): Attribute
    {
        return Attribute::make(
            get: fn () => $this->nama_pengguna,
            set: fn (string $value) => ['nama_pengguna' => $value],
        );
    }

    /**
     * Alias kompatibilitas `role` <-> `level_akses`
     */
    protected function role(): Attribute
    {
        return Attribute::make(
            get: fn () => $this->level_akses,
            set: fn (string $value) => ['level_akses' => $value],
        );
    }

    public function isOwner(): bool
    {
        return $this->level_akses === 'owner';
    }

    public function isGudang(): bool
    {
        return $this->level_akses === 'gudang';
    }

    public function getLabelLevelAttribute(): string
    {
        return $this->level_akses === 'owner' ? 'Owner' : 'Admin Gudang';
    }

    public function getInitialsAttribute(): string
    {
        $parts = collect(preg_split('/\s+/', trim((string) $this->nama_pengguna)) ?: [])
            ->filter()
            ->take(2)
            ->map(fn ($p) => mb_strtoupper(mb_substr($p, 0, 1)))
            ->implode('');

        return $parts !== '' ? $parts : 'PK';
    }

    public function barangMasuk(): HasMany
    {
        return $this->hasMany(BarangMasuk::class, 'id_pengguna', 'id_pengguna');
    }
}
