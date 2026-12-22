@extends('layouts.user')

@section('content')

<h2>Detail Laporan</h2>
<p class="subtitle">
    Informasi lengkap laporan kerusakan fasilitas kampus.
</p>

<div class="form-group">
    <label>Nama Fasilitas</label>
    <p>{{ $laporan->nama_fasilitas }}</p>
</div>

<div class="form-group">
    <label>Lokasi</label>
    <p>{{ $laporan->lokasi->nama ?? '-' }}</p>
</div>

<div class="form-group">
    <label>Kategori</label>
    <p>{{ $laporan->Kategori->nama ?? '-' }}</p>
</div>

<div class="form-group">
    <label>Deskripsi Kerusakan</label>
    <p>{{ $laporan->deskripsi }}</p>
</div>

<div class="form-group">
    <label>Tanggal Laporan</label>
    <p>{{ $laporan->created_at->format('d-m-Y H:i') }}</p>
</div>

<div class="form-group">
    <label>Status Laporan</label>
    <span class="status">
        {{ $laporan->status }}
    </span>
</div>

@if ($laporan->foto)
    <div class="form-group">
        <label>Foto Kerusakan</label>
        <br>
        <img
            src="{{ asset('storage/' . $laporan->foto) }}"
            alt="Foto kerusakan"
            style="max-width:300px; border-radius:12px; margin-top:10px;"
        >
    </div>
@endif

@if ($laporan->catatan_penanganan)
    <div class="form-group">
        <label>Catatan Penanganan</label>
        <p>{{ $laporan->catatan_penanganan }}</p>
    </div>
@endif

<a href="{{ route('mahasiswa.laporan.index') }}" class="btn">
    Kembali ke Cek Status
</a>

@endsection