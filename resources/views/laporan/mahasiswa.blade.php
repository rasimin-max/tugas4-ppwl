@extends('layouts.app')

@section('title', 'Report Mahasiswa')

@section('content')
    <div class="page-heading">
        <div>
            <p class="eyebrow">QUERY BUILDER REPORT</p>
            <h1>Rekap Mahasiswa Aktif</h1>
            <p class="page-description">Jumlah mahasiswa aktif dikelompokkan per program studi dan angkatan.</p>
        </div>
    </div>

    <x-panel title="Rekap program studi" description="Aggregate lintas tabel mahasiswas dan program_studis.">
        <x-slot:actions>
            <span class="table-count">{{ $report->count() }} baris rekap</span>
        </x-slot:actions>
        <x-table>
            <x-slot:head>
                <th>Kode prodi</th>
                <th>Program studi</th>
                <th>Angkatan</th>
                <th>Total aktif</th>
            </x-slot:head>
            @forelse ($report as $row)
                <tr>
                    <td>{{ $row->kode }}</td>
                    <td>{{ $row->nama }}</td>
                    <td>{{ $row->angkatan }}</td>
                    <td>{{ number_format($row->total_mahasiswa, 0, ',', '.') }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="4">
                        <x-empty-state title="Belum ada data rekap" description="Belum ada mahasiswa aktif." />
                    </td>
                </tr>
            @endforelse
        </x-table>
    </x-panel>
@endsection
