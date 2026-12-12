@extends('praktikum.layout')

@section('title', 'Praktikum Authentication & Authorization')

@section('content')
    @auth
        <section class="praktikum-auth-nav" aria-label="Navigasi praktikum autentikasi">
            <nav>
                <a href="{{ route('praktikum.auth.dashboard') }}">Dashboard</a>
                @can('viewAny', \App\Models\Post::class)
                    <a href="{{ route('praktikum.auth.posts.index') }}">Pengumuman</a>
                @endcan
                @can('view-admin-dashboard')
                    <a href="{{ route('praktikum.auth.users') }}">Pengguna</a>
                @endcan
                @can('reports.view')
                    <a href="{{ route('praktikum.auth.reports') }}">Laporan</a>
                @endcan
            </nav>
            <p>{{ auth()->user()->name }} ({{ auth()->user()->role }})</p>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="button button-secondary">Keluar</button>
            </form>
        </section>
    @endauth

    @if (session('status'))
        <p class="praktikum-status" role="status">{{ session('status') }}</p>
    @endif

    @yield('praktikum-auth')
@endsection
