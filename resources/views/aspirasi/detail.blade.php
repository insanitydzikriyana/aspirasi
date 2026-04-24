@extends('layouts.app')

@section('title', 'Detail Aspirasi Siswa')

@section('content')
    @php
        $statusLabels = [
            'menunggu' => 'Menunggu',
            'diproses' => 'Proses',
            'selesai' => 'Selesai',
        ];
    @endphp

    <header>
        <div>
            <h1>Detail Aspirasi</h1>
            <div class="subtitle">Informasi lengkap status penyelesaian aspirasi.</div>
        </div>
        <div class="nav-btns">
            <a class="btn btn-secondary btn-sm" href="{{ route('aspirasi.status', array_filter([
                'nis' => $nis,
            ], fn ($value) => $value !== '')) }}">Kembali ke Status</a>
        </div>
    </header>

    <div class="container" style="max-width: 700px;">
        @include('partials.alerts')

        <div class="detail-hero">
            <div>
                <div class="detail-eyebrow">Ringkasan Aspirasi</div>
                <h2 class="detail-hero-title">Aspirasi #{{ $aspirasi->id }}</h2>
                <p class="detail-hero-meta">
                    Dikirim {{ $aspirasi->created_at?->format('d/m/Y H:i') }}.
                </p>
            </div>
            <div class="detail-chip-wrap">
                <span class="detail-chip">NIS {{ $aspirasi->nis }}</span>
                <span class="detail-chip">Kelas {{ $aspirasi->kelas }}</span>
                <span class="detail-chip">
                    {{ $statusLabels[$aspirasi->status] ?? ucfirst($aspirasi->status) }}
                </span>
            </div>
        </div>

        <div class="card">
            <h2>Ringkasan</h2>
            <div class="detail-split">
                <div class="detail-pane">
                    <h3 class="detail-pane-title">Data Utama</h3>
                    <div class="detail-list">
                        <div class="detail-row">
                            <span class="detail-label">ID Aspirasi</span>
                            <span class="detail-value mono">{{ $aspirasi->id }}</span>
                        </div>
                        <div class="detail-row">
                            <span class="detail-label">NIS</span>
                            <span class="detail-value">{{ $aspirasi->nis }}</span>
                        </div>
                        <div class="detail-row">
                            <span class="detail-label">Kelas</span>
                            <span class="detail-value">{{ $aspirasi->kelas }}</span>
                        </div>
                        <div class="detail-row">
                            <span class="detail-label">Kategori</span>
                            <span class="detail-value">{{ $aspirasi->kategori?->ket_kategori ?? '-' }}</span>
                        </div>
                        <div class="detail-row">
                            <span class="detail-label">Lokasi</span>
                            <span class="detail-value">{{ $aspirasi->lokasi }}</span>
                        </div>
                    </div>
                </div>
                <div class="detail-pane">
                    <h3 class="detail-pane-title">Status Terkini</h3>
                    <div class="detail-list">
                        <div class="detail-row">
                            <span class="detail-label">Tanggal Kirim</span>
                            <span class="detail-value">{{ $aspirasi->created_at?->format('d/m/Y H:i') }}</span>
                        </div>
                        <div class="detail-row">
                            <span class="detail-label">Status Saat Ini</span>
                            <span class="detail-value">
                                <span class="badge badge-{{ $aspirasi->status }}">
                                    {{ $statusLabels[$aspirasi->status] ?? ucfirst($aspirasi->status) }}
                                </span>
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="card">
            <h2>Keterangan Aspirasi</h2>
            <p class="detail-note">
                {{ $aspirasi->ket }}
            </p>
        </div>

        <div class="card">
            <h2>Umpan Balik Admin</h2>
            <p class="detail-note">
                {{ $aspirasi->feedback ?: 'Belum ada umpan balik dari admin.' }}
            </p>
        </div>
    </div>
@endsection
