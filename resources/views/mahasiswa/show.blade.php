@extends('layouts.app')

@section('title', 'Detail Mahasiswa')

@section('content')
    <div class="page-heading">
        <div>
            <p class="eyebrow">DETAIL AKADEMIK</p>
            <h1>{{ $mahasiswa->nama }}</h1>
            <p class="page-description">{{ $mahasiswa->identitas }}</p>
        </div>
        <div class="page-actions">
            <x-button :href="route('mahasiswa.edit', $mahasiswa)">Edit relasi</x-button>
            <x-button :href="route('mahasiswa.index')" variant="secondary">Kembali</x-button>
        </div>
    </div>

    <div class="detail-grid">
        <x-panel title="Identitas mahasiswa" description="Data profil dan program studi.">
            <dl class="detail-list">
                <div><dt>NIM</dt><dd>{{ $mahasiswa->nim }}</dd></div>
                <div><dt>Email</dt><dd>{{ $mahasiswa->email }}</dd></div>
                <div><dt>Program studi</dt><dd>{{ $mahasiswa->programStudi?->nama ?? '-' }}</dd></div>
                <div><dt>Angkatan</dt><dd>{{ $mahasiswa->angkatan }}</dd></div>
                <div><dt>Status</dt><dd>{{ $mahasiswa->status_label }}</dd></div>
                <div><dt>Tempat lahir</dt><dd>{{ $mahasiswa->profil?->tempat_lahir ?? '-' }}</dd></div>
                <div><dt>Tanggal lahir</dt><dd>{{ $mahasiswa->profil?->tanggal_lahir?->format('d-m-Y') ?? '-' }}</dd></div>
                <div><dt>Telepon</dt><dd>{{ $mahasiswa->profil?->telepon ?? '-' }}</dd></div>
                <div><dt>Alamat</dt><dd>{{ $mahasiswa->profil?->alamat ?? '-' }}</dd></div>
            </dl>
        </x-panel>

        <x-panel title="Riwayat KRS" description="KRS beserta kelas yang diambil.">
            @forelse ($mahasiswa->krs as $krs)
                <article class="krs-item">
                    <h3>{{ $krs->tahun_akademik }} - {{ ucfirst($krs->semester) }}</h3>
                    <p>Status: {{ ucfirst($krs->status) }}</p>
                    <ul>
                        @foreach ($krs->details as $detail)
                            <li>
                                {{ $detail->kelasKuliah->mataKuliah?->nama }}
                                ({{ $detail->kelasKuliah->mataKuliah?->kode }})
                                - {{ $detail->kelasKuliah->dosen?->nama ?? 'Dosen belum ditentukan' }}
                            </li>
                        @endforeach
                    </ul>
                </article>
            @empty
                <x-empty-state title="Belum ada KRS" description="Mahasiswa ini belum memiliki data KRS." />
            @endforelse
        </x-panel>
    </div>

    <x-panel title="Mata Kuliah via Pivot KRS" description="Relasi many-to-many Mahasiswa–Mata Kuliah beserta atribut pivot." class="full-panel">
        <x-table>
            <x-slot:head>
                <th>Kode</th>
                <th>Mata Kuliah</th>
                <th>SKS</th>
                <th>Periode</th>
                <th>Status pivot</th>
            </x-slot:head>
            @forelse ($mahasiswa->mataKuliahs as $mataKuliah)
                <tr>
                    <td>{{ $mataKuliah->kode }}</td>
                    <td>{{ $mataKuliah->nama }}</td>
                    <td>{{ $mataKuliah->sks }}</td>
                    <td>{{ $mataKuliah->pivot->tahun_akademik }} / {{ ucfirst($mataKuliah->pivot->semester) }}</td>
                    <td>{{ ucfirst($mataKuliah->pivot->status) }}</td>
                </tr>
            @empty
                <tr><td colspan="5"><x-empty-state title="Belum ada KRS pivot" description="Belum ada mata kuliah pada tabel pivot." /></td></tr>
            @endforelse
        </x-table>
    </x-panel>

    <form method="POST" action="{{ route('mahasiswa.destroy', $mahasiswa) }}" class="delete-form"
        onsubmit="return confirm('Hapus mahasiswa beserta profil dan relasi terkait?')">
        @csrf
        @method('DELETE')
        <x-button type="submit" variant="secondary">Hapus mahasiswa</x-button>
    </form>
@endsection
