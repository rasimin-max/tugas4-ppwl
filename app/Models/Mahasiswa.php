<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;

class Mahasiswa extends Model
{
    use HasFactory;

    protected $fillable = [
        'program_studi_id',
        'nim',
        'nama',
        'email',
        'angkatan',
        'aktif',
    ];

    protected function casts(): array
    {
        return [
            'angkatan' => 'integer',
            'aktif' => 'boolean',
        ];
    }

    protected function nama(): Attribute
    {
        return Attribute::make(
            get: fn (string $value): string => $value,
            set: fn (string $value): string => ucwords(strtolower(trim($value))),
        );
    }

    protected function email(): Attribute
    {
        return Attribute::make(
            get: fn (string $value): string => $value,
            set: fn (string $value): string => strtolower(trim($value)),
        );
    }

    protected function identitas(): Attribute
    {
        return Attribute::make(
            get: fn (): string => "{$this->nim} - {$this->nama}",
        );
    }

    protected function statusLabel(): Attribute
    {
        return Attribute::make(
            get: fn (): string => $this->aktif ? 'Aktif' : 'Nonaktif',
        );
    }

    public function scopeAktif(Builder $query): void
    {
        $query->where('aktif', true);
    }

    public function scopeAngkatan(Builder $query, ?int $tahun): void
    {
        $query->when($tahun, fn (Builder $q): Builder => $q->where('angkatan', $tahun));
    }

    public function scopeProgramStudi(Builder $query, ?int $programStudiId): void
    {
        $query->when(
            $programStudiId,
            fn (Builder $q): Builder => $q->where('program_studi_id', $programStudiId),
        );
    }

    public function scopeSearch(Builder $query, ?string $keyword): void
    {
        $query->when($keyword, function (Builder $q, string $keyword): void {
            $q->where(function (Builder $search) use ($keyword): void {
                $search
                    ->where('nim', 'like', "%{$keyword}%")
                    ->orWhere('nama', 'like', "%{$keyword}%")
                    ->orWhere('email', 'like', "%{$keyword}%");
            });
        });
    }

    public function programStudi(): BelongsTo
    {
        return $this->belongsTo(ProgramStudi::class);
    }

    public function krs(): HasMany
    {
        return $this->hasMany(Krs::class);
    }

    public function profil(): HasOne
    {
        return $this->hasOne(ProfilMahasiswa::class);
    }

    public function mataKuliahs(): BelongsToMany
    {
        return $this->belongsToMany(
            MataKuliah::class,
            'krs_pivot',
            'mahasiswa_id',
            'mata_kuliah_id',
        )
            ->withPivot(['tahun_akademik', 'semester', 'status'])
            ->withTimestamps();
    }
}
