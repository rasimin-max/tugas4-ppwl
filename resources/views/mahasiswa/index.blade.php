@extends('layouts.app')

@section('title', 'Data Mahasiswa')

@section('content')
    <div class="page-heading">
        <div>
            <p class="eyebrow">DATA AKADEMIK</p>
            <h1>Data Mahasiswa</h1>
            <p class="page-description">Selamat datang, {{ $administratorName }}. Berikut daftar mahasiswa dan statusnya.</p>
        </div>
        <div class="page-actions">
            <span class="date-chip">{{ now()->format('d M Y') }}</span>
            <x-button :href="route('mahasiswa.create')">Tambah mahasiswa</x-button>
            <x-button :href="route('dashboard')" variant="secondary">Kembali ke dashboard</x-button>
        </div>
    </div>

    <form method="GET" action="{{ route('mahasiswa.index') }}" class="filter-grid">
        <label>
            <span>Pencarian</span>
            <input type="search" name="q" value="{{ request('q') }}" placeholder="Nama, NIM, atau email">
        </label>
        <label>
            <span>Program studi</span>
            <select name="prodi_id">
                <option value="">Semua prodi</option>
                @foreach ($programStudis as $prodi)
                    <option value="{{ $prodi->id }}" @selected((string) request('prodi_id') === (string) $prodi->id)>
                        {{ $prodi->nama }}
                    </option>
                @endforeach
            </select>
        </label>
        <label>
            <span>Angkatan</span>
            <select name="angkatan">
                <option value="">Semua angkatan</option>
                @foreach ($angkatans as $angkatan)
                    <option value="{{ $angkatan }}" @selected((string) request('angkatan') === (string) $angkatan)>
                        {{ $angkatan }}
                    </option>
                @endforeach
            </select>
        </label>
        <label>
            <span>Status</span>
            <select name="status">
                <option value="">Semua status</option>
                <option value="aktif" @selected(request('status') === 'aktif')>Aktif</option>
                <option value="nonaktif" @selected(request('status') === 'nonaktif')>Nonaktif</option>
            </select>
        </label>
        <label>
            <span>Mata kuliah</span>
            <select name="mata_kuliah_id">
                <option value="">Semua mata kuliah</option>
                @foreach ($mataKuliahs as $mataKuliah)
                    <option value="{{ $mataKuliah->id }}" @selected((string) request('mata_kuliah_id') === (string) $mataKuliah->id)>
                        {{ $mataKuliah->kode }} - {{ $mataKuliah->nama }}
                    </option>
                @endforeach
            </select>
        </label>
        <div class="filter-actions">
            <x-button type="submit">Cari</x-button>
            <x-button :href="route('mahasiswa.index')" variant="secondary">Reset</x-button>
        </div>
    </form>

    <x-panel
        title="Daftar mahasiswa"
        description="Nama, nomor induk, program studi, dan status mahasiswa."
    >
        <x-slot:actions>
            <span class="table-count">{{ $students->total() }} mahasiswa</span>
        </x-slot:actions>

        <x-table>
            <x-slot:head>
                <th scope="col">No.</th>
                <th scope="col">Nama mahasiswa</th>
                <th scope="col">NIM</th>
                <th scope="col">Program studi</th>
                <th scope="col">Status</th>
                <th scope="col">Aksi</th>
            </x-slot:head>

            @forelse ($students as $student)
                <tr>
                    <td>{{ $students->firstItem() + $loop->index }}</td>
                    <td class="activity-name">{{ $student->nama }}</td>
                    <td>{{ $student->nim }}</td>
                    <td>{{ $student->programStudi?->nama ?? '-' }}</td>
                    <td>
                        <x-badge :variant="$student->aktif ? 'success' : 'danger'">
                            {{ $student->status_label }}
                        </x-badge>
                    </td>
                    <td><x-button :href="route('mahasiswa.show', $student)" variant="secondary">Detail</x-button></td>
                </tr>
            @empty
                <tr>
                    <td colspan="6">
                        <x-empty-state
                            title="Belum ada mahasiswa"
                            description="Data mahasiswa akan muncul di sini setelah tersedia."
                        />
                    </td>
                </tr>
            @endforelse
        </x-table>
        <div class="pagination-wrap">{{ $students->links() }}</div>
    </x-panel>
@endsection
