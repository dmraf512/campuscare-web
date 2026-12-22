@extends('layouts.app')
@section('title', 'Tracking Lokasi')
@section('content')
@include('kelola.partials.nav')
<div class="min-h-screen bg-slate-50">
    <div class="mx-auto max-w-7xl px-6 py-10">
        <p class="text-sm font-semibold uppercase tracking-wider text-teal-700">CampusCare / Penanganan</p>
        <h1 class="mt-2 text-3xl font-bold text-slate-900">Tracking per Lokasi</h1>
        <p class="mt-2 text-slate-500">Jumlah laporan di tiap lokasi berdasarkan status.</p>

        <div class="mt-6 overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
            <table class="w-full text-left text-sm">
                <thead class="bg-slate-50 text-xs uppercase tracking-wider text-slate-500">
                    <tr>
                        <th class="px-6 py-4">Lokasi</th>
                        <th class="px-6 py-4">Total</th>
                        <th class="px-6 py-4">Diterima</th>
                        <th class="px-6 py-4">Diproses</th>
                        <th class="px-6 py-4">Selesai</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($lokasis as $lokasi)
                        <tr class="hover:bg-slate-50">
                            <td class="px-6 py-4 font-semibold text-slate-800">{{ $lokasi->nama }}</td>
                            <td class="px-6 py-4">{{ $lokasi->total }}</td>
                            <td class="px-6 py-4">{{ $lokasi->terima }}</td>
                            <td class="px-6 py-4">{{ $lokasi->proses }}</td>
                            <td class="px-6 py-4">{{ $lokasi->selesai }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="px-6 py-14 text-center text-slate-500">Belum ada lokasi.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection