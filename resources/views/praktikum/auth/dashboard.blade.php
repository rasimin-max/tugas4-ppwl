@extends('praktikum.auth.layout')

@section('praktikum-auth')
    <section class="praktikum-auth-card">
        @switch(auth()->user()->role)
            @case('admin')
                <h1>Dashboard Admin</h1>
                <p>Kelola pengumuman, lihat daftar pengguna dan laporan.</p>
                @break
            @case('staff')
                <h1>Dashboard Staff</h1>
                <p>Buat pengumuman, ubah pengumuman yang Anda buat, dan lihat laporan.</p>
                @break
            @default
                <h1>Dashboard Mahasiswa</h1>
                <p>Baca pengumuman akademik dari menu Pengumuman.</p>
        @endswitch
    </section>
@endsection
