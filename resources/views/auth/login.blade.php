@extends('layouts.app')

@section('content')

<style>
    :root {
        --ink: #1C2541;
        --slate: #3A506B;
        --amber: #F4A300;
        --amber-dark: #C97F00;
        --paper: #F8F7F4;
        --line: #E6E3DA;
    }

    .login-wrap {
        min-height: calc(100vh - 160px);
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 2rem 1rem;
    }

    .login-shell {
        width: 100%;
        max-width: 920px;
        background: #fff;
        border-radius: 22px;
        overflow: hidden;
        box-shadow: 0 20px 50px rgba(28, 37, 65, 0.12);
        display: grid;
        grid-template-columns: 1.05fr 1fr;
    }

    .login-brand {
        background: linear-gradient(160deg, var(--ink) 0%, var(--slate) 100%);
        color: #fff;
        padding: 3rem 2.5rem;
        position: relative;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        overflow: hidden;
    }

    .login-brand::after {
        content: "";
        position: absolute;
        inset: 0;
        background-image: repeating-linear-gradient(90deg, rgba(255,255,255,0.05) 0 2px, transparent 2px 26px);
        pointer-events: none;
    }

    .login-brand .brand-mark {
        display: flex;
        align-items: center;
        gap: 0.6rem;
        font-family: Georgia, 'Times New Roman', serif;
        font-size: 1.25rem;
        font-weight: 700;
        position: relative;
        z-index: 1;
    }

    .login-brand .brand-mark .glyph {
        width: 38px;
        height: 38px;
        border-radius: 10px;
        background: var(--amber);
        color: var(--ink);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.1rem;
        flex-shrink: 0;
    }

    .login-brand .brand-copy {
        position: relative;
        z-index: 1;
        margin-top: 2.5rem;
    }

    .login-brand .brand-copy h2 {
        font-family: Georgia, 'Times New Roman', serif;
        font-size: clamp(1.5rem, 2.6vw, 2rem);
        line-height: 1.3;
        margin-bottom: 0.75rem;
    }

    .login-brand .brand-copy p {
        color: rgba(255,255,255,0.75);
        font-size: 0.92rem;
        max-width: 34ch;
    }

    .login-brand .brand-stats {
        position: relative;
        z-index: 1;
        display: flex;
        gap: 1.75rem;
        margin-top: 2.5rem;
    }

    .login-brand .brand-stats div strong {
        display: block;
        font-size: 1.35rem;
        font-family: Georgia, serif;
    }

    .login-brand .brand-stats div span {
        font-size: 0.75rem;
        color: rgba(255,255,255,0.65);
        letter-spacing: 0.02em;
        text-transform: uppercase;
    }

    .login-form-side {
        padding: 3rem 2.5rem;
        display: flex;
        flex-direction: column;
        justify-content: center;
    }

    .login-form-side .eyebrow {
        font-size: 0.75rem;
        font-weight: 700;
        letter-spacing: 0.08em;
        text-transform: uppercase;
        color: var(--amber-dark);
        margin-bottom: 0.4rem;
    }

    .login-form-side h3 {
        font-family: Georgia, 'Times New Roman', serif;
        color: var(--ink);
        font-weight: 700;
        margin-bottom: 0.35rem;
    }

    .login-form-side .subtitle {
        color: var(--slate);
        font-size: 0.9rem;
        margin-bottom: 1.75rem;
    }

    .form-label {
        font-weight: 600;
        font-size: 0.85rem;
        color: var(--ink);
    }

    .login-form-side .form-control {
        border-radius: 10px;
        border-color: var(--line);
        padding: 0.65rem 0.9rem;
        font-size: 0.95rem;
    }

    .login-form-side .form-control:focus {
        border-color: var(--amber);
        box-shadow: 0 0 0 3px rgba(244, 163, 0, 0.15);
    }

    .password-field {
        position: relative;
    }

    .password-field .toggle-pw {
        position: absolute;
        right: 0.75rem;
        top: 50%;
        transform: translateY(-50%);
        background: none;
        border: none;
        color: var(--slate);
        font-size: 0.8rem;
        font-weight: 600;
        cursor: pointer;
    }

    .form-check-input:checked {
        background-color: var(--amber);
        border-color: var(--amber);
    }

    .form-check-label {
        font-size: 0.88rem;
        color: var(--slate);
    }

    .btn-login {
        background: var(--amber);
        border: none;
        color: var(--ink);
        font-weight: 700;
        border-radius: 10px;
        padding: 0.7rem;
        transition: background .18s ease, transform .12s ease;
    }

    .btn-login:hover {
        background: var(--amber-dark);
        color: #fff;
    }

    .btn-login:active {
        transform: scale(0.98);
    }

    .divider-text {
        display: flex;
        align-items: center;
        gap: 0.75rem;
        color: var(--slate);
        font-size: 0.78rem;
        margin: 1.5rem 0;
    }

    .divider-text::before,
    .divider-text::after {
        content: "";
        flex: 1;
        height: 1px;
        background: var(--line);
    }

    .register-hint {
        text-align: center;
        font-size: 0.9rem;
        color: var(--slate);
    }

    .register-hint a {
        color: var(--amber-dark);
        font-weight: 700;
        text-decoration: none;
    }

    .register-hint a:hover { text-decoration: underline; }

    .alert-soft {
        background: #FBE9E7;
        color: #C0392B;
        border: none;
        border-radius: 10px;
        font-size: 0.88rem;
    }

    @media (max-width: 767.98px) {
        .login-shell { grid-template-columns: 1fr; }
        .login-brand { display: none; }
        .login-form-side { padding: 2.25rem 1.5rem; }
    }
