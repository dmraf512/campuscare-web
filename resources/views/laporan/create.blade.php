@extends('layouts.user')

@section('content')

<h2>Form Pelaporan</h2>
<p class="subtitle">
    Laporkan kerusakan fasilitas kampus agar segera ditangani.
</p>

@if ($errors->any())
    <div style="color:red; margin-bottom:15px;">
        @foreach ($errors->all() as $error)
            <p>{{ $error }}</p>
        @endforeach
    </div>
@endif

@if (session('success'))
    <p style="color:green; margin-bottom:15px;">
        {{ session('success') }}
    </p>
@endif

<form action="{{ route('laporan.store') }}"
      method="POST"
      enctype="multipart/form-data">

    @csrf

    <div class="form-group">
        <label>Nama Fasilitas</label>
        <input type="text" name="nama_fasilitas"
               value="{{ old('nama_fasilitas') }}"
               placeholder="Contoh: Komputer Laboratorium" required>
    </div>

    <div class="form-group">
        <label>Kategori Fasilitas</label>
        <select name="kategori_fasilitas_id" required>
            <option value="">Pilih Kategori</option>

            @foreach ($kategori as $item)
                <option value="{{ $item->id }}">
                    {{ $item->nama }}
                </option>
            @endforeach
        </select>
    </div>

    <div class="form-group">
        <label>Lokasi</label>
        <select name="lokasi_id" required>
            <option value="">Pilih Lokasi</option>

            @foreach ($lokasi as $item)
                <option value="{{ $item->id }}">
                    {{ $item->nama }}
                </option>
            @endforeach
        </select>
    </div>

    <div class="form-group">
        <label>Deskripsi Kerusakan</label>
        <textarea name="deskripsi" rows="5"
                  placeholder="Jelaskan kerusakan fasilitas..."
                  required>{{ old('deskripsi') }}</textarea>
    </div>

    <div class="form-group">
        <label>Foto Kerusakan (Opsional)</label>
        <input type="file" name="foto" accept="image/*">
    </div>

    <button type="submit" class="btn">
        Kirim Laporan
    </button>

</form>

@endsection