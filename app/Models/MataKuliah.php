<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class MataKuliah extends Model
{
    use HasFactory;

    protected $fillable = [
        'kode',
        'nama',
        'sks',
        'semester',
        'aktif',
    ];

    protected function casts(): array
    {
        return [
            'aktif' => 'boolean',
        ];
    }

    public function kelasKuliahs(): HasMany
    {
        return $this->hasMany(KelasKuliah::class);
    }

    public function mahasiswas(): BelongsToMany
    {
        return $this->belongsToMany(
            Mahasiswa::class,
            'krs_pivot',
            'mata_kuliah_id',
            'mahasiswa_id',
        )
            ->withPivot(['tahun_akademik', 'semester', 'status'])
            ->withTimestamps();
    }
}
