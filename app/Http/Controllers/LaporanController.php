<?php

namespace App\Http\Controllers;


use Illuminate\Http\Request;
use App\Models\Laporan;
use App\Models\Lokasi;
use App\Models\KategoriFasilitas;

class LaporanController extends Controller
{
    public function index()
    {
        $laporan = Laporan::where('user_id', auth()->id())
            ->latest()->get();
        return view('laporan.index', compact('laporan'));
    }

    public function create()
    {
        $lokasi = Lokasi::all();
        $kategori = KategoriFasilitas::all();

        return view('laporan.create', compact('lokasi', 'kategori'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_fasilitas' => 'required|string|max:255',
            'lokasi_id' => 'required|exists:lokasi,id',
            'kategori_fasilitas_id' => 'required|exists:kategori_fasilitas,id',
            'deskripsi' => 'required|string',
            'foto' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $foto = null;

        if ($request->hasFile('foto')) {
            $foto = $request->file('foto')->store('laporan', 'public');
        }

        Laporan::create([
            'judul' => $request->nama_fasilitas,
            'user_id' => auth()->id(),
            'lokasi_id' => $request->lokasi_id,
            'kategori_fasilitas_id' => $request->kategori_fasilitas_id,
            'nama_fasilitas' => $request->nama_fasilitas,
            'deskripsi' => $request->deskripsi,
            'foto' => $foto,
            'status' => 'Terima'
        ]);

        return redirect()->route('mahasiswa.laporan.index')
            ->with('succes', 'Laporan berhasil dikirim!');
    }

    public function show($id)
    {
        $laporan = Laporan::where('user_id', auth()->id())
            ->findOrFail($id);

        return view('laporan.show', compact('laporan'));
    }
}
