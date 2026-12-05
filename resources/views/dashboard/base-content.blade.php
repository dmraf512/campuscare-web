<div class="min-h-screen bg-[#f5f7f8]">
    <header class="border-b border-slate-200/80 bg-white">
        <div class="mx-auto flex max-w-7xl items-center justify-between px-6 py-5">
            <a href="{{ route('dashboard') }}" class="flex items-center gap-2.5">
                <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-[#153b42] text-lg font-bold text-white">C</span>
                <span class="text-xl font-bold tracking-tight text-slate-800">ampus<span class="text-[#168477]">care</span></span>
            </a>

            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="flex items-center gap-2 rounded-lg border border-slate-200 px-4 py-2.5 text-sm font-medium text-slate-600 transition hover:border-red-200 hover:bg-red-50 hover:text-red-600">
                    Keluar
                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                        <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/>
                        <path d="M16 17l5-5-5-5M21 12H9"/>
                    </svg>
                </button>
            </form>
        </div>
    </header>

    <main class="mx-auto max-w-7xl px-6 py-10">
        <div class="mb-9">
            <div class="mb-3 flex items-center gap-2 text-xs font-semibold tracking-[0.16em] text-[#168477]">
                <span class="h-2 w-2 rounded-full bg-[#168477]"></span>
                CAMPUSCARE / DASHBOARD
            </div>

            <div class="flex flex-wrap items-end justify-between gap-4">
                <div>
                    <h1 class="text-3xl font-semibold tracking-tight text-slate-900">
                        Halo, {{ auth()->user()->name }}.
                    </h1>
                    <p class="mt-2 text-sm text-slate-500">
                        Selamat datang di CampusCare. Mari jaga fasilitas kampus bersama.
                    </p>
                </div>

                <span class="rounded-full bg-[#e4f3ef] px-4 py-2 text-sm font-semibold text-[#167568]">
                    {{ $roleLabel }}
                </span>
            </div>
        </div>

        <section class="overflow-hidden rounded-2xl bg-[#153b42] p-7 text-white md:p-9">
            <div class="max-w-2xl">
                <span class="text-xs font-semibold tracking-[0.18em] text-teal-200">CAMPUSCARE PLATFORM</span>
                <h2 class="mt-4 text-2xl font-semibold leading-snug md:text-3xl">
                    Kampus yang nyaman dimulai dari kepedulian kita.
                </h2>
                <p class="mt-3 max-w-xl text-sm leading-6 text-slate-300">
                    Satu tempat untuk memantau fasilitas dan membantu menciptakan lingkungan kampus yang lebih baik.
                </p>
            </div>
            <div class="mt-7 flex items-center gap-2 text-sm font-medium text-teal-200">
                <span class="h-2 w-2 rounded-full bg-emerald-400"></span>
                Akun berhasil terhubung
            </div>
        </section>

        <section class="mt-8 grid gap-5 md:grid-cols-3">
            <div class="rounded-xl border border-slate-200 bg-white p-6">
                <span class="text-sm font-medium text-slate-500">Status akun</span>
                <p class="mt-3 text-xl font-semibold text-slate-800">Aktif</p>
                <p class="mt-1 text-xs text-slate-400">Akun CampusCare kamu siap digunakan.</p>
            </div>

            <div class="rounded-xl border border-slate-200 bg-white p-6">
                <span class="text-sm font-medium text-slate-500">Peran pengguna</span>
                <p class="mt-3 text-xl font-semibold text-slate-800">{{ $roleLabel }}</p>
                <p class="mt-1 text-xs text-slate-400">Hak akses sesuai peran akun.</p>
            </div>

            <div class="rounded-xl border border-slate-200 bg-white p-6">
                <span class="text-sm font-medium text-slate-500">Bergabung sejak</span>
                <p class="mt-3 text-xl font-semibold text-slate-800">{{ auth()->user()->created_at->format('d M Y') }}</p>
                <p class="mt-1 text-xs text-slate-400">Tanggal pembuatan akun.</p>
            </div>
        </section>

        <section class="mt-8 rounded-xl border border-slate-200 bg-white p-6 md:p-7">
            <div class="flex items-center gap-3">
                <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-[#e4f3ef] text-[#168477]">
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                        <path d="M12 8v4l3 2"/>
                        <circle cx="12" cy="12" r="9"/>
                    </svg>
                </div>
                <div>
                    <h2 class="font-semibold text-slate-800">Aktivitas dan layanan kampus</h2>
                    <p class="mt-1 text-sm text-slate-500">Fitur lainnya sedang dalam tahap pengembangan.</p>
                </div>
            </div>

            <div class="mt-6 rounded-lg border border-dashed border-slate-200 bg-slate-50 px-5 py-8 text-center">
                <p class="text-sm font-medium text-slate-600">Belum ada aktivitas untuk ditampilkan.</p>
                <p class="mt-1 text-xs text-slate-400">Informasi laporan dan fasilitas akan muncul di sini setelah fitur tersedia.</p>
            </div>
        </section>

        <footer class="mt-10 border-t border-slate-200 pt-5 text-xs text-slate-400">
            CampusCare © {{ date('Y') }} · Platform pengelolaan fasilitas kampus.
        </footer>
    </main>
</div>
