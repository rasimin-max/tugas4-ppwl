@extends('layouts.app')

@section('title', 'Data Kelas')

@section('content')
    <div class="page-heading">
        <div>
            <p class="eyebrow">PENAWARAN KULIAH</p>
            <h1>Data Kelas</h1>
            <p class="page-description">Cari kelas berdasarkan periode, mata kuliah, nama kelas, atau dosen.</p>
        </div>
    </div>

    <form method="GET" action="{{ route('kelas.index') }}" class="filter-grid">
        <label>
            <span>Pencarian</span>
            <input type="search" name="q" value="{{ request('q') }}" placeholder="Kode, mata kuliah, kelas, atau dosen">
        </label>
        <label>
            <span>Tahun akademik</span>
            <select name="tahun">
                <option value="">Semua periode</option>
                @foreach ($periodes as $periode)
                    <option value="{{ $periode }}" @selected(request('tahun') === $periode)>{{ $periode }}</option>
                @endforeach
            </select>
        </label>
        <label>
            <span>Semester</span>
            <select name="semester">
                <option value="">Semua semester</option>
                <option value="ganjil" @selected(request('semester') === 'ganjil')>Ganjil</option>
                <option value="genap" @selected(request('semester') === 'genap')>Genap</option>
            </select>
        </label>
        <div class="filter-actions">
            <x-button type="submit">Cari</x-button>
            <x-button :href="route('kelas.index')" variant="secondary">Reset</x-button>
        </div>
    </form>

    <x-panel title="Daftar kelas" description="Jumlah peserta dihitung melalui aggregate relasi KRS.">
        <x-slot:actions>
            <span class="table-count">{{ $classes->total() }} kelas</span>
        </x-slot:actions>
        <x-table>
            <x-slot:head>
                <th>No.</th>
                <th>Kelas</th>
                <th>Mata kuliah</th>
                <th>Dosen</th>
                <th>Periode</th>
                <th>Peserta</th>
            </x-slot:head>
            @forelse ($classes as $class)
                <tr>
                    <td>{{ $classes->firstItem() + $loop->index }}</td>
                    <td class="activity-name">{{ $class->nama_kelas }}</td>
                    <td>{{ $class->mataKuliah?->kode }} - {{ $class->mataKuliah?->nama }}</td>
                    <td>{{ $class->dosen?->nama ?? 'Belum ditentukan' }}</td>
                    <td>{{ $class->tahun_akademik }} / {{ ucfirst($class->semester) }}</td>
                    <td>{{ $class->krs_details_count }} / {{ $class->kapasitas }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="6">
                        <x-empty-state title="Tidak ada kelas" description="Coba ubah filter pencarian." />
                    </td>
                </tr>
            @endforelse
        </x-table>
        <div class="pagination-wrap">{{ $classes->links() }}</div>
    </x-panel>
@endsection
