<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use App\Models\Laporan;
use App\Models\Lokasi;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class KelolaLaporanController extends Controller
{
    private array $statuses = ['terima', 'proses', 'selesai'];

    public function dashboard(): View
    {
        $stat = [
            'total'   => Laporan::count(),
            'terima'  => Laporan::where('status', 'terima')->count(),
            'proses'  => Laporan::where('status', 'proses')->count(),
            'selesai' => Laporan::where('status', 'selesai')->count(),
        ];
        $terbaru = Laporan::with(['lokasi', 'user'])->latest()->take(5)->get();

        return view('kelola.dashboard', compact('stat', 'terbaru'));
    }

    public function index(Request $request): View
    {
        $laporans = Laporan::with(['user', 'lokasi', 'kategori'])
            ->when($request->status, fn ($q, $s) => $q->where('status', $s))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('kelola.index', compact('laporans'));
    }

    public function show(Laporan $laporan): View
    {
        $laporan->load(['user', 'lokasi', 'kategori', 'petugas']);

        return view('kelola.show', compact('laporan'));
    }

    public function update(Request $request, Laporan $laporan): RedirectResponse
    {
        $validated = $request->validate([
            'status'             => ['required', Rule::in($this->statuses)],
            'catatan_penanganan' => ['nullable', 'string'],
        ]);

        $laporan->update([
            'status'             => $validated['status'],
            'catatan_penanganan' => $validated['catatan_penanganan'] ?? null,
            'petugas_id' => Auth::id(),
            'tanggal_selesai'    => $validated['status'] === 'selesai' ? now() : null,
        ]);

        return redirect()->route('kelola.laporan.show', $laporan)
            ->with('success', 'Status laporan berhasil diperbarui.');
    }

    public function tracking(): View
    {
        $lokasis = Lokasi::withCount([
            'laporan as total',
            'laporan as terima'  => fn ($q) => $q->where('status', 'terima'),
            'laporan as proses'  => fn ($q) => $q->where('status', 'proses'),
            'laporan as selesai' => fn ($q) => $q->where('status', 'selesai'),
        ])->orderBy('nama')->get();

        return view('kelola.tracking', compact('lokasis'));
    }
}