@extends('layouts.app')
@section('title', 'Edit Pengguna')
@section('content')
@include('admin.partials.sidebar')
<div class="min-h-screen bg-[#f5f7f8]">
    <header class="border-b border-slate-200 bg-white">
        <div class="mx-auto max-w-7xl px-6 py-5">
            <a href="{{ route('admin.dashboard') }}" class="text-xl font-bold text-slate-800">Campus<span class="text-[#168477]">care</span></a>
        </div>
    </header>

    <main class="mx-auto max-w-3xl px-6 py-10">
        <a href="{{ route('admin.users.index') }}" class="text-sm text-[#168477] hover:underline">&larr; Kembali ke Pengguna</a>

        <div class="mt-6">
            <p class="text-xs font-semibold tracking-[0.16em] text-[#168477]">USER MANAGEMENT / EDIT</p>
            <h1 class="mt-2 text-3xl font-semibold text-slate-900">Edit Pengguna</h1>
            <p class="mt-2 text-sm text-slate-500">Perbarui informasi akun {{ $user->name }}.</p>
        </div>

        <form method="POST" action="{{ route('admin.users.update', $user) }}" class="mt-8 space-y-5 rounded-xl border border-slate-200 bg-white p-6 md:p-8">
            @csrf
            @method('PUT')

            @if ($errors->any())
                <div class="rounded-lg border border-red-200 bg-red-50 p-4 text-sm text-red-700">
                    @foreach ($errors->all() as $error)<p>{{ $error }}</p>@endforeach
                </div>
            @endif

            <div>
                <label for="name" class="mb-2 block text-sm font-medium text-slate-700">Nama lengkap</label>
                <input id="name" name="name" value="{{ old('name', $user->name) }}" required maxlength="255" class="w-full rounded-lg border border-slate-200 px-4 py-3 text-sm outline-none focus:border-[#168477]">
            </div>

            <div>
                <label for="email" class="mb-2 block text-sm font-medium text-slate-700">Alamat email</label>
                <input id="email" type="email" name="email" value="{{ old('email', $user->email) }}" required class="w-full rounded-lg border border-slate-200 px-4 py-3 text-sm outline-none focus:border-[#168477]">
            </div>

            <div>
                <label for="role" class="mb-2 block text-sm font-medium text-slate-700">Role pengguna</label>
                <select id="role" name="role" required class="w-full rounded-lg border border-slate-200 bg-white px-4 py-3 text-sm outline-none focus:border-[#168477]">
                    <option value="mahasiswa" @selected(old('role', $user->role) === 'mahasiswa')>Mahasiswa</option>
                    <option value="petugas" @selected(old('role', $user->role) === 'petugas')>Petugas</option>
                    <option value="admin" @selected(old('role', $user->role) === 'admin')>Admin</option>
                </select>
            </div>

            <div class="rounded-lg bg-slate-50 p-4">
                <p class="text-sm font-medium text-slate-700">Ubah password (opsional)</p>
                <p class="mt-1 text-xs text-slate-500">Kosongkan jika tidak ingin mengganti password saat ini.</p>
            </div>

            <div>
                <label for="password" class="mb-2 block text-sm font-medium text-slate-700">Password baru</label>
                <input id="password" type="password" name="password" minlength="8" autocomplete="new-password" class="w-full rounded-lg border border-slate-200 px-4 py-3 text-sm outline-none focus:border-[#168477]">
            </div>

            <div>
                <label for="password_confirmation" class="mb-2 block text-sm font-medium text-slate-700">Konfirmasi password baru</label>
                <input id="password_confirmation" type="password" name="password_confirmation" minlength="8" autocomplete="new-password" class="w-full rounded-lg border border-slate-200 px-4 py-3 text-sm outline-none focus:border-[#168477]">
            </div>

            <div class="flex flex-wrap justify-end gap-3 border-t border-slate-100 pt-5">
                <a href="{{ route('admin.users.index') }}" class="rounded-lg border border-slate-200 px-5 py-3 text-sm font-medium text-slate-600 hover:bg-slate-50">Batal</a>
                <button class="rounded-lg bg-[#153b42] px-5 py-3 text-sm font-semibold text-white hover:bg-[#20515a]">Simpan Perubahan</button>
            </div>
        </form>
    </main>
</div>
@endsection