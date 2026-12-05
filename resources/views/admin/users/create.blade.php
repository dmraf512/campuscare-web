@extends('layouts.app')
@section('title', 'Tambah Pengguna')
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
            <p class="text-xs font-semibold tracking-[0.16em] text-[#168477]">USER MANAGEMENT / CREATE</p>
            <h1 class="mt-2 text-3xl font-semibold text-slate-900">Tambah Pengguna</h1>
            <p class="mt-2 text-sm text-slate-500">Buat akun baru dan tentukan hak aksesnya.</p>
        </div>

        <form method="POST" action="{{ route('admin.users.store') }}" class="mt-8 space-y-5 rounded-xl border border-slate-200 bg-white p-6 md:p-8">
            @csrf

            @if ($errors->any())
                <div class="rounded-lg border border-red-200 bg-red-50 p-4 text-sm text-red-700">
                    @foreach ($errors->all() as $error)<p>{{ $error }}</p>@endforeach
                </div>
            @endif

            <div>
                <label for="name" class="mb-2 block text-sm font-medium text-slate-700">Nama lengkap</label>
                <input id="name" name="name" value="{{ old('name') }}" required maxlength="255" class="w-full rounded-lg border border-slate-200 px-4 py-3 text-sm outline-none focus:border-[#168477] focus:ring-2 focus:ring-[#168477]/10">
            </div>

            <div>
                <label for="email" class="mb-2 block text-sm font-medium text-slate-700">Alamat email</label>
                <input id="email" type="email" name="email" value="{{ old('email') }}" required class="w-full rounded-lg border border-slate-200 px-4 py-3 text-sm outline-none focus:border-[#168477] focus:ring-2 focus:ring-[#168477]/10">
            </div>

            <div>
                <label for="role" class="mb-2 block text-sm font-medium text-slate-700">Role pengguna</label>
                <select id="role" name="role" required class="w-full rounded-lg border border-slate-200 bg-white px-4 py-3 text-sm outline-none focus:border-[#168477]">
                    <option value="mahasiswa" @selected(old('role') === 'mahasiswa')>Mahasiswa</option>
                    <option value="petugas" @selected(old('role') === 'petugas')>Petugas</option>
                    <option value="admin" @selected(old('role') === 'admin')>Admin</option>
                </select>
            </div>

            <div>
                <label for="password" class="mb-2 block text-sm font-medium text-slate-700">Password</label>
                <input id="password" type="password" name="password" required minlength="8" autocomplete="new-password" class="w-full rounded-lg border border-slate-200 px-4 py-3 text-sm outline-none focus:border-[#168477]">
                <p class="mt-1 text-xs text-slate-400">Minimal 8 karakter.</p>
            </div>

            <div>
                <label for="password_confirmation" class="mb-2 block text-sm font-medium text-slate-700">Konfirmasi password</label>
                <input id="password_confirmation" type="password" name="password_confirmation" required minlength="8" autocomplete="new-password" class="w-full rounded-lg border border-slate-200 px-4 py-3 text-sm outline-none focus:border-[#168477]">
            </div>

            <div class="flex flex-wrap justify-end gap-3 border-t border-slate-100 pt-5">
                <a href="{{ route('admin.users.index') }}" class="rounded-lg border border-slate-200 px-5 py-3 text-sm font-medium text-slate-600 hover:bg-slate-50">Batal</a>
                <button class="rounded-lg bg-[#153b42] px-5 py-3 text-sm font-semibold text-white hover:bg-[#20515a]">Simpan Pengguna</button>
            </div>
        </form>
    </main>
</div>
@endsection