</style>

<div class="login-wrap">
    <div class="login-shell">

        <div class="login-brand">
            <div class="brand-mark">
                <span class="glyph">&#127891;</span>
                <span>Perpus Digital by Dika</span>
            </div>

            <div class="brand-copy">
                <h2>Satu akun untuk seluruh akses akademik Anda.</h2>
                <p>Kelola perkuliahan, koleksi pustaka, dan layanan kampus dalam satu portal terpadu.</p>
            </div>

            <div class="brand-stats">
                <div>
                    <strong>12k+</strong>
                    <span>Mahasiswa Aktif</span>
                </div>
                <div>
                    <strong>350+</strong>
                    <span>Koleksi Pustaka</span>
                </div>
                <div>
                    <strong>24/7</strong>
                    <span>Akses Layanan</span>
                </div>
            </div>
        </div>

        <div class="login-form-side">
            <div class="eyebrow">Portal Akademik</div>
            <h3>Masuk ke Akun Anda</h3>
            <p class="subtitle">Silakan masuk menggunakan email dan kata sandi terdaftar.</p>

            @if ($errors->any())
                <div class="alert alert-soft mb-3" role="alert">
                    {{ $errors->first() }}
                </div>
            @endif

            <form method="POST" action="{{ route('login.post') }}">
                @csrf
                <div class="mb-3">
                    <label class="form-label">Email</label>
                    <input type="email" name="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email') }}" placeholder="nama@kampus.ac.id" required autofocus>
                </div>

                <div class="mb-3">
                    <label class="form-label">Password</label>
                    <div class="password-field">
                        <input type="password" name="password" id="password" class="form-control @error('password') is-invalid @enderror" placeholder="Masukkan kata sandi" required>
                        <button type="button" class="toggle-pw" onclick="const p=document.getElementById('password'); const isPw=p.type==='password'; p.type = isPw ? 'text' : 'password'; this.textContent = isPw ? 'Sembunyikan' : 'Tampilkan';">Tampilkan</button>
                    </div>
                </div>

                <div class="d-flex justify-content-between align-items-center mb-3">
                    <div class="form-check">
                        <input type="checkbox" name="remember" class="form-check-input" id="remember">
                        <label class="form-check-label" for="remember">Ingat saya</label>
                    </div>
                    @if (Route::has('password.request'))
                        <a href="{{ route('password.request') }}" class="small text-decoration-none" style="color: var(--slate); font-weight: 600;">Lupa password?</a>
                    @endif
                </div>

                <button class="btn btn-login w-100">Masuk</button>
            </form>

            <div class="divider-text">atau</div>

            <div class="register-hint">
                Belum punya akun? <a href="{{ route('register') }}">Daftar sekarang</a>
            </div>
        </div>

    </div>
</div>
@endsection