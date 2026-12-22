<style>
    body:has(.admin-sidebar) {
        padding-left: 264px;
    }

    .admin-sidebar {
        position: fixed;
        inset: 0 auto 0 0;
        z-index: 50;
        display: flex;
        width: 264px;
        flex-direction: column;
        background: #153b42;
        color: white;
        padding: 26px 18px;
    }

    body:has(.admin-sidebar) header {
        display: none !important;
    }

    .admin-nav-link {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 12px 14px;
        border-radius: 11px;
        color: #c1d3d4;
        font-size: 14px;
        font-weight: 500;
        transition: .2s;
    }

    .admin-nav-link:hover {
        background: rgba(255, 255, 255, .09);
        color: white;
    }

    .admin-nav-link.active {
        background: #168477;
        color: white;
        font-weight: 700;
    }

    @media(max-width: 760px) {
        body:has(.admin-sidebar) {
            padding-left: 0;
        }

        .admin-sidebar {
            position: relative;
            width: 100%;
            height: auto;
            padding: 16px;
        }

        .admin-sidebar nav {
            display: flex;
            gap: 7px;
            overflow-x: auto;
            margin-top: 16px;
        }

        .admin-nav-link {
            flex-shrink: 0;
            padding: 10px 12px;
            font-size: 12px;
        }

        .admin-sidebar-footer {
            display: none;
        }
    }
</style>

<aside class="admin-sidebar">
    <a href="{{ route('admin.dashboard') }}" class="mb-10 flex items-center gap-3 px-2">
        <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-[#168477] text-xl font-bold">C</span>
        <span class="text-xl font-bold tracking-tight">Campus<span class="text-[#55c7b4]">Care</span></span>
    </a>

    <p class="mb-3 px-3 text-[10px] font-bold uppercase tracking-[.2em] text-slate-400">
        Menu Utama
    </p>

    <nav class="flex flex-col gap-2">
        <a href="{{ route('admin.dashboard') }}"
            class="admin-nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
            <span>▦</span> Dashboard
        </a>

        <a href="{{ route('admin.users.index') }}"
            class="admin-nav-link {{ request()->routeIs('admin.users.*') ? 'active' : '' }}">
            <span>♙</span> Manajemen User
        </a>

        <a href="{{ route('admin.lokasi.index') }}"
            class="admin-nav-link {{ request()->routeIs('admin.lokasi.*') ? 'active' : '' }}">
            <span>⌖</span> Manajemen Lokasi
        </a>

        <a href="{{ route('kelola.laporan.index') }}"
            class="admin-nav-link {{ request()->routeIs('kelola.laporan.*') ? 'active' : '' }}">
            <span>✎</span> Kelola Laporan
        </a>

        <a href="{{ route('kelola.tracking') }}"
            class="admin-nav-link {{ request()->routeIs('kelola.tracking') ? 'active' : '' }}">
            <span>◎</span> Tracking Lokasi
        </a>
    </nav>

    <div class="admin-sidebar-footer mt-auto border-t border-white/10 pt-5">
        <p class="truncate px-3 text-sm font-semibold">{{ auth()->user()->name }}</p>
        <p class="px-3 pt-1 text-xs text-slate-400">Administrator</p>

        <form method="POST" action="{{ route('logout') }}" class="mt-4">
            @csrf
            <button type="submit" class="w-full rounded-xl px-3 py-3 text-left text-sm font-semibold text-red-300 transition hover:bg-red-500/10">
                Keluar dari Akun
            </button>
        </form>
    </div>
</aside>