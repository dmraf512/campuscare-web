@extends('layouts.app')
@section('title', 'Kelola Laporan')
@section('content')
@include('kelola.partials.nav')
<div class="min-h-screen bg-slate-50">
    <div class="mx-auto max-w-7xl px-6 py-10">
        <p class="text-sm font-semibold uppercase tracking-wider text-teal-700">CampusCare / Penanganan</p>
        <h1 class="mt-2 text-3xl font-bold text-slate-900">Kelola Laporan</h1>

        @if(session('success'))
            <div class="mt-5 rounded-xl border border-emerald-200 bg-emerald-50 px-5 py-3 text-sm text-emerald-700">{{ session('success') }}</div>
        @endif

        <form method="GET" class="mt-6 flex gap-3">
            <select name="status" class="rounded-xl border border-slate-200 px-4 py-3 text-sm">
                <option value="">Semua Status</option>
                @foreach(['terima' => 'Diterima', 'proses' => 'Diproses', 'selesai' => 'Selesai'] as $v => $label)
                    <option value="{{ $v }}" @selected(request('status') === $v)>{{ $label }}</option>
                @endforeach
            </select>
            <button class="rounded-xl bg-slate-900 px-5 py-3 text-sm font-semibold text-white hover:bg-slate-700">Filter</button>
            <a href="{{ route('kelola.laporan.index') }}" class="rounded-xl border border-slate-200 px-5 py-3 text-sm font-semibold text-slate-600 hover:bg-slate-50">Reset</a>
        </form>

        <div class="mt-6 overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="bg-slate-50 text-xs uppercase tracking-wider text-slate-500">
                        <tr>
                            <th class="px-6 py-4">Judul</th>
                            <th class="px-6 py-4">Pelapor</th>
                            <th class="px-6 py-4">Lokasi</th>
                            <th class="px-6 py-4">Kategori</th>
                            <th class="px-6 py-4">Status</th>
                            <th class="px-6 py-4 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse($laporans as $l)
                            <tr class="hover:bg-slate-50">
                                <td class="px-6 py-4 font-semibold text-slate-800">{{ $l->judul }}</td>
                                <td class="px-6 py-4 text-slate-500">{{ $l->user?->name }}</td>
                                <td class="px-6 py-4 text-slate-500">{{ $l->lokasi?->nama }}</td>
                                <td class="px-6 py-4 text-slate-500">{{ $l->kategori?->nama }}</td>
                                <td class="px-6 py-4">
                                    <span class="rounded-full bg-teal-50 px-3 py-1 text-xs font-semibold capitalize text-teal-700">{{ $l->status }}</span>
                                </td>
                                <td class="px-6 py-4 text-right">
                                    <a href="{{ route('kelola.laporan.show', $l) }}" class="font-semibold text-teal-700 hover:text-teal-900">Detail</a>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="6" class="px-6 py-14 text-center text-slate-500">Belum ada laporan.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="border-t border-slate-100 px-6 py-4">{{ $laporans->links() }}</div>
        </div>
    </div>
</div>
@endsection