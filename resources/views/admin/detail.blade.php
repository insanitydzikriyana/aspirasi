@extends('layouts.app')

@section('title', 'Detail Aspirasi')

@section('content')
    @php
        $statusLabels = [
            'menunggu' => 'Menunggu',
            'diproses' => 'Proses',
            'selesai' => 'Selesai',
        ];
        $isReadOnly = $aspirasi->status === 'selesai';
    @endphp

    <div class="admin-shell">
        <aside class="admin-sidebar">
            <div class="admin-brand">Admin Panel</div>
            <div class="admin-subtitle">Sistem Pengaduan Sarana Sekolah</div>

            <nav class="admin-menu">
                <a class="admin-link" href="{{ route('admin.dashboard') }}">Dashboard</a>
                <a class="admin-link" href="{{ route('admin.dashboard', ['status_tab' => 'menunggu']) }}">Menunggu</a>
                <a class="admin-link" href="{{ route('admin.dashboard', ['status_tab' => 'diproses']) }}">Proses</a>
                <a class="admin-link" href="{{ route('admin.dashboard', ['status_tab' => 'selesai']) }}">Selesai</a>
                <a class="admin-link is-active" href="{{ route('admin.aspirasi.show', $aspirasi) }}">Detail Aspirasi</a>
                <form action="{{ route('admin.logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="admin-link">Logout</button>
                </form>
            </nav>
        </aside>

        <main class="admin-main">
            <header>
                <div>
                    <h1>Detail Aspirasi</h1>
                    <div class="subtitle">Lihat detail laporan dan histori siswa</div>
                </div>
            </header>

            <div class="container" style="max-width: 1100px;">
                @include('partials.alerts')

                <div class="detail-hero">
                    <div>
                        <div class="detail-eyebrow">Ringkasan Laporan</div>
                        <h2 class="detail-hero-title">Aspirasi #{{ $aspirasi->id }}</h2>
                        <p class="detail-hero-meta">
                            Dikirim {{ $aspirasi->created_at?->format('d/m/Y H:i') }} di {{ $aspirasi->lokasi }}.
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
                    <h2>Informasi Aspirasi</h2>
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
                                <div class="detail-row">
                                    <span class="detail-label">Tanggal</span>
                                    <span class="detail-value">{{ $aspirasi->created_at?->format('d/m/Y H:i') }}</span>
                                </div>
                            </div>
                        </div>
                        <div class="detail-pane">
                            <h3 class="detail-pane-title">Status & Umpan Balik</h3>
                            <div class="detail-list">
                                <div class="detail-row">
                                    <span class="detail-label">Status Saat Ini</span>
                                    <span class="detail-value">
                                        <span class="badge badge-{{ $aspirasi->status }}">
                                            {{ $statusLabels[$aspirasi->status] ?? ucfirst($aspirasi->status) }}
                                        </span>
                                    </span>
                                </div>
                                <div class="detail-row">
                                    <span class="detail-label">Feedback Admin</span>
                                    <span class="detail-value">{{ $aspirasi->feedback ?: 'Belum ada feedback.' }}</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div style="margin-top: 14px;">
                        <span class="detail-block-label">Keterangan</span>
                        <p class="detail-note">
                            {{ $aspirasi->ket }}
                        </p>
                    </div>
                </div>

                @if (! $isReadOnly)
                    <div class="card">
                        <h2>Update Status & Feedback</h2>

                        <form action="{{ route('admin.aspirasi.update', $aspirasi) }}" method="POST">
                            @csrf
                            @method('PATCH')

                            <div class="form-group">
                                <label for="status">Status</label>
                                <select id="status" name="status" required>
                                    <option value="menunggu" @selected($aspirasi->status === 'menunggu')>Menunggu</option>
                                    <option value="diproses" @selected($aspirasi->status === 'diproses')>Proses</option>
                                    <option value="selesai" @selected($aspirasi->status === 'selesai')>Selesai</option>
                                </select>
                            </div>

                            <div class="form-group">
                                <label for="feedback">Feedback</label>
                                <textarea id="feedback" name="feedback" rows="3" placeholder="Tulis feedback...">{{ old('feedback', $aspirasi->feedback) }}</textarea>
                            </div>

                            <button class="btn btn-primary btn-full" type="submit">Kirim</button>
                        </form>
                    </div>
                @endif

                @if ($aspirasi->progressUpdates->isNotEmpty())
                    <div class="card">
                        <h2>Histori Progres Perbaikan</h2>

                        <div class="table-scroll">
                            <table>
                                <thead>
                                <tr>
                                    <th>Tanggal</th>
                                    <th>Perubahan</th>
                                    <th>Diupdate Oleh</th>
                                </tr>
                                </thead>
                                <tbody>
                                @foreach ($aspirasi->progressUpdates as $progress)
                                    <tr>
                                        <td>{{ $progress->created_at?->format('d/m/Y H:i') }}</td>
                                        <td>{{ $progress->catatan }}</td>
                                        <td>{{ $progress->updated_by ?: '-' }}</td>
                                    </tr>
                                @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                @endif

                <div class="card">
                    <h2>Histori Aspirasi Siswa (NIS: {{ $aspirasi->nis }})</h2>

                    @if ($historiAspirasi->isEmpty())
                        <p class="text-muted">Belum ada histori aspirasi lain untuk NIS ini.</p>
                    @else
                        <div class="table-scroll">
                            <table>
                                <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Tanggal</th>
                                    <th>Kategori</th>
                                    <th>Status</th>
                                    <th>Feedback</th>
                                    <th>Aksi</th>
                                </tr>
                                </thead>
                                <tbody>
                                @foreach ($historiAspirasi as $item)
                                    <tr>
                                        <td class="mono">{{ $item->id }}</td>
                                        <td>{{ $item->created_at?->format('d/m/Y H:i') }}</td>
                                        <td>{{ $item->kategori?->ket_kategori ?? '-' }}</td>
                                        <td>
                                            <span class="badge badge-{{ $item->status }}">
                                                {{ $statusLabels[$item->status] ?? ucfirst($item->status) }}
                                            </span>
                                        </td>
                                        <td>{{ $item->feedback ?: '-' }}</td>
                                        <td>
                                            <a class="btn btn-outline btn-sm" href="{{ route('admin.aspirasi.show', $item) }}">Lihat</a>
                                        </td>
                                    </tr>
                                @endforeach
                                </tbody>
                            </table>
                        </div>
                    @endif
                </div>
            </div>
        </main>
    </div>
@endsection
