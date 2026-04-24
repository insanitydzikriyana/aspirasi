@extends('layouts.app')

@section('title', 'Admin Panel')

@section('content')
    @php
        $statusLabels = [
            'menunggu' => 'Menunggu',
            'diproses' => 'Proses',
            'selesai' => 'Selesai',
        ];

        $tabLabels = [
            'semua' => 'Semua Data',
            'menunggu' => 'Menunggu',
            'diproses' => 'Proses',
            'selesai' => 'Selesai',
        ];

        $summaryIndicators = [
            'semua' => ['key' => 'total', 'label' => 'Total'],
            'menunggu' => ['key' => 'menunggu', 'label' => 'Total Menunggu'],
            'diproses' => ['key' => 'diproses', 'label' => 'Total Proses'],
            'selesai' => ['key' => 'selesai', 'label' => 'Total Selesai'],
        ];

        $activeSummaryIndicator = $summaryIndicators[$statusTab] ?? $summaryIndicators['semua'];

        $sidebarQueryBase = array_filter([
            'nis' => $nisInput,
            'kategori_id' => $kategoriId,
            'tanggal' => $tanggal,
            'bulan' => $bulan,
        ], fn ($value) => $value !== '' && $value !== null);
    @endphp

    <div class="admin-shell">
        <aside class="admin-sidebar">
            <div class="admin-brand">Admin Panel</div>
            <div class="admin-subtitle">Navigasi Status Aspirasi</div>

            <nav class="admin-menu">
                <a class="admin-link {{ $statusTab === 'semua' ? 'is-active' : '' }}" href="{{ route('admin.dashboard', array_merge($sidebarQueryBase, ['status_tab' => 'semua'])) }}">
                    Semua Data ({{ $tabCounts['semua'] }})
                </a>
                <a class="admin-link {{ $statusTab === 'menunggu' ? 'is-active' : '' }}" href="{{ route('admin.dashboard', array_merge($sidebarQueryBase, ['status_tab' => 'menunggu'])) }}">
                    Menunggu ({{ $tabCounts['menunggu'] }})
                </a>
                <a class="admin-link {{ $statusTab === 'diproses' ? 'is-active' : '' }}" href="{{ route('admin.dashboard', array_merge($sidebarQueryBase, ['status_tab' => 'diproses'])) }}">
                    Proses ({{ $tabCounts['diproses'] }})
                </a>
                <a class="admin-link {{ $statusTab === 'selesai' ? 'is-active' : '' }}" href="{{ route('admin.dashboard', array_merge($sidebarQueryBase, ['status_tab' => 'selesai'])) }}">
                    Selesai ({{ $tabCounts['selesai'] }})
                </a>

                <form action="{{ route('admin.logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="admin-link">Logout</button>
                </form>
            </nav>
        </aside>

        <main class="admin-main">
            <div class="container" style="max-width: 1100px;">
                @include('partials.alerts')

                <div class="card">
                    <h2>Filter Aspirasi</h2>
                    <form action="{{ route('admin.dashboard') }}" method="GET" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(180px, 1fr)); gap: 12px; align-items: end;">
                        <input type="hidden" name="status_tab" value="{{ $statusTab }}">

                        <div>
                            <label for="nis">NIS (pakai tanda koma , jika lebih dari satu)</label>
                            <input id="nis" name="nis" value="{{ $nisInput }}" placeholder="Contoh: 2324, 8787">
                        </div>

                        <div>
                            <label for="kategori_id">Kategori</label>
                            <select id="kategori_id" name="kategori_id">
                                <option value="">Semua kategori</option>
                                @foreach ($kategoris as $kategori)
                                    <option value="{{ $kategori->id }}" @selected((string) $kategoriId === (string) $kategori->id)>
                                        {{ $kategori->ket_kategori }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label for="tanggal">Per Tanggal</label>
                            <input id="tanggal" type="date" name="tanggal" value="{{ $tanggal }}">
                        </div>

                        <div>
                            <label for="bulan">Per Bulan</label>
                            <input id="bulan" type="month" name="bulan" value="{{ $bulan }}">
                        </div>

                        <div style="display: flex; gap: 8px;">
                            <button type="submit" class="btn btn-primary">Cari</button>
                            <a class="btn btn-outline" href="{{ route('admin.dashboard', ['status_tab' => $statusTab]) }}">Reset</a>
                        </div>
                    </form>
                </div>

                @if ($statusTab === 'semua')
                    <div class="stats">
                        <div class="stat-card">
                            <div class="stat-icon" style="background: #eff6ff;">1</div>
                            <div>
                                <div class="stat-num">{{ $stats['total'] }}</div>
                                <div class="stat-label">Total</div>
                            </div>
                        </div>
                        <div class="stat-card">
                            <div class="stat-icon" style="background: #fef3c7;">2</div>
                            <div>
                                <div class="stat-num">{{ $stats['menunggu'] }}</div>
                                <div class="stat-label">Menunggu</div>
                            </div>
                        </div>
                        <div class="stat-card">
                            <div class="stat-icon" style="background: #dbeafe;">3</div>
                            <div>
                                <div class="stat-num">{{ $stats['diproses'] }}</div>
                                <div class="stat-label">Proses</div>
                            </div>
                        </div>
                        <div class="stat-card">
                            <div class="stat-icon" style="background: #d1fae5;">4</div>
                            <div>
                                <div class="stat-num">{{ $stats['selesai'] }}</div>
                                <div class="stat-label">Selesai</div>
                            </div>
                        </div>
                    </div>
                @else
                    <div class="stats">
                        <div class="stat-card">
                            <div class="stat-icon" style="background: #eff6ff;">1</div>
                            <div>
                                <div class="stat-num">{{ $stats[$activeSummaryIndicator['key']] ?? 0 }}</div>
                                <div class="stat-label">{{ $activeSummaryIndicator['label'] }}</div>
                            </div>
                        </div>
                    </div>
                @endif

                <div class="card">
                    <h2>Histori Aspirasi - {{ $tabLabels[$statusTab] ?? 'Semua Data' }}</h2>

                    @if ($aspirasis->isEmpty())
                        <p class="text-center text-muted" style="padding: 20px;">Data aspirasi tidak ditemukan pada tab ini.</p>
                    @else
                        <div class="table-scroll">
                            <table>
                                <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Tanggal</th>
                                    <th>NIS</th>
                                    <th>Kelas</th>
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
                                        <td>{{ $aspirasi->kelas }}</td>
                                        <td>{{ $aspirasi->kategori?->ket_kategori ?? '-' }}</td>
                                        <td>
                                            <span class="badge badge-{{ $aspirasi->status }}">
                                                {{ $statusLabels[$aspirasi->status] ?? ucfirst($aspirasi->status) }}
                                            </span>
                                        </td>
                                        <td>{{ $aspirasi->feedback ?: '-' }}</td>
                                        <td>
                                            <div style="display: flex; gap: 6px; align-items: center; flex-wrap: wrap;">
                                                <a class="btn btn-outline btn-sm" href="{{ route('admin.aspirasi.show', $aspirasi) }}">Lihat</a>

                                                @if ($statusTab === 'selesai')
                                                    @php
                                                        $canDelete = $aspirasi->created_at?->lte(now()->subDays(7)) ?? false;
                                                    @endphp

                                                    @if ($canDelete)
                                                        <form action="{{ route('admin.aspirasi.destroy', $aspirasi) }}" method="POST" onsubmit="return confirm('Hapus data aspirasi ini?');">
                                                            @csrf
                                                            @method('DELETE')
                                                            <button type="submit" class="btn btn-outline btn-sm" style="border-color: #dc2626; color: #dc2626;">
                                                                Hapus
                                                            </button>
                                                        </form>
                                                    @else
                                                        <span class="text-muted" style="font-size: 0.75rem;">Belum 7 hari</span>
                                                    @endif
                                                @endif
                                            </div>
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
