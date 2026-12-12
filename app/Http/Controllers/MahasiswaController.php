<?php

namespace App\Http\Controllers;

use App\Models\Mahasiswa;
use App\Models\MataKuliah;
use App\Models\ProgramStudi;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class MahasiswaController extends Controller
{
    public function create(): View
    {
        return view('mahasiswa.create', [
            'administratorName' => 'Rasimin',
            'programStudis' => ProgramStudi::query()->where('aktif', true)->orderBy('nama')->get(),
            'mataKuliahs' => MataKuliah::query()->where('aktif', true)->orderBy('nama')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validateMahasiswa($request);

        DB::transaction(function () use ($validated) {
            $mahasiswa = Mahasiswa::create($validated['mahasiswa']);
            $mahasiswa->profil()->updateOrCreate(
                ['mahasiswa_id' => $mahasiswa->id],
                $validated['profil'],
            );
            $mahasiswa->mataKuliahs()->sync($this->pivotData($validated));
        });

        return redirect()->route('mahasiswa.index')
            ->with('success', 'Mahasiswa, profil, dan KRS pivot berhasil ditambahkan.');
    }

    public function edit(Mahasiswa $mahasiswa): View
    {
        $mahasiswa->load(['profil', 'programStudi', 'mataKuliahs']);

        return view('mahasiswa.edit', [
            'administratorName' => 'Rasimin',
            'mahasiswa' => $mahasiswa,
            'programStudis' => ProgramStudi::query()->where('aktif', true)->orderBy('nama')->get(),
            'mataKuliahs' => MataKuliah::query()->where('aktif', true)->orderBy('nama')->get(),
            'selectedMataKuliah' => $mahasiswa->mataKuliahs->pluck('id')->all(),
        ]);
    }

    public function update(Request $request, Mahasiswa $mahasiswa): RedirectResponse
    {
        $validated = $this->validateMahasiswa($request, $mahasiswa);

        DB::transaction(function () use ($mahasiswa, $validated) {
            $mahasiswa->update($validated['mahasiswa']);
            $mahasiswa->profil()->updateOrCreate(
                ['mahasiswa_id' => $mahasiswa->id],
                $validated['profil'],
            );
            $mahasiswa->mataKuliahs()->sync($this->pivotData($validated));
        });

        return redirect()->route('mahasiswa.show', $mahasiswa)
            ->with('success', 'Relasi mahasiswa berhasil diperbarui.');
    }

    public function destroy(Mahasiswa $mahasiswa): RedirectResponse
    {
        DB::transaction(function () use ($mahasiswa) {
            $mahasiswa->krs()->delete();
            $mahasiswa->delete();
        });

        return redirect()->route('mahasiswa.index')
            ->with('success', 'Mahasiswa dan relasi terkait berhasil dihapus.');
    }

    private function validateMahasiswa(Request $request, ?Mahasiswa $mahasiswa = null): array
    {
        $validated = $request->validate([
            'program_studi_id' => ['required', 'integer', 'exists:program_studis,id'],
            'nim' => [
                'required',
                'string',
                'max:20',
                $mahasiswa
                    ? Rule::unique('mahasiswas', 'nim')->ignore($mahasiswa->id)
                    : Rule::unique('mahasiswas', 'nim'),
            ],
            'nama' => ['required', 'string', 'max:100'],
            'email' => [
                'required',
                'email',
                'max:255',
                $mahasiswa
                    ? Rule::unique('mahasiswas', 'email')->ignore($mahasiswa->id)
                    : Rule::unique('mahasiswas', 'email'),
            ],
            'angkatan' => ['required', 'integer', 'min:2000', 'max:2100'],
            'aktif' => ['nullable', 'boolean'],
            'tempat_lahir' => ['nullable', 'string', 'max:100'],
            'tanggal_lahir' => ['nullable', 'date'],
            'telepon' => ['nullable', 'string', 'max:20'],
            'alamat' => ['nullable', 'string'],
            'tahun_akademik' => ['required', 'string', 'size:9'],
            'semester' => ['required', 'in:ganjil,genap'],
            'status_pivot' => ['required', 'in:draft,diajukan,disetujui'],
            'mata_kuliah_ids' => ['required', 'array', 'min:1'],
            'mata_kuliah_ids.*' => ['integer', 'exists:mata_kuliahs,id'],
        ]);

        return [
            'mahasiswa' => [
                'program_studi_id' => $validated['program_studi_id'],
                'nim' => $validated['nim'],
                'nama' => $validated['nama'],
                'email' => $validated['email'],
                'angkatan' => $validated['angkatan'],
                'aktif' => $request->boolean('aktif'),
            ],
            'profil' => [
                'tempat_lahir' => $validated['tempat_lahir'] ?? null,
                'tanggal_lahir' => $validated['tanggal_lahir'] ?? null,
                'telepon' => $validated['telepon'] ?? null,
                'alamat' => $validated['alamat'] ?? null,
            ],
            'tahun_akademik' => $validated['tahun_akademik'],
            'semester' => $validated['semester'],
            'status_pivot' => $validated['status_pivot'],
            'mata_kuliah_ids' => $validated['mata_kuliah_ids'],
        ];
    }

    private function pivotData(array $validated): array
    {
        $data = [];

        foreach ($validated['mata_kuliah_ids'] as $mataKuliahId) {
            $data[$mataKuliahId] = [
                'tahun_akademik' => $validated['tahun_akademik'],
                'semester' => $validated['semester'],
                'status' => $validated['status_pivot'],
            ];
        }

        return $data;
    }
}
