@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<div class="min-h-screen">
    <header class="dashboard-header">
        <a href="{{ route('dashboard') }}" class="brand dashboard-brand">
            <span class="brand-mark">C</span>
            <span>campus<span class="brand-light">care</span></span>
        </a>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button class="logout-button" type="submit">Keluar <span>?</span></button>
        </form>
    </header>

    <main class="dashboard-content">
        <span class="form-kicker">CAMPUSCARE / DASHBOARD</span>
        <div class="dashboard-welcome">
            <div>
                <h1>Halo, {{ auth()->user()->name }}.</h1>
                <p>Selamat datang kembali di CampusCare.</p>
            </div>
            <span class="role-badge">{{ ucfirst(auth()->user()->role) }}</span>
        </div>

        <div class="dashboard-placeholder">
            <span class="placeholder-icon">?</span>
            <h2>Ruang kerjamu sedang disiapkan.</h2>
            <p>Dashboard {{ strtolower($roleLabel) }} akan dikembangkan pada tahap berikutnya.</p>
        </div>
    </main>
</div>
@endsection
