<?php

namespace App\Http\Controllers;

use App\Models\Dosen;
use App\Models\KelasKuliah;
use App\Models\Krs;
use App\Models\Mahasiswa;
use App\Models\MataKuliah;
use App\Models\ProgramStudi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $studentCount = Mahasiswa::count();
        $activeCount = Mahasiswa::where('aktif', true)->count();
        $inactiveCount = Mahasiswa::where('aktif', false)->count();
        $dosenAktif = Dosen::where('aktif', true)->count();
        $kelasAktif = KelasKuliah::where('tahun_akademik', '2026/2027')
            ->where('semester', 'ganjil')
            ->count();
        $krsDisetujui = Krs::where('status', 'disetujui')->count();

        $statistics = [
            [
                'label' => 'Total mahasiswa',
                'value' => number_format($studentCount, 0, ',', '.'),
                'change' => 'Terdaftar',
                'period' => 'di seluruh prodi',
                'icon' => 'M',
                'tone' => 'blue',
            ],
            [
                'label' => 'Mahasiswa aktif',
                'value' => number_format($activeCount, 0, ',', '.'),
                'change' => 'Aktif',
                'period' => 'sedang menjalani studi',
                'icon' => 'A',
                'tone' => 'violet',
            ],
            [
                'label' => 'Mahasiswa nonaktif',
                'value' => number_format($inactiveCount, 0, ',', '.'),
                'change' => 'Nonaktif',
                'period' => 'tidak aktif saat ini',
                'icon' => 'N',
                'tone' => 'orange',
            ],
            [
                'label' => 'Dosen aktif',
                'value' => number_format($dosenAktif, 0, ',', '.'),
                'change' => 'Aktif',
                'period' => 'mengampu akademik',
                'icon' => 'D',
                'tone' => 'green',
            ],
        ];

        $students = Mahasiswa::query()
            ->with('programStudi:id,kode,nama')
            ->latest()
            ->limit(5)
            ->get();

        return view('dashboard', [
            'administratorName' => 'Rasimin',
            'statistics' => $statistics,
            'students' => $students,
            'studentCount' => $studentCount,
            'kelasAktif' => $kelasAktif,
            'krsDisetujui' => $krsDisetujui,
        ]);
    }

    public function students(Request $request): View
    {
        $allowedSorts = ['nim', 'nama', 'angkatan', 'created_at'];
        $sort = in_array($request->input('sort'), $allowedSorts, true)
            ? $request->input('sort')
            : 'nama';
        $direction = $request->input('direction') === 'desc' ? 'desc' : 'asc';

        $students = Mahasiswa::query()
            ->with('programStudi:id,kode,nama')
            ->withCount([
                'krs as krs_disetujui_count' => fn ($query) => $query
                    ->where('status', 'disetujui'),
            ])
            ->search($request->input('q'))
            ->programStudi($request->integer('prodi_id') ?: null)
            ->angkatan($request->integer('angkatan') ?: null)
            ->when(
                $request->integer('mata_kuliah_id'),
                fn ($query, $mataKuliahId) => $query->whereHas(
                    'mataKuliahs',
                    fn ($pivot) => $pivot
                        ->where('mata_kuliahs.id', $mataKuliahId)
                        ->wherePivot('tahun_akademik', $request->input('tahun', '2026/2027'))
                        ->wherePivot('semester', $request->input('semester', 'ganjil')),
                ),
            )
            ->when(
                $request->filled('status'),
                fn ($query) => $query->where('aktif', $request->input('status') === 'aktif'),
            )
            ->orderBy($sort, $direction)
            ->paginate(20)
            ->withQueryString();

        return view('mahasiswa.index', [
            'administratorName' => 'Rasimin',
            'students' => $students,
            'programStudis' => ProgramStudi::query()->orderBy('nama')->get(['id', 'kode', 'nama']),
            'angkatans' => Mahasiswa::query()->distinct()->orderByDesc('angkatan')->pluck('angkatan'),
            'mataKuliahs' => MataKuliah::query()->where('aktif', true)->orderBy('nama')->get(['id', 'kode', 'nama']),
        ]);
    }

    public function student(Mahasiswa $mahasiswa): View
    {
        $mahasiswa->load([
            'programStudi:id,kode,nama',
            'profil',
            'mataKuliahs:id,kode,nama,sks',
            'krs' => fn ($query) => $query
                ->latest('diajukan_at')
                ->with([
                    'details.kelasKuliah.mataKuliah:id,kode,nama,sks',
                    'details.kelasKuliah.dosen:id,nama',
                ]),
        ]);

        return view('mahasiswa.show', [
            'administratorName' => 'Rasimin',
            'mahasiswa' => $mahasiswa,
        ]);
    }

    public function classes(Request $request): View
    {
        $classes = KelasKuliah::query()
            ->with([
                'mataKuliah:id,kode,nama,sks',
                'dosen:id,nama',
            ])
            ->withCount('krsDetails')
            ->periode(
                $request->input('tahun') ?: null,
                $request->input('semester') ?: null,
            )
            ->search($request->input('q'))
            ->orderByDesc('krs_details_count')
            ->orderBy('nama_kelas')
            ->paginate(20)
            ->withQueryString();

        return view('kelas.index', [
            'administratorName' => 'Rasimin',
            'classes' => $classes,
            'periodes' => KelasKuliah::query()
                ->distinct()
                ->orderByDesc('tahun_akademik')
                ->pluck('tahun_akademik'),
        ]);
    }

    public function studentReport(): View
    {
        $report = DB::table('mahasiswas as m')
            ->join('program_studis as p', 'p.id', '=', 'm.program_studi_id')
            ->select([
                'p.kode',
                'p.nama',
                'm.angkatan',
                DB::raw('COUNT(m.id) as total_mahasiswa'),
            ])
            ->where('m.aktif', true)
            ->groupBy('p.id', 'p.kode', 'p.nama', 'm.angkatan')
            ->orderBy('p.kode')
            ->orderByDesc('m.angkatan')
            ->get();

        return view('laporan.mahasiswa', [
            'administratorName' => 'Rasimin',
            'report' => $report,
        ]);
    }
}
