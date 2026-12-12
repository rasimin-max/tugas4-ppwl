@extends('layouts.app')

@section('title', 'Tambah Mahasiswa')

@section('content')
    <div class="page-heading">
        <div>
            <p class="eyebrow">CRUD MULTI-TABEL</p>
            <h1>Tambah Mahasiswa</h1>
            <p class="page-description">Mengubah mahasiswa sekaligus profil, program studi, dan pivot KRS.</p>
        </div>
    </div>

    @if ($errors->any())
        <div class="form-errors">
            <strong>Periksa kembali data:</strong>
            <ul>
                @foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('mahasiswa.store') }}" class="relationship-form">
        @csrf
        @include('mahasiswa._form')
        <div class="form-actions">
            <x-button type="submit">Simpan semua relasi</x-button>
            <x-button :href="route('mahasiswa.index')" variant="secondary">Batal</x-button>
        </div>
    </form>
@endsection
