@extends('layouts.app')
@section('title', 'Detail Laporan')
@section('content')
@include('kelola.partials.nav')
<div class="min-h-screen bg-slate-50">
    <div class="mx-auto max-w-4xl px-6 py-10">
        <a href="{{ route('kelola.laporan.index') }}" class="text-sm font-semibold text-slate-500 hover:text-teal-700">&larr; Kembali ke daftar</a>
        <h1 class="mt-4 text-3xl font-bold text-slate-900">{{ $laporan->judul }}</h1>

        @if(session('success'))
            <div class="mt-5 rounded-xl border border-emerald-200 bg-emerald-50 px-5 py-3 text-sm text-emerald-700">{{ session('success') }}</div>
        @endif

        <div class="mt-6 rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
            <dl class="grid gap-4 text-sm sm:grid-cols-2">
                <div><dt class="text-slate-400">Pelapor</dt><dd class="font-semibold text-slate-800">{{ $laporan->user?->name }}</dd></div>
                <div><dt class="text-slate-400">Tanggal lapor</dt><dd class="font-semibold text-slate-800">{{ $laporan->created_at?->format('d M Y H:i') }}</dd></div>
                <div><dt class="text-slate-400">Lokasi</dt><dd class="font-semibold text-slate-800">{{ $laporan->lokasi?->nama }}</dd></div>
                <div><dt class="text-slate-400">Kategori</dt><dd class="font-semibold text-slate-800">{{ $laporan->kategori?->nama }}</dd></div>
                <div><dt class="text-slate-400">Fasilitas</dt><dd class="font-semibold text-slate-800">{{ $laporan->nama_fasilitas ?: '—' }}</dd></div>
                <div><dt class="text-slate-400">Ditangani oleh</dt><dd class="font-semibold text-slate-800">{{ $laporan->petugas?->name ?: '—' }}</dd></div>
            </dl>
            <p class="mt-5 text-sm text-slate-400">Deskripsi</p>
            <p class="mt-1 text-slate-700">{{ $laporan->deskripsi }}</p>

            @if($laporan->foto)
                <img src="{{ asset('storage/'.$laporan->foto) }}" alt="Foto laporan" class="mt-5 max-h-80 rounded-xl border border-slate-200">
            @endif
        </div>

        <form method="POST" action="{{ route('kelola.laporan.update', $laporan) }}" class="mt-6 rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
            @csrf
            @method('PUT')
            <h2 class="font-bold text-slate-900">Ubah Status</h2>

            <label class="mt-4 block text-sm font-semibold text-slate-700">Status</label>
            <select name="status" class="mt-2 w-full rounded-xl border border-slate-200 px-4 py-3 text-sm">
                @foreach(['terima' => 'Diterima', 'proses' => 'Diproses', 'selesai' => 'Selesai'] as $v => $label)
                    <option value="{{ $v }}" @selected(old('status', $laporan->status) === $v)>{{ $label }}</option>
                @endforeach
            </select>

            <label class="mt-4 block text-sm font-semibold text-slate-700">Catatan penanganan</label>
            <textarea name="catatan_penanganan" rows="4" class="mt-2 w-full rounded-xl border border-slate-200 px-4 py-3 text-sm">{{ old('catatan_penanganan', $laporan->catatan_penanganan) }}</textarea>
            @error('status') <p class="mt-2 text-sm text-red-600">{{ $message }}</p> @enderror

            <button class="mt-5 rounded-xl bg-teal-700 px-6 py-3 text-sm font-semibold text-white hover:bg-teal-800">Simpan</button>
        </form>
    </div>
</div>
@endsection