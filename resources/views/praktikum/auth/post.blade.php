@extends('praktikum.auth.layout')

@section('praktikum-auth')
    <section class="praktikum-auth-card">
        <h1>{{ $post->title }}</h1>
        <p><small>Oleh {{ $post->author->name }}</small></p>
        <p class="praktikum-post-body">{{ $post->body }}</p>
        @can('update', $post)
            <p><a class="button button-secondary" href="{{ route('praktikum.auth.posts.edit', $post) }}">Edit pengumuman</a></p>
        @endcan
        @can('delete', $post)
            <form method="POST" action="{{ route('praktikum.auth.posts.destroy', $post) }}"
                onsubmit="return confirm('Hapus pengumuman ini?')">
                @csrf
                @method('DELETE')
                <button type="submit" class="button button-secondary">Hapus pengumuman</button>
            </form>
        @endcan
    </section>
@endsection
