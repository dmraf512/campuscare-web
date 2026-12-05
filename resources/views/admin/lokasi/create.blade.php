@extends('layouts.app')

@section('title', 'Tambah Lokasi')

@section('content')
@include('admin.partials.sidebar')
<div class="min-h-screen bg-slate-50 px-6 py-10">
    <div class="mx-auto max-w-2xl">
        <a href="{{ route('admin.lokasi.index') }}" class="text-sm font-semibold text-teal-700 hover:text-teal-900">&larr; Kembali ke Lokasi</a>

        <div class="mt-6 rounded-2xl border border-slate-200 bg-white p-8 shadow-sm">
            <p class="text-sm font-semibold uppercase tracking-wider text-teal-700">CampusCare / Admin</p>
            <h1 class="mt-2 text-2xl font-bold text-slate-900">Tambah Lokasi</h1>
            <p class="mt-2 text-sm text-slate-500">Masukkan informasi lokasi fasilitas kampus.</p>

            <form method="POST" action="{{ route('admin.lokasi.store') }}" class="mt-8 space-y-6">
                @csrf

                <div>
                    <label class="mb-2 block text-sm font-semibold text-slate-700">Nama Lokasi</label>
                    <input type="text" name="nama" value="{{ old('nama') }}" required placeholder="Contoh: Gedung Fakultas Teknik" class="w-full rounded-xl border border-slate-200 px-4 py-3 outline-none focus:border-teal-600 focus:ring-2 focus:ring-teal-100">
                    @error('nama') <p class="mt-2 text-sm text-red-600">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="mb-2 block text-sm font-semibold text-slate-700">Jenis Lokasi</label>
                    <select name="jenis" required class="w-full rounded-xl border border-slate-200 px-4 py-3 outline-none focus:border-teal-600 focus:ring-2 focus:ring-teal-100">
                        <option value="">Pilih jenis lokasi</option>
                        @foreach(['gedung' => 'Gedung', 'lapangan' => 'Lapangan', 'masjid' => 'Masjid', 'lainnya' => 'Lainnya'] as $value => $label)
                            <option value="{{ $value }}" @selected(old('jenis') === $value)>{{ $label }}</option>
                        @endforeach
                    </select>
                    @error('jenis') <p class="mt-2 text-sm text-red-600">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="mb-2 block text-sm font-semibold text-slate-700">Keterangan <span class="font-normal text-slate-400">(Opsional)</span></label>
                    <textarea name="keterangan" rows="4" placeholder="Deskripsi singkat lokasi..." class="w-full rounded-xl border border-slate-200 px-4 py-3 outline-none focus:border-teal-600 focus:ring-2 focus:ring-teal-100">{{ old('keterangan') }}</textarea>
                    @error('keterangan') <p class="mt-2 text-sm text-red-600">{{ $message }}</p> @enderror
                </div>

                <div class="flex justify-end gap-3 border-t border-slate-100 pt-6">
                    <a href="{{ route('admin.lokasi.index') }}" class="rounded-xl border border-slate-200 px-5 py-3 text-sm font-semibold text-slate-600 hover:bg-slate-50">Batal</a>
                    <button class="rounded-xl bg-teal-700 px-6 py-3 text-sm font-semibold text-white hover:bg-teal-800">Simpan Lokasi</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection