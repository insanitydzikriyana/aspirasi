<?php

namespace App\Http\Controllers;

use App\Models\Aspirasi;
use App\Models\Kategori;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

class AdminAspirasiController extends Controller
{
    public function index(Request $request): View
    {
        $nisInput = trim((string) $request->query('nis', ''));
        $kategoriId = trim((string) $request->query('kategori_id', ''));
        $tanggal = trim((string) $request->query('tanggal', ''));
        $bulan = trim((string) $request->query('bulan', ''));
        $statusTab = trim((string) $request->query('status_tab', 'semua'));

        if (! in_array($statusTab, ['semua', 'menunggu', 'diproses', 'selesai'], true)) {
            $statusTab = 'semua';
        }

        $nisList = collect(
            preg_split('/\s*,\s*/', $nisInput, -1, PREG_SPLIT_NO_EMPTY)
        )
            ->map(fn (string $nis) => trim($nis))
            ->filter()
            ->unique()
            ->values();

        $bulanDate = null;
        if ($bulan !== '') {
            try {
                $bulanDate = Carbon::createFromFormat('Y-m', $bulan);
            } catch (\Throwable) {
                $bulanDate = null;
            }
        }

        $aspirasiQuery = Aspirasi::query()
            ->with('kategori')
            ->when(
                $nisList->isNotEmpty(),
                fn ($query) => $query->whereIn('nis', $nisList->all())
            )
            ->when(
                $kategoriId !== '',
                fn ($query) => $query->where('kategori_id', $kategoriId)
            )
            ->when(
                $tanggal !== '',
                fn ($query) => $query->whereDate('created_at', $tanggal)
            )
            ->when(
                $bulanDate,
                fn ($query) => $query
                    ->whereYear('created_at', $bulanDate->year)
                    ->whereMonth('created_at', $bulanDate->month)
            );

        $allAspirasis = (clone $aspirasiQuery)
            ->latest()
            ->get();

        $aspirasis = (clone $aspirasiQuery)
            ->when(
                $statusTab === 'menunggu',
                fn ($query) => $query->where('status', 'menunggu')
            )
            ->when(
                $statusTab === 'diproses',
                fn ($query) => $query->where('status', 'diproses')
            )
            ->when(
                $statusTab === 'selesai',
                fn ($query) => $query->where('status', 'selesai')
            )
            ->latest()
            ->get();

        return view('admin.dashboard', [
            'aspirasis' => $aspirasis,
            'kategoris' => Kategori::query()->orderBy('ket_kategori')->get(),
            'nisInput' => $nisInput,
            'kategoriId' => $kategoriId,
            'tanggal' => $tanggal,
            'bulan' => $bulan,
            'statusTab' => $statusTab,
            'tabCounts' => [
                'semua' => $allAspirasis->count(),
                'menunggu' => $allAspirasis->where('status', 'menunggu')->count(),
                'diproses' => $allAspirasis->where('status', 'diproses')->count(),
                'selesai' => $allAspirasis->where('status', 'selesai')->count(),
            ],
            'stats' => [
                'total' => $allAspirasis->count(),
                'menunggu' => $allAspirasis->where('status', 'menunggu')->count(),
                'diproses' => $allAspirasis->where('status', 'diproses')->count(),
                'selesai' => $allAspirasis->where('status', 'selesai')->count(),
            ],
        ]);
    }

    public function show(Aspirasi $aspirasi): View
    {
        $aspirasi->load(['kategori', 'progressUpdates']);

        $historiAspirasi = Aspirasi::query()
            ->with('kategori')
            ->where('nis', $aspirasi->nis)
            ->where('id', '!=', $aspirasi->id)
            ->latest()
            ->get();

        return view('admin.detail', [
            'aspirasi' => $aspirasi,
            'historiAspirasi' => $historiAspirasi,
        ]);
    }

    public function update(Request $request, Aspirasi $aspirasi): RedirectResponse
    {
        if ($aspirasi->status === 'selesai') {
            return redirect()
                ->route('admin.aspirasi.show', $aspirasi)
                ->withErrors(['status' => 'Aspirasi yang sudah selesai tidak bisa diubah lagi.']);
        }

        $validated = $request->validate([
            'status' => ['required', 'in:menunggu,diproses,selesai'],
            'feedback' => ['nullable', 'string', 'max:2000'],
        ]);

        $validated['feedback'] = trim((string) ($validated['feedback'] ?? ''));
        $validated['feedback'] = $validated['feedback'] === '' ? null : $validated['feedback'];

        $aspirasi->fill($validated);
        $statusBerubah = $aspirasi->isDirty('status');
        $feedbackBerubah = $aspirasi->isDirty('feedback');

        if (! $statusBerubah && ! $feedbackBerubah) {
            return redirect()
                ->route('admin.aspirasi.show', $aspirasi)
                ->with('success', 'Tidak ada perubahan data.');
        }

        $aspirasi->save();

        if ($statusBerubah || $feedbackBerubah) {
            $catatanPerubahan = [];
            if ($statusBerubah) {
                $catatanPerubahan[] = 'Status diperbarui menjadi '.$this->statusLabel($aspirasi->status).'.';
            }
            if ($feedbackBerubah) {
                $catatanPerubahan[] = 'Umpan balik admin diperbarui.';
            }

            $aspirasi->progressUpdates()->create([
                'progress_percent' => $this->statusToPercent($aspirasi->status),
                'catatan' => implode(' ', $catatanPerubahan),
                'updated_by' => (string) $request->session()->get('admin_username', 'admin'),
            ]);
        }

        $redirectTab = match ($aspirasi->status) {
            'menunggu' => 'menunggu',
            'diproses' => 'diproses',
            'selesai' => 'selesai',
            default => 'semua',
        };

        return redirect()
            ->route('admin.dashboard', ['status_tab' => $redirectTab])
            ->with('success', 'Status dan feedback berhasil diperbarui.');
    }

    public function destroy(Aspirasi $aspirasi): RedirectResponse
    {
        if ($aspirasi->status !== 'selesai') {
            return redirect()
                ->route('admin.dashboard', ['status_tab' => 'selesai'])
                ->withErrors(['aspirasi' => 'Hapus hanya tersedia di tab Selesai.']);
        }

        $batasHapus = $aspirasi->created_at?->copy()->addDays(7);
        if (! $batasHapus || now()->lt($batasHapus)) {
            return redirect()
                ->route('admin.dashboard', ['status_tab' => 'selesai'])
                ->withErrors([
                    'aspirasi' => 'Aspirasi ini belum bisa dihapus. Bisa dihapus mulai '.$batasHapus?->format('d/m/Y H:i').'.',
                ]);
        }

        $aspirasi->delete();

        return redirect()
            ->route('admin.dashboard', ['status_tab' => 'selesai'])
            ->with('success', 'Aspirasi selesai berhasil dihapus.');
    }

    private function statusToPercent(string $status): int
    {
        return match ($status) {
            'menunggu' => 25,
            'diproses' => 65,
            'selesai' => 100,
            default => 0,
        };
    }

    private function statusLabel(string $status): string
    {
        return match ($status) {
            'menunggu' => 'Menunggu',
            'diproses' => 'Proses',
            'selesai' => 'Selesai',
            default => ucfirst($status),
        };
    }
}
