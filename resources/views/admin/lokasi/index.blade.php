@extends('layouts.app')

@section('title', 'Manajemen Lokasi')

@section('content')
@include('admin.partials.sidebar')
<div class="min-h-screen bg-slate-50">
    <div class="mx-auto max-w-7xl px-6 py-10">
        <div class="mb-8 flex flex-wrap items-center justify-between gap-4">
            <div>
                <p class="text-sm font-semibold uppercase tracking-wider text-teal-700">CampusCare / Admin</p>
                <h1 class="mt-2 text-3xl font-bold text-slate-900">Manajemen Lokasi</h1>
                <p class="mt-2 text-slate-500">Kelola lokasi dan area fasilitas kampus.</p>
            </div>
            <a href="{{ route('admin.lokasi.create') }}" class="rounded-xl bg-teal-700 px-5 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-teal-800">
                + Tambah Lokasi
            </a>
        </div>

        @if(session('success'))
            <div class="mb-5 rounded-xl border border-emerald-200 bg-emerald-50 px-5 py-3 text-sm text-emerald-700">{{ session('success') }}</div>
        @endif

        @if($errors->has('delete'))
            <div class="mb-5 rounded-xl border border-red-200 bg-red-50 px-5 py-3 text-sm text-red-700">{{ $errors->first('delete') }}</div>
        @endif

        <div class="mb-6 rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
            <form method="GET" action="{{ route('admin.lokasi.index') }}" class="flex flex-wrap gap-3">
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama atau keterangan lokasi..." class="min-w-0 flex-1 rounded-xl border border-slate-200 px-4 py-3 text-sm outline-none focus:border-teal-600 focus:ring-2 focus:ring-teal-100">
                <select name="jenis" class="rounded-xl border border-slate-200 px-4 py-3 text-sm outline-none focus:border-teal-600">
                    <option value="">Semua Jenis</option>
                    @foreach(['gedung' => 'Gedung', 'lapangan' => 'Lapangan', 'masjid' => 'Masjid', 'lainnya' => 'Lainnya'] as $value => $label)
                        <option value="{{ $value }}" @selected(request('jenis') === $value)>{{ $label }}</option>
                    @endforeach
                </select>
                <button class="rounded-xl bg-slate-900 px-5 py-3 text-sm font-semibold text-white hover:bg-slate-700">Filter</button>
                <a href="{{ route('admin.lokasi.index') }}" class="rounded-xl border border-slate-200 px-5 py-3 text-sm font-semibold text-slate-600 hover:bg-slate-50">Reset</a>
            </form>
        </div>

        <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
            <div class="flex items-center justify-between border-b border-slate-100 px-6 py-5">
                <h2 class="font-bold text-slate-900">Daftar Lokasi</h2>
                <span class="text-sm text-slate-500">{{ $lokasis->total() }} lokasi ditemukan</span>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="bg-slate-50 text-xs uppercase tracking-wider text-slate-500">
                        <tr>
                            <th class="px-6 py-4">Nama Lokasi</th>
                            <th class="px-6 py-4">Jenis</th>
                            <th class="px-6 py-4">Keterangan</th>
                            <th class="px-6 py-4">Dibuat</th>
                            <th class="px-6 py-4 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse($lokasis as $lokasi)
                            <tr class="transition hover:bg-slate-50">
                                <td class="px-6 py-4 font-semibold text-slate-800">{{ $lokasi->nama }}</td>
                                <td class="px-6 py-4">
                                    <span class="rounded-full bg-teal-50 px-3 py-1 text-xs font-semibold capitalize text-teal-700">{{ $lokasi->jenis }}</span>
                                </td>
                                <td class="max-w-xs truncate px-6 py-4 text-slate-500">{{ $lokasi->keterangan ?: '—' }}</td>
                                <td class="whitespace-nowrap px-6 py-4 text-slate-500">{{ $lokasi->created_at?->format('d M Y') }}</td>
                                <td class="whitespace-nowrap px-6 py-4 text-right">
                                    <a href="{{ route('admin.lokasi.edit', $lokasi) }}" class="font-semibold text-teal-700 hover:text-teal-900">Edit</a>
                                    <form method="POST" action="{{ route('admin.lokasi.destroy', $lokasi) }}" class="ml-3 inline" onsubmit="return confirm('Yakin ingin menghapus lokasi ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button class="font-semibold text-red-600 hover:text-red-800">Hapus</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-6 py-14 text-center text-slate-500">Belum ada lokasi yang sesuai.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="border-t border-slate-100 px-6 py-4">
                {{ $lokasis->links() }}
            </div>
        </div>

        <a href="{{ route('admin.dashboard') }}" class="mt-6 inline-flex text-sm font-semibold text-slate-500 hover:text-teal-700">&larr; Kembali ke Dashboard</a>
    </div>
</div>
@endsection