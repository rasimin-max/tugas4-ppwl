@extends('layouts.app')

@section('title', 'Edit Mahasiswa')

@section('content')
    <div class="page-heading">
        <div>
            <p class="eyebrow">EDIT RELASIONAL</p>
            <h1>Edit {{ $mahasiswa->nama }}</h1>
            <p class="page-description">Perbarui profil, program studi, dan hubungan mata kuliah dalam satu transaksi.</p>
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

    <form method="POST" action="{{ route('mahasiswa.update', $mahasiswa) }}" class="relationship-form">
        @csrf
        @method('PUT')
        @include('mahasiswa._form')
        <div class="form-actions">
            <x-button type="submit">Simpan perubahan</x-button>
            <x-button :href="route('mahasiswa.show', $mahasiswa)" variant="secondary">Batal</x-button>
        </div>
    </form>
@endsection
