@extends('praktikum.auth.layout')

@section('praktikum-auth')
    <section class="praktikum-auth-card">
        <h1>Pengumuman Akademik</h1>
        @can('create', \App\Models\Post::class)
            <a class="button button-primary" href="{{ route('praktikum.auth.posts.create') }}">Buat pengumuman</a>
        @endcan
        <ul class="praktikum-list">
            @forelse ($posts as $post)
                <li>
                    <a href="{{ route('praktikum.auth.posts.show', $post) }}">{{ $post->title }}</a>
                    <small>{{ $post->author->name }}</small>
                </li>
            @empty
                <li>Belum ada pengumuman.</li>
            @endforelse
        </ul>
        {{ $posts->links('pagination::simple-default') }}
    </section>
@endsection
