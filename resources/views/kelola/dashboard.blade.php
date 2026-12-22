@extends('layouts.app')
@section('title', 'Dashboard Laporan')
@section('content')
@include('kelola.partials.nav')
<div class="min-h-screen bg-slate-50">
    <div class="mx-auto max-w-7xl px-6 py-10">
        <p class="text-sm font-semibold uppercase tracking-wider text-teal-700">CampusCare / Penanganan</p>
        <h1 class="mt-2 text-3xl font-bold text-slate-900">Dashboard Laporan</h1>
        <p class="mt-2 text-slate-500">Ringkasan laporan kerusakan fasilitas kampus.</p>

        <div class="mt-8 grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
            @foreach([['Total Laporan', $stat['total']], ['Diterima', $stat['terima']], ['Diproses', $stat['proses']], ['Selesai', $stat['selesai']]] as [$label, $angka])
                <div class="rounded-xl border border-slate-200 bg-white p-5">
                    <p class="text-sm font-medium text-slate-500">{{ $label }}</p>
                    <p class="mt-3 text-3xl font-semibold text-slate-900">{{ $angka }}</p>
                </div>
            @endforeach
        </div>

        <div class="mt-8 overflow-hidden rounded-xl border border-slate-200 bg-white">
            <div class="flex items-center justify-between border-b border-slate-100 px-6 py-5">
                <h2 class="font-semibold text-slate-800">Laporan Terbaru</h2>
                <a href="{{ route('kelola.laporan.index') }}" class="text-sm font-semibold text-teal-700 hover:text-teal-900">Lihat semua &rarr;</a>
            </div>
            <div class="divide-y divide-slate-100">
                @forelse($terbaru as $l)
                    <a href="{{ route('kelola.laporan.show', $l) }}" class="flex items-center justify-between gap-3 px-6 py-4 hover:bg-slate-50">
                        <div class="min-w-0">
                            <p class="truncate text-sm font-medium text-slate-800">{{ $l->judul }}</p>
                            <p class="mt-1 truncate text-xs text-slate-400">{{ $l->lokasi?->nama }} · {{ $l->user?->name }}</p>
                        </div>
                        <span class="rounded-full bg-teal-50 px-3 py-1 text-xs font-medium capitalize text-teal-700">{{ $l->status }}</span>
                    </a>
                @empty
                    <p class="px-6 py-8 text-center text-sm text-slate-400">Belum ada laporan.</p>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection