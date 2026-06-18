@extends('layouts.app')

@section('title', 'Login')

@section('styles')
<style>
    /* ═══════════════════════════════════════════════════════════════
       LOGIN PAGE STYLES — FWC26-inspired immersive login
       ═══════════════════════════════════════════════════════════════ */

    .login-wrapper {
        display: flex;
        align-items: center;
        justify-content: center;
        min-height: 100vh;
        padding: 24px;
        position: relative;
        z-index: 1;
    }

    /* ── Decorative diagonal lines ─────────────────────────── */
    .login-wrapper::before {
        content: '';
        position: fixed;
        top: -50%;
        right: -20%;
        width: 800px;
        height: 200%;
        background: repeating-linear-gradient(
            -45deg,
            transparent,
            transparent 80px,
            rgba(175, 234, 0, 0.015) 80px,
            rgba(175, 234, 0, 0.015) 82px
        );
        pointer-events: none;
        animation: diagonalSlide 20s linear infinite;
    }

    @keyframes diagonalSlide {
        0%   { transform: translateY(0); }
        100% { transform: translateY(160px); }
    }

    .login-container {
        width: 100%;
        max-width: 440px;
        animation: loginFadeIn 0.6s ease-out;
    }

    @keyframes loginFadeIn {
        from {
            opacity: 0;
            transform: translateY(20px) scale(0.98);
        }
        to {
            opacity: 1;
            transform: translateY(0) scale(1);
        }
    }

    /* ── Logo / Branding Area ──────────────────────────────── */
    .login-brand {
        text-align: center;
        margin-bottom: 40px;
    }

    .login-logo {
        width: 64px;
        height: 64px;
        background: var(--color-accent);
        border-radius: var(--radius-lg);
        display: inline-flex;
        align-items: center;
        justify-content: center;
        margin-bottom: 20px;
        font-weight: 900;
        font-size: 1.4rem;
        color: #000;
        letter-spacing: 0.05em;
        box-shadow: 0 0 40px rgba(175, 234, 0, 0.2);
    }

    .login-title {
        font-size: 2rem;
        font-weight: 800;
        letter-spacing: -0.02em;
        line-height: 1.1;
        margin-bottom: 8px;
    }

    .login-subtitle {
        font-size: 0.95rem;
        color: var(--color-text-muted);
        font-weight: 400;
    }

    /* ── Card ──────────────────────────────────────────────── */
    .login-card {
        background: var(--color-bg-card);
        border: 1px solid var(--color-border);
        border-radius: var(--radius-xl);
        padding: 36px;
        position: relative;
        overflow: hidden;
        transition: var(--transition-base);
    }

    .login-card:hover {
        border-color: var(--color-border-hover);
    }

    /* Accent top line */
    .login-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 10%;
        right: 10%;
        height: 2px;
        background: linear-gradient(90deg, transparent, var(--color-accent), transparent);
        opacity: 0.6;
    }

    /* ── Form Elements ────────────────────────────────────── */
    .form-group {
        margin-bottom: 20px;
    }

    .form-label {
        display: block;
        font-size: 0.8rem;
        font-weight: 600;
        letter-spacing: 0.1em;
        text-transform: uppercase;
        color: var(--color-text-muted);
        margin-bottom: 8px;
    }

    .form-input {
        width: 100%;
        padding: 14px 18px;
        background: var(--color-bg-surface);
        border: 1px solid var(--color-border);
        border-radius: var(--radius-md);
        color: var(--color-text);
        font-family: var(--font-primary);
        font-size: 0.95rem;
        font-weight: 400;
        outline: none;
        transition: var(--transition-fast);
    }

    .form-input::placeholder {
        color: var(--color-text-dim);
    }

    .form-input:focus {
        border-color: var(--color-accent);
        box-shadow: 0 0 0 3px var(--color-accent-dim);
        background: var(--color-bg-elevated);
    }

    .form-input.is-invalid {
        border-color: var(--color-danger);
        box-shadow: 0 0 0 3px rgba(255, 71, 87, 0.15);
    }

    /* ── Remember Me ──────────────────────────────────────── */
    .form-check {
        display: flex;
        align-items: center;
        gap: 10px;
        margin-bottom: 24px;
    }

    .form-check-input {
        width: 18px;
        height: 18px;
        accent-color: var(--color-accent);
        cursor: pointer;
        border-radius: 4px;
    }

    .form-check-label {
        font-size: 0.85rem;
        color: var(--color-text-muted);
        cursor: pointer;
        user-select: none;
    }

    /* ── Submit Button ────────────────────────────────────── */
    .btn-login {
        width: 100%;
        padding: 16px 24px;
        background: var(--color-accent);
        color: #000;
        border: none;
        border-radius: var(--radius-md);
        font-family: var(--font-primary);
        font-size: 0.9rem;
        font-weight: 800;
        letter-spacing: 0.12em;
        text-transform: uppercase;
        cursor: pointer;
        transition: var(--transition-fast);
        position: relative;
        overflow: hidden;
    }

    .btn-login:hover {
        background: #c4ff1a;
        box-shadow: 0 0 30px rgba(175, 234, 0, 0.3);
        transform: translateY(-1px);
    }

    .btn-login:active {
        transform: translateY(0);
        box-shadow: 0 0 15px rgba(175, 234, 0, 0.2);
    }

    /* Shine effect on hover */
    .btn-login::after {
        content: '';
        position: absolute;
        top: 0;
        left: -100%;
        width: 100%;
        height: 100%;
        background: linear-gradient(90deg, transparent, rgba(255,255,255,0.2), transparent);
        transition: 0.5s;
    }

    .btn-login:hover::after {
        left: 100%;
    }

    /* ── Error Alert ──────────────────────────────────────── */
    .alert-error {
        background: rgba(255, 71, 87, 0.1);
        border: 1px solid rgba(255, 71, 87, 0.3);
        border-radius: var(--radius-md);
        padding: 12px 16px;
        margin-bottom: 20px;
        font-size: 0.85rem;
        color: #ff6b7a;
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .alert-error svg {
        flex-shrink: 0;
    }

    /* ── Demo Credentials Hint ────────────────────────────── */
    .login-hint {
        text-align: center;
        margin-top: 24px;
        padding: 16px;
        background: var(--color-accent-dim);
        border-radius: var(--radius-md);
        border: 1px solid rgba(175, 234, 0, 0.1);
    }

    .login-hint p {
        font-size: 0.8rem;
        color: var(--color-text-muted);
        margin-bottom: 4px;
    }

    .login-hint code {
        font-size: 0.8rem;
        color: var(--color-accent);
        background: rgba(0,0,0,0.3);
        padding: 2px 8px;
        border-radius: 4px;
        font-weight: 600;
    }

    /* ── Footer ───────────────────────────────────────────── */
    .login-footer {
        text-align: center;
        margin-top: 32px;
        font-size: 0.75rem;
        color: var(--color-text-dim);
        letter-spacing: 0.05em;
    }

    @media (max-width: 480px) {
        .login-card {
            padding: 28px 20px;
        }
        .login-title {
            font-size: 1.6rem;
        }
    }
</style>
@endsection

@section('content')
<div class="login-wrapper">
    <div class="login-container">
        {{-- ── Branding ──────────────────────────────────────── --}}
        <div class="login-brand">
            <div class="login-logo">CC</div>
            <h1 class="login-title">Cloud<span class="text-accent">Computing</span></h1>
            <p class="login-subtitle">Final Project Dashboard — Sign in to continue</p>
        </div>

        {{-- ── Login Card ────────────────────────────────────── --}}
        <div class="login-card">
            {{-- Error Messages --}}
            @if ($errors->any())
                <div class="alert-error" id="login-error-alert">
                    <svg width="16" height="16" viewBox="0 0 16 16" fill="none">
                        <circle cx="8" cy="8" r="7" stroke="currentColor" stroke-width="1.5"/>
                        <path d="M8 4.5v4M8 10.5v.5" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/>
                    </svg>
                    <span>{{ $errors->first() }}</span>
                </div>
            @endif

            <form method="POST" action="{{ route('login') }}" id="login-form">
                @csrf

                {{-- Email Field --}}
                <div class="form-group">
                    <label for="email" class="form-label">Email Address</label>
                    <input
                        type="email"
                        id="email"
                        name="email"
                        class="form-input {{ $errors->has('email') ? 'is-invalid' : '' }}"
                        value="{{ old('email') }}"
                        placeholder="admin@cloud.com"
                        required
                        autofocus
                    >
                </div>

                {{-- Password Field --}}
                <div class="form-group">
                    <label for="password" class="form-label">Password</label>
                    <input
                        type="password"
                        id="password"
                        name="password"
                        class="form-input"
                        placeholder="••••••••"
                        required
                    >
                </div>

                {{-- Remember Me --}}
                <div class="form-check">
                    <input type="checkbox" id="remember" name="remember" class="form-check-input">
                    <label for="remember" class="form-check-label">Remember me</label>
                </div>

                {{-- Submit --}}
                <button type="submit" class="btn-login" id="btn-login">
                    Sign In →
                </button>
            </form>
        </div>

        {{-- ── Credentials Hint ──────────────────────────────── --}}
        <div class="login-hint">
            <p>Demo Credentials</p>
            <p><code>admin@cloud.com</code> / <code>password</code></p>
        </div>

        {{-- ── Footer ────────────────────────────────────────── --}}
        <div class="login-footer">
            Cloud Computing Final Project &copy; {{ date('Y') }}
        </div>
    </div>
</div>
@endsection
