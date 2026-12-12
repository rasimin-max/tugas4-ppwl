@extends('praktikum.auth.layout')

@section('praktikum-auth')
    <section class="praktikum-auth-card">
        <h1>Praktikum Authentication &amp; Authorization</h1>
        <form method="POST" action="{{ route('login.store') }}" class="praktikum-auth-form">
            @csrf
            <label>Email
                <input type="email" name="email"
                    value="{{ is_string(old('email')) ? old('email') : '' }}"
                    autocomplete="username" required>
            </label>
            <label>Kata sandi
                <input type="password" name="password" autocomplete="current-password" required>
            </label>
            <label class="remember-label">
                <input type="checkbox" name="remember" value="1">
                <span>Ingat saya</span>
            </label>
            <button type="submit" class="button button-primary">Masuk</button>
        </form>
        @foreach (($errors ?? collect())->all() as $error)
            <p class="error" role="alert">{{ $error }}</p>
        @endforeach
    </section>
@endsection
