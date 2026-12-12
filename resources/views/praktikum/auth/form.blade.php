@extends('praktikum.auth.layout')

@section('praktikum-auth')
    <section class="praktikum-auth-card">
        <h1>{{ $post->exists ? 'Edit pengumuman' : 'Buat pengumuman' }}</h1>
        <form method="POST"
            action="{{ $post->exists ? route('praktikum.auth.posts.update', $post) : route('praktikum.auth.posts.store') }}"
            class="praktikum-auth-form">
            @csrf
            @if ($post->exists)
                @method('PUT')
            @endif
            <label>Judul
                <input name="title"
                    value="{{ is_string(old('title', $post->title)) ? old('title', $post->title) : '' }}"
                    maxlength="150" required>
            </label>
            <label>Isi pengumuman
                <textarea name="body" rows="6" maxlength="5000" required>{{ is_string(old('body', $post->body)) ? old('body', $post->body) : '' }}</textarea>
            </label>
            @foreach (($errors ?? collect())->all() as $error)
                <p class="error" role="alert">{{ $error }}</p>
            @endforeach
            <button type="submit" class="button button-primary">Simpan</button>
        </form>
    </section>
@endsection
