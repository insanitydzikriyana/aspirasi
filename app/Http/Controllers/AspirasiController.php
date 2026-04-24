<?php

namespace App\Http\Controllers;

use App\Models\Aspirasi;
use App\Models\Kategori;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

class AspirasiController extends Controller
{
    public function home(): View
    {
        return view('home');
    }

    public function form(): View
    {
        return view('aspirasi.form', [
            'kategoris' => Kategori::query()->orderBy('ket_kategori')->get(),
        ]);
    }

    public function status(Request $request): View
    {
        $nis = trim((string) $request->query('nis', ''));

        $aspirasis = Aspirasi::query()
            ->with('kategori')
            ->when($nis !== '', fn ($query) => $query->where('nis', $nis))
            ->latest()
            ->get();

        return view('aspirasi.status', [
            'nis' => $nis,
            'aspirasis' => $aspirasis,
        ]);
    }

    public function show(Request $request, Aspirasi $aspirasi): View|RedirectResponse
    {
        $nis = trim((string) $request->query('nis', ''));

        if ($nis !== '' && (string) $aspirasi->nis !== $nis) {
            return redirect()
                ->route('aspirasi.status', ['nis' => $nis])
                ->withErrors(['nis' => 'Aspirasi ini tidak sesuai dengan NIS yang kamu masukkan.']);
        }

        $aspirasi->load('kategori');

        return view('aspirasi.detail', [
            'aspirasi' => $aspirasi,
            'nis' => $nis,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'nis' => ['required', 'string', 'max:30'],
            'kelas' => ['required', 'string', 'max:50'],
            'kategori_id' => ['required', 'exists:kategoris,id'],
            'lokasi' => ['required', 'string', 'max:120'],
            'ket' => ['required', 'string', 'max:2000'],
        ]);

        Aspirasi::query()->create($validated + ['status' => 'menunggu']);

        return redirect()
            ->route('aspirasi.status', ['nis' => $validated['nis']])
            ->with('success', 'Aspirasi berhasil dikirim.');
    }

}
