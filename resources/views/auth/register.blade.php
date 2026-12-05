@extends('layouts.app')

@section('title', 'Daftar Akun')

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
                <span class="eyebrow"><span class="status-dot"></span> GROW TOGETHER</span>
                <h1>Kampus nyaman<br>dimulai dari <span>kita.</span></h1>
                <p>Bergabunglah bersama komunitas kampus untuk menciptakan lingkungan belajar yang lebih baik.</p>
            </div>

            <div class="visual-card">
                <div class="visual-card-icon">+</div>
                <div>
                    <strong>Satu kepedulian membawa perubahan.</strong>
                    <span>Jadilah bagian dari CampusCare.</span>
                </div>
                <span class="card-arrow">&#8599;</span>
            </div>
        </div>

        <div class="visual-footer">
            <span>CampusCare � {{ date('Y') }}</span>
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
                <span class="form-kicker">MULAI BERGABUNG</span>
                <h2>Buat akunmu.</h2>
                <p>Isi informasi berikut untuk membuat akun CampusCare.</p>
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

            <form method="POST" action="{{ route('register.store') }}" class="auth-form">
                @csrf

                <div class="field-group">
                    <label for="name">Nama lengkap</label>
                    <input id="name" type="text" name="name"
                        value="{{ old('name') }}" placeholder="Nama lengkap"
                        autocomplete="name" required autofocus>
                </div>

                <div class="field-group">
                    <label for="email">Alamat email</label>
                    <input id="email" type="email" name="email"
                        value="{{ old('email') }}" placeholder="nama@email.com"
                        autocomplete="email" required>
                </div>

                <div class="field-group">
                    <label for="password">Password</label>
                    <input id="password" type="password" name="password"
                        placeholder="Minimal 8 karakter" autocomplete="new-password" required>
                </div>

                <div class="field-group">
                    <label for="password_confirmation">Konfirmasi password</label>
                    <input id="password_confirmation" type="password"
                        name="password_confirmation" placeholder="Ulangi password"
                        autocomplete="new-password" required>
                </div>

                <div class="role-notice">
                    <span>i</span>
                    <p>Pendaftaran terbuka untuk mahasiswa. Akun baru akan mendapatkan akses sebagai <strong>Mahasiswa</strong>.</p>
                </div>

                <button type="submit" class="primary-button">
                    Buat akun <span>&#8594;</span>
                </button>
            </form>

            <div class="auth-switch">
                Sudah punya akun? <a href="{{ route('login') }}">Masuk di sini</a>
            </div>
        </div>

        <div class="auth-bottom">
            <span>CampusCare Platform</span>
            <span>Made for campus communities.</span>
        </div>
    </main>
</div>
@endsection
