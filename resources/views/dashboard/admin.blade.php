@extends('layouts.app')

@section('title', 'Dashboard Admin')

@section('content')
@include('admin.partials.sidebar')
<div class="min-h-screen bg-[#f5f7f8]">
    <header class="border-b border-slate-200 bg-white">
        <div class="mx-auto flex max-w-7xl items-center justify-between px-6 py-5">
            <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-2.5">
                <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-[#153b42] text-lg font-bold text-white">C</span>
                <span class="text-xl font-bold tracking-tight text-slate-800">ampus<span class="text-[#168477]">care</span></span>
            </a>

            <div class="flex items-center gap-4">
                <span class="hidden text-sm text-slate-500 sm:block">{{ auth()->user()->name }}</span>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="rounded-lg border border-slate-200 px-4 py-2.5 text-sm font-medium text-slate-600 transition hover:border-red-200 hover:bg-red-50 hover:text-red-600">
                        Keluar
                    </button>
                </form>
            </div>
        </div>
    </header>

    <main class="mx-auto max-w-7xl px-6 py-10">
        <div class="mb-8">
            <div class="mb-3 flex items-center gap-2 text-xs font-semibold tracking-[0.16em] text-[#168477]">
                <span class="h-2 w-2 rounded-full bg-[#168477]"></span>
                CAMPUSCARE / ADMINISTRATION
            </div>

            <h1 class="text-3xl font-semibold tracking-tight text-slate-900">
                Dashboard Admin
            </h1>
            <p class="mt-2 text-sm text-slate-500">
                Selamat datang, {{ auth()->user()->name }}. Berikut ringkasan pengelolaan CampusCare.
            </p>
        </div>

        <section class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
            <div class="rounded-xl border border-slate-200 bg-white p-5">
                <p class="text-sm font-medium text-slate-500">Total Pengguna</p>
                <p class="mt-3 text-3xl font-semibold text-slate-900">{{ number_format($statistics['users']) }}</p>
                <p class="mt-2 text-xs text-slate-400">Seluruh akun terdaftar</p>
            </div>

            <div class="rounded-xl border border-slate-200 bg-white p-5">
                <p class="text-sm font-medium text-slate-500">Mahasiswa</p>
                <p class="mt-3 text-3xl font-semibold text-slate-900">{{ number_format($statistics['mahasiswa']) }}</p>
                <p class="mt-2 text-xs text-slate-400">Akun mahasiswa</p>
            </div>

            <div class="rounded-xl border border-slate-200 bg-white p-5">
                <p class="text-sm font-medium text-slate-500">Petugas</p>
                <p class="mt-3 text-3xl font-semibold text-slate-900">{{ number_format($statistics['petugas']) }}</p>
                <p class="mt-2 text-xs text-slate-400">Akun petugas kampus</p>
            </div>

            <div class="rounded-xl border border-slate-200 bg-white p-5">
                <p class="text-sm font-medium text-slate-500">Lokasi Kampus</p>
                <p class="mt-3 text-3xl font-semibold text-slate-900">{{ number_format($statistics['lokasi']) }}</p>
                <p class="mt-2 text-xs text-slate-400">Lokasi yang terdaftar</p>
            </div>
        </section>

        <section class="mt-6 rounded-2xl bg-[#153b42] p-7 text-white md:p-8">
            <p class="text-xs font-semibold tracking-[0.18em] text-teal-200">ADMINISTRATION OVERVIEW</p>
            <h2 class="mt-3 text-2xl font-semibold">Semua pengelolaan dalam satu tempat.</h2>
            <p class="mt-2 max-w-2xl text-sm leading-6 text-slate-300">
                Pantau akun pengguna dan data lokasi kampus melalui dashboard administrasi CampusCare.
            </p>
            <div class="mt-6 flex flex-wrap gap-6 text-sm text-slate-300">
                <span>Administrator: <strong class="text-white">{{ $statistics['admin'] }}</strong></span>
                <span>Total lokasi: <strong class="text-white">{{ $statistics['lokasi'] }}</strong></span>
            </div>
        </section>

        <section class="mt-8 grid gap-6 lg:grid-cols-2">
            <div class="overflow-hidden rounded-xl border border-slate-200 bg-white">
                <div class="flex items-center justify-between border-b border-slate-100 px-6 py-5">
                    <div>
                        <h2 class="font-semibold text-slate-800">Pengguna Terbaru</h2>
                        <p class="mt-1 text-xs text-slate-400">5 akun terakhir terdaftar</p>
                    </div>
                    <span class="rounded-lg bg-slate-100 px-3 py-1.5 text-xs font-medium text-slate-500">Pengguna</span>
                </div>

                <div class="divide-y divide-slate-100">
                    @forelse ($recentUsers as $user)
                        <div class="flex items-center justify-between gap-3 px-6 py-4">
                            <div class="min-w-0">
                                <p class="truncate text-sm font-medium text-slate-800">{{ $user->name }}</p>
                                <p class="mt-1 truncate text-xs text-slate-400">{{ $user->email }}</p>
                            </div>
                            <span class="shrink-0 rounded-full px-3 py-1 text-xs font-medium
                                {{ $user->role === 'admin' ? 'bg-purple-50 text-purple-700' : ($user->role === 'petugas' ? 'bg-blue-50 text-blue-700' : 'bg-emerald-50 text-emerald-700') }}">
                                {{ ucfirst($user->role) }}
                            </span>
                        </div>
                    @empty
                        <p class="px-6 py-8 text-center text-sm text-slate-400">Belum ada pengguna.</p>
                    @endforelse
                </div>
            </div>

            <div class="overflow-hidden rounded-xl border border-slate-200 bg-white">
                <div class="flex items-center justify-between border-b border-slate-100 px-6 py-5">
                    <div>
                        <h2 class="font-semibold text-slate-800">Lokasi Kampus</h2>
                        <p class="mt-1 text-xs text-slate-400">Data lokasi yang terdaftar</p>
                    </div>
                    <span class="rounded-lg bg-slate-100 px-3 py-1.5 text-xs font-medium text-slate-500">Lokasi</span>
                </div>

                <div class="divide-y divide-slate-100">
                    @forelse ($recentLocations as $lokasi)
                        <div class="flex items-center justify-between gap-3 px-6 py-4">
                            <div class="min-w-0">
                                <p class="truncate text-sm font-medium text-slate-800">{{ $lokasi->nama }}</p>
                                <p class="mt-1 truncate text-xs text-slate-400">{{ $lokasi->keterangan ?: 'Tidak ada keterangan' }}</p>
                            </div>
                            <span class="shrink-0 rounded-full bg-teal-50 px-3 py-1 text-xs font-medium capitalize text-teal-700">
                                {{ $lokasi->jenis }}
                            </span>
                        </div>
                    @empty
                        <p class="px-6 py-8 text-center text-sm text-slate-400">Belum ada lokasi terdaftar.</p>
                    @endforelse
                </div>
            </div>
        </section>

        <footer class="mt-10 border-t border-slate-200 pt-5 text-xs text-slate-400">
            CampusCare © {{ date('Y') }} · Administration Panel
        </footer>
    </main>
</div>
@endsection
