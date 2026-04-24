@extends('layouts.app')

@section('title', 'Sistem Pengaduan Sarana Sekolah')

@section('content')
    <header>
        <div>
            <h1>&#127979; Sistem Pengaduan Sarana Sekolah</h1>
            <div class="subtitle">Sampaikan aspirasi untuk sekolah yang lebih baik</div>
        </div>
    </header>

    <div class="container">
        <div class="text-center" style="margin-bottom: 8px;">
            <h2 style="font-size: 1.4rem;">Selamat Datang &#128075;</h2>
            <p class="text-muted">Laporkan kerusakan atau sampaikan saran terkait sarana dan prasarana sekolah.</p>
        </div>

        <div class="hero-grid">
            <a class="hero-card" href="{{ route('aspirasi.form') }}">
                <div class="icon">&#128221;</div>
                <h3>Kirim Aspirasi</h3>
                <p>Laporkan kerusakan atau saran sarana sekolah</p>
            </a>

            <a class="hero-card" href="{{ route('aspirasi.status') }}">
                <div class="icon">&#128203;</div>
                <h3>Cek Status</h3>
                <p>Pantau perkembangan aspirasi yang sudah dikirim</p>
            </a>

            <a class="hero-card" href="{{ route('admin.login') }}">
                <div class="icon">&#128272;</div>
                <h3>Login Admin</h3>
                <p>Kelola dan tindaklanjuti laporan aspirasi</p>
            </a>
        </div>
    </div>
@endsection
