@extends('layouts.user')

@section('content')

<h2>Cek Status Laporan</h2>
<p class="subtitle">
    Pantau perkembangan laporan kerusakan fasilitas kampus.
</p>

<a href="{{ route('laporan.create') }}" class="btn">
    + Buat Laporan
</a>

<table class="table">
    <thead>
        <tr>
            <th>No</th>
            <th>Fasilitas</th>
            <th>Lokasi</th>
            <th>Tanggal</th>
            <th>Status</th>
            <th>Detail</th>
        </tr>
    </thead>

    <tbody>
        @forelse ($laporan as $index => $item)
            <tr>
                <td>{{ $index + 1 }}</td>
                <td>{{ $item->nama_fasilitas ?? '-' }}</td>
                <td>{{ $item->lokasi->nama ?? '-' }}</td>
                <td>{{ $item->created_at->format('d/m/Y') }}</td>
                <td>
                    <span class="status">
                        {{ $item->status }}
                    </span>
                </td>
                <td>
                    <a href="{{ route('laporan.show', $item->id) }}">
                        Lihat
                    </a>
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="6">
                    Belum ada laporan.
                </td>
            </tr>
        @endforelse
    </tbody>
</table>

@endsection