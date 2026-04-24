@extends('layouts.app')

@section('title', 'Status Aspirasi')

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
            <h1>Status Aspirasi</h1>
            <div class="subtitle">Data aspirasi tampil semua, bisa difilter dengan NIS.</div>
        </div>
        <div class="nav-btns">
            <a class="btn btn-secondary btn-sm" href="{{ route('home') }}">Kembali ke Beranda</a>
            <a class="btn btn-outline btn-sm" href="{{ route('aspirasi.form') }}">Kirim Aspirasi</a>
        </div>
    </header>

    <div class="container" style="max-width: 700px;">
        @include('partials.alerts')

        <div class="card">
            <form action="{{ route('aspirasi.status') }}" method="GET" style="display: flex; gap: 12px; align-items: flex-end;">
                <div style="flex: 1;">
                    <label for="nis">Filter NIS (contoh: 2324)</label>
                    <input id="nis" name="nis" value="{{ $nis }}" placeholder="2324">
                </div>
                <button type="submit" class="btn btn-primary">Cari</button>
            </form>
        </div>

        @if ($aspirasis->isEmpty())
            <div class="card text-center">
                <p class="text-muted" style="padding: 20px;">
                    @if ($nis !== '')
                        Tidak ada aspirasi ditemukan untuk NIS ini.
                    @else
                        Belum ada aspirasi yang masuk.
                    @endif
                </p>
            </div>
        @else
            <div class="card">
                <h2>
                    @if ($nis)
                        Hasil Pencarian (NIS: {{ $nis }})
                    @else
                        Semua Aspirasi
                    @endif
                </h2>
                <div class="table-scroll">
                    <table>
                        <thead>
                        <tr>
                            <th>ID Aspirasi</th>
                            <th>Tanggal</th>
                            <th>NIS</th>
                            <th>Kategori</th>
                            <th>Status</th>
                            <th>Feedback</th>
                            <th>Aksi</th>
                        </tr>
                        </thead>
                        <tbody>
                        @foreach ($aspirasis as $aspirasi)
                            <tr>
                                <td class="mono">{{ $aspirasi->id }}</td>
                                <td>{{ $aspirasi->created_at?->format('d/m/Y H:i') }}</td>
                                <td>{{ $aspirasi->nis }}</td>
                                <td>{{ $aspirasi->kategori?->ket_kategori ?? '-' }}</td>
                                <td>
                                    <span class="badge badge-{{ $aspirasi->status }}">
                                        {{ $statusLabels[$aspirasi->status] ?? ucfirst($aspirasi->status) }}
                                    </span>
                                </td>
                                <td>{{ $aspirasi->feedback ?: '-' }}</td>
                                <td>
                                    <a class="btn btn-outline btn-sm" href="{{ route('aspirasi.show', array_filter([
                                        'aspirasi' => $aspirasi->id,
                                        'nis' => $nis,
                                    ], fn ($value) => $value !== '')) }}">
                                        Lihat Detail
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        @endif
    </div>
@endsection
