<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Lokasi;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Illuminate\Database\QueryException;

class LokasiController extends Controller
{
    private array $jenisLokasi = [
        'gedung',
        'lapangan',
        'masjid',
        'lainnya',
    ];

    public function index(Request $request): View
    {
        $lokasis = Lokasi::query()
            ->when($request->search, function ($query, $search) {
                $query->where(function ($q) use ($search) {
                    $q->where('nama', 'like', "%{$search}%")
                      ->orWhere('keterangan', 'like', "%{$search}%");
                });
            })
            ->when($request->jenis, fn ($query, $jenis) =>
                $query->where('jenis', $jenis)
            )
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.lokasi.index', compact('lokasis'));
    }

    public function create(): View
    {
        return view('admin.lokasi.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'nama' => ['required', 'string', 'max:255'],
            'jenis' => ['required', Rule::in($this->jenisLokasi)],
            'keterangan' => ['nullable', 'string'],
        ]);

        Lokasi::create($validated);

        return redirect()->route('admin.lokasi.index')
            ->with('success', 'Lokasi berhasil ditambahkan.');
    }

    public function edit(Lokasi $lokasi): View
    {
        return view('admin.lokasi.edit', compact('lokasi'));
    }

    public function update(Request $request, Lokasi $lokasi): RedirectResponse
    {
        $validated = $request->validate([
            'nama' => ['required', 'string', 'max:255'],
            'jenis' => ['required', Rule::in($this->jenisLokasi)],
            'keterangan' => ['nullable', 'string'],
        ]);

        $lokasi->update($validated);

        return redirect()->route('admin.lokasi.index')
            ->with('success', 'Data lokasi berhasil diperbarui.');
    }

    public function destroy(Lokasi $lokasi): RedirectResponse
    {
        if ($lokasi->laporan()->exists()) {
            return back()->withErrors([
                'delete' => 'Lokasi tidak dapat dihapus karena masih digunakan dalam laporan.',
            ]);
        }

        try {
            $lokasi->delete();
        } catch (QueryException $exception) {
            return back()->withErrors([
                'delete' => 'Lokasi tidak dapat dihapus karena masih memiliki data terkait.',
            ]);
        }

        return redirect()->route('admin.lokasi.index')
            ->with('success', 'Lokasi berhasil dihapus.');
    }
}