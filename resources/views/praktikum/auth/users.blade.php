@extends('praktikum.auth.layout')

@section('praktikum-auth')
    <section class="praktikum-auth-card">
        <h1>Daftar Pengguna</h1>
        <div class="table-wrap">
            <table class="data-table">
                <thead><tr><th>Nama</th><th>Email</th><th>Role</th></tr></thead>
                <tbody>
                    @foreach ($users as $user)
                        <tr><td>{{ $user->name }}</td><td>{{ $user->email }}</td><td>{{ $user->role }}</td></tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        {{ $users->links('pagination::simple-default') }}
    </section>
@endsection
