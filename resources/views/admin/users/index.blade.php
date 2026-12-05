@extends('layouts.app')
@section('title', 'Manajemen Pengguna')
@section('content')
@include('admin.partials.sidebar')
<div class="min-h-screen bg-[#f5f7f8]">
    <header class="border-b border-slate-200 bg-white">
        <div class="mx-auto flex max-w-7xl items-center justify-between px-6 py-5">
            <a href="{{ route('admin.dashboard') }}" class="text-xl font-bold tracking-tight text-slate-800">Campus<span class="text-[#168477]">care</span></a>
            <div class="flex items-center gap-4">
                <span class="hidden text-sm text-slate-500 sm:block">{{ auth()->user()->name }}</span>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button class="rounded-lg border border-slate-200 px-4 py-2 text-sm text-slate-600 hover:bg-red-50 hover:text-red-600">Keluar</button>
                </form>
            </div>
        </div>
    </header>

    <main class="mx-auto max-w-7xl px-6 py-10">
        <a href="{{ route('admin.dashboard') }}" class="text-sm text-[#168477] hover:underline">&larr; Kembali ke Dashboard</a>

        <div class="mt-6 flex flex-wrap items-end justify-between gap-4">
            <div>
                <p class="text-xs font-semibold tracking-[0.16em] text-[#168477]">ADMINISTRATION / USERS</p>
                <h1 class="mt-2 text-3xl font-semibold tracking-tight text-slate-900">Manajemen Pengguna</h1>
                <p class="mt-2 text-sm text-slate-500">Kelola akun dan hak akses pengguna CampusCare.</p>
            </div>
            <a href="{{ route('admin.users.create') }}" class="rounded-lg bg-[#153b42] px-5 py-3 text-sm font-semibold text-white transition hover:bg-[#20515a]">+ Tambah Pengguna</a>
        </div>

        @if (session('success'))
            <div class="mt-6 rounded-lg border border-emerald-200 bg-emerald-50 px-5 py-3 text-sm text-emerald-700">{{ session('success') }}</div>
        @endif

        @if ($errors->any())
            <div class="mt-6 rounded-lg border border-red-200 bg-red-50 px-5 py-3 text-sm text-red-700">
                @foreach ($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        @endif

        <section class="mt-7 overflow-hidden rounded-xl border border-slate-200 bg-white">
            <form method="GET" action="{{ route('admin.users.index') }}" class="flex flex-col gap-3 border-b border-slate-100 p-5 sm:flex-row">
                <input type="search" name="search" value="{{ request('search') }}" placeholder="Cari nama atau email pengguna..." class="min-w-0 flex-1 rounded-lg border border-slate-200 px-4 py-2.5 text-sm outline-none focus:border-[#168477] focus:ring-2 focus:ring-[#168477]/10">
                <select name="role" class="rounded-lg border border-slate-200 px-4 py-2.5 text-sm outline-none focus:border-[#168477]">
                    <option value="">Semua Role</option>
                    <option value="mahasiswa" @selected(request('role') === 'mahasiswa')>Mahasiswa</option>
                    <option value="petugas" @selected(request('role') === 'petugas')>Petugas</option>
                    <option value="admin" @selected(request('role') === 'admin')>Admin</option>
                </select>
                <button class="rounded-lg bg-slate-800 px-5 py-2.5 text-sm font-medium text-white hover:bg-slate-700">Filter</button>
                <a href="{{ route('admin.users.index') }}" class="rounded-lg border border-slate-200 px-5 py-2.5 text-center text-sm text-slate-600 hover:bg-slate-50">Reset</a>
            </form>

            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="bg-slate-50 text-xs uppercase tracking-wide text-slate-500">
                        <tr>
                            <th class="px-6 py-4 font-semibold">Pengguna</th>
                            <th class="px-6 py-4 font-semibold">Role</th>
                            <th class="px-6 py-4 font-semibold">Terdaftar</th>
                            <th class="px-6 py-4 text-right font-semibold">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse ($users as $user)
                            <tr class="transition hover:bg-slate-50/70">
                                <td class="px-6 py-4">
                                    <p class="font-medium text-slate-800">{{ $user->name }}</p>
                                    <p class="mt-1 text-xs text-slate-400">{{ $user->email }}</p>
                                </td>
                                <td class="px-6 py-4">
                                    <span class="rounded-full px-3 py-1 text-xs font-medium {{ $user->role === 'admin' ? 'bg-purple-50 text-purple-700' : ($user->role === 'petugas' ? 'bg-blue-50 text-blue-700' : 'bg-emerald-50 text-emerald-700') }}">{{ ucfirst($user->role) }}</span>
                                </td>
                                <td class="whitespace-nowrap px-6 py-4 text-slate-500">{{ $user->created_at->format('d M Y') }}</td>
                                <td class="whitespace-nowrap px-6 py-4">
                                    <div class="flex justify-end gap-2">
                                        <a href="{{ route('admin.users.edit', $user) }}" class="rounded-lg border border-slate-200 px-3 py-2 text-xs font-medium text-slate-600 hover:border-[#168477] hover:text-[#168477]">Edit</a>
                                        @if ($user->id !== auth()->id())
                                            <form method="POST" action="{{ route('admin.users.destroy', $user) }}" onsubmit="return confirm('Yakin ingin menghapus akun {{ $user->name }}?')">
                                                @csrf
                                                @method('DELETE')
                                                <button class="rounded-lg border border-red-100 px-3 py-2 text-xs font-medium text-red-600 hover:bg-red-50">Hapus</button>
                                            </form>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="4" class="px-6 py-12 text-center text-sm text-slate-400">Tidak ada pengguna yang ditemukan.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="border-t border-slate-100 px-6 py-4">
                {{ $users->links() }}
            </div>
        </section>

        <p class="mt-4 text-xs text-slate-400">Menampilkan {{ $users->firstItem() ?? 0 }}–{{ $users->lastItem() ?? 0 }} dari {{ $users->total() }} pengguna.</p>
    </main>
</div>
@endsection