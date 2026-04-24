@extends('layouts.app')

@section('title', 'Form Aspirasi')

@section('content')
    <header>
        <div>
            <h1>&#128221; Form Aspirasi</h1>
            <div class="subtitle">Isi data pengaduan sarana sekolah</div>
        </div>
        <div class="nav-btns">
            <a class="btn btn-secondary btn-sm" href="{{ route('home') }}">&larr; Beranda</a>
            <a class="btn btn-outline btn-sm" href="{{ route('aspirasi.status') }}">&#128203; Cek Status</a>
        </div>
    </header>

    <div class="container" style="max-width: 500px;">
        @include('partials.alerts')

        <div class="card">
            <h2 class="text-center">Kirim Aspirasi Baru</h2>
            <form action="{{ route('aspirasi.store') }}" method="POST">
                @csrf

                <div class="form-group">
                    <label for="nis">NIS</label>
                    <input id="nis" name="nis" value="{{ old('nis') }}" placeholder="Masukkan NIS" required>
                </div>

                <div class="form-group">
                    <label for="kelas">Kelas</label>
                    <input id="kelas" name="kelas" value="{{ old('kelas') }}" placeholder="Contoh: X-RPL-1" required>
                </div>

                <div class="form-group">
                    <label for="kategori_id">Kategori</label>
                    <select id="kategori_id" name="kategori_id" required>
                        <option value="">Pilih kategori</option>
                        @foreach ($kategoris as $kategori)
                            <option value="{{ $kategori->id }}" @selected(old('kategori_id') == $kategori->id)>
                                {{ $kategori->ket_kategori }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="form-group">
                    <label for="lokasi">Lokasi</label>
                    <input id="lokasi" name="lokasi" value="{{ old('lokasi') }}" placeholder="Contoh: Gedung A Lantai 2" required>
                </div>

                <div class="form-group">
                    <label for="ket">Keterangan</label>
                    <textarea id="ket" name="ket" rows="4" placeholder="Jelaskan permasalahan..." required>{{ old('ket') }}</textarea>
                </div>

                <button type="submit" class="btn btn-primary btn-full">&#128228; Kirim Aspirasi</button>
            </form>
        </div>
    </div>
@endsection
