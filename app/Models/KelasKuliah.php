<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Builder;

class KelasKuliah extends Model
{
    use HasFactory;

    protected $fillable = [
        'mata_kuliah_id',
        'dosen_id',
        'nama_kelas',
        'tahun_akademik',
        'semester',
        'kapasitas',
    ];

    protected function casts(): array
    {
        return [
            'kapasitas' => 'integer',
        ];
    }

    public function mataKuliah(): BelongsTo
    {
        return $this->belongsTo(MataKuliah::class);
    }

    public function dosen(): BelongsTo
    {
        return $this->belongsTo(Dosen::class);
    }

    public function krsDetails(): HasMany
    {
        return $this->hasMany(KrsDetail::class);
    }

    public function scopePeriode(
        Builder $query,
        ?string $tahunAkademik,
        ?string $semester,
    ): void {
        $query
            ->when(
                $tahunAkademik,
                fn (Builder $q): Builder => $q->where('tahun_akademik', $tahunAkademik),
            )
            ->when(
                $semester,
                fn (Builder $q): Builder => $q->where('semester', $semester),
            );
    }

    public function scopeSearch(Builder $query, ?string $keyword): void
    {
        $query->when($keyword, function (Builder $q, string $keyword): void {
            $q->where(function (Builder $search) use ($keyword): void {
                $search
                    ->where('nama_kelas', 'like', "%{$keyword}%")
                    ->orWhereHas(
                        'mataKuliah',
                        fn (Builder $mk) => $mk
                            ->where('kode', 'like', "%{$keyword}%")
                            ->orWhere('nama', 'like', "%{$keyword}%"),
                    )
                    ->orWhereHas(
                        'dosen',
                        fn (Builder $dosen) => $dosen->where('nama', 'like', "%{$keyword}%"),
                    );
            });
        });
    }
}
