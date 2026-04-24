@extends('layouts.app')

@section('title', 'Login Admin')

@section('content')
    <header>
        <div>
            <h1>&#128272; Login Admin</h1>
            <div class="subtitle">Sistem Pengaduan Sarana Sekolah</div>
        </div>
        <div class="nav-btns">
            <a class="btn btn-secondary btn-sm" href="{{ route('home') }}">&larr; Beranda</a>
        </div>
    </header>

    <div class="container" style="max-width: 420px; margin-top: 40px;">
        @include('partials.alerts')

        <div class="card text-center">
            <div style="font-size: 2.5rem; margin-bottom: 8px;">&#128273;</div>
            <h2>Masuk sebagai Admin</h2>
            <p class="text-muted" style="margin-bottom: 20px;">Kelola dan tindaklanjuti laporan siswa</p>

            <form action="{{ route('admin.login.submit') }}" method="POST">
                @csrf

                <div class="form-group" style="text-align: left;">
                    <label for="username">Username</label>
                    <input id="username" name="username" value="{{ old('username') }}" placeholder="Masukkan username" required>
                </div>

                <div class="form-group" style="text-align: left;">
                    <label for="password">Password</label>
                    <input id="password" name="password" type="password" placeholder="Masukkan password" required>
                </div>

                <button type="submit" class="btn btn-primary btn-full">&#128274; Login</button>
            </form>
        </div>
    </div>
@endsection
