@extends('layouts.app')

@section('title', 'Masuk')

@section('content')
<div class="auth-shell">
    <section class="auth-visual">
        <div class="visual-top">
            <a href="/" class="brand">
                <span class="brand-mark">C</span>
                <span>campus<span class="brand-light">care</span></span>
            </a>
            <span class="visual-label">CAMPUS FACILITY PLATFORM</span>
        </div>

        <div class="visual-content">
            <div class="visual-orbit orbit-one"></div>
            <div class="visual-orbit orbit-two"></div>

            <div class="visual-copy">
                <span class="eyebrow"><span class="status-dot"></span> SATU PLATFORM, SATU KAMPUS</span>
                <h1>Ruang kampus<br>yang lebih <span>terawat.</span></h1>
                <p>Laporkan kendala, pantau fasilitas, dan ikut menjaga lingkungan kampus tetap nyaman untuk semua.</p>
            </div>

            <div class="visual-card">
                <div class="visual-card-icon">+</div>
                <div>
                    <strong>Peduli lingkungan kampus.</strong>
                    <span>Mulai dari hal kecil, berdampak untuk semua.</span>
                </div>
                <span class="card-arrow">&#8599;</span>
            </div>
        </div>

        <div class="visual-footer">
<span>CampusCare &copy; {{ date('Y') }}</span>
            <span>Built for a better campus experience.</span>
        </div>
    </section>

    <main class="auth-main">
        <div class="auth-mobile-brand">
            <span class="brand-mark">C</span>
            <span>campus<span class="brand-light">care</span></span>
        </div>

        <div class="auth-form-wrap">
            <div class="form-heading">
                <span class="form-kicker">SELAMAT DATANG KEMBALI</span>
                <h2>Senang melihatmu lagi.</h2>
                <p>Masuk ke akun CampusCare untuk melanjutkan.</p>
            </div>

            @if ($errors->any())
                <div class="form-alert">
                    <span>!</span>
                    <div>
                        @foreach ($errors->all() as $error)
                            <p>{{ $error }}</p>
                        @endforeach
                    </div>
                </div>
            @endif

            @if (session('status'))
                <div class="form-success">{{ session('status') }}</div>
            @endif

            <form method="POST" action="{{ route('login.store') }}" class="auth-form">
                @csrf

                <div class="field-group">
                    <label for="email">Alamat email</label>
                    <input id="email" type="email" name="email"
                        value="{{ old('email') }}" placeholder="nama@email.com"
                        autocomplete="email" required autofocus>
                </div>

                <div class="field-group">
                    <div class="field-label-row">
                        <label for="password">Password</label>
                    </div>
                    <input id="password" type="password" name="password"
                        placeholder="Masukkan password" autocomplete="current-password" required>
                </div>

                <label class="remember-option">
                    <input type="checkbox" name="remember" value="1">
                    <span>Ingat saya</span>
                </label>

                <button type="submit" class="primary-button">
                    Masuk ke CampusCare <span>&#8594;</span>
                </button>
            </form>

            <div class="auth-switch">
                Belum punya akun? <a href="{{ route('register') }}">Daftar sekarang</a>
            </div>
        </div>

        <div class="auth-bottom">
<span>CampusCare &copy; {{ date('Y') }}</span>
            <span>Made for campus communities.</span>
        </div>
    </main>
</div>
@endsection
