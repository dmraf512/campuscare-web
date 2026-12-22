@if(auth()->user()->role === 'admin')
    @include('admin.partials.sidebar')
@else
    <nav class="border-b border-slate-200 bg-white">
        <div class="mx-auto flex max-w-7xl flex-wrap items-center justify-between gap-3 px-6 py-4">
            <span class="text-xl font-bold text-slate-800">Campus<span class="text-teal-700">Care</span></span>
            <div class="flex flex-wrap items-center gap-5 text-sm font-semibold text-slate-600">
                <a href="{{ route('petugas.dashboard') }}" class="hover:text-teal-700">Dashboard</a>
                <a href="{{ route('kelola.laporan.index') }}" class="hover:text-teal-700">Laporan</a>
                <a href="{{ route('kelola.tracking') }}" class="hover:text-teal-700">Tracking</a>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button class="text-red-600 hover:text-red-800">Keluar</button>
                </form>
            </div>
        </div>
    </nav>
@endif