@extends('layouts.app')

@section('title', 'Dashboard')

@section('styles')
<style>
    /* ═══════════════════════════════════════════════════════════════
       DASHBOARD STYLES — FWC26-inspired member showcase
       ═══════════════════════════════════════════════════════════════ */

    /* ── Hero Section ─────────────────────────────────────── */
    .dashboard-hero {
        text-align: center;
        margin-bottom: 64px;
        position: relative;
    }

    .hero-overline {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        font-size: 0.75rem;
        font-weight: 700;
        letter-spacing: 0.2em;
        text-transform: uppercase;
        color: var(--color-accent);
        margin-bottom: 16px;
        padding: 6px 16px;
        background: var(--color-accent-dim);
        border-radius: var(--radius-pill);
        border: 1px solid rgba(175, 234, 0, 0.1);
    }

    .hero-overline .dot {
        width: 6px;
        height: 6px;
        border-radius: 50%;
        background: var(--color-accent);
    }

    .hero-title {
        font-size: clamp(2.2rem, 5vw, 3.5rem);
        font-weight: 900;
        letter-spacing: -0.03em;
        line-height: 1.05;
        margin-bottom: 16px;
    }

    .hero-title .accent-line {
        display: block;
        color: var(--color-accent);
        font-style: italic;
    }

    .hero-description {
        font-size: 1.05rem;
        color: var(--color-text-muted);
        max-width: 600px;
        margin: 0 auto;
        font-weight: 400;
    }

    /* ── Section Label ────────────────────────────────────── */
    .section-label {
        display: flex;
        align-items: center;
        gap: 12px;
        margin-bottom: 32px;
    }

    .section-label .line {
        height: 1px;
        flex: 1;
        background: linear-gradient(90deg, var(--color-border), transparent);
    }

    .section-label .line:last-child {
        background: linear-gradient(270deg, var(--color-border), transparent);
    }

    .section-label span {
        font-size: 0.7rem;
        font-weight: 700;
        letter-spacing: 0.25em;
        text-transform: uppercase;
        color: var(--color-text-dim);
        white-space: nowrap;
    }

    /* ── Members Grid ─────────────────────────────────────── */
    .members-grid {
        display: flex;
        flex-wrap: wrap;
        justify-content: center;
        gap: 20px;
        margin-bottom: 48px;
    }

    /* ── Member Card ──────────────────────────────────────── */
    .member-card {
        flex: 1 1 340px;
        max-width: calc((100% - 40px) / 3);
        background: var(--color-bg-card);
        border: 1px solid var(--color-border);
        border-radius: var(--radius-xl);
        padding: 28px;
        position: relative;
        overflow: hidden;
        transition: var(--transition-base);
        animation: cardFadeIn 0.5s ease-out both;
    }

    .member-card:nth-child(1) { animation-delay: 0.05s; }
    .member-card:nth-child(2) { animation-delay: 0.10s; }
    .member-card:nth-child(3) { animation-delay: 0.15s; }
    .member-card:nth-child(4) { animation-delay: 0.20s; }
    .member-card:nth-child(5) { animation-delay: 0.25s; }

    @keyframes cardFadeIn {
        from {
            opacity: 0;
            transform: translateY(20px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .member-card:hover {
        border-color: var(--color-border-hover);
        transform: translateY(-4px);
        box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
    }

    /* Geometric corner accent */
    .member-card::before {
        content: '';
        position: absolute;
        top: 0;
        right: 0;
        width: 100px;
        height: 100px;
        background: linear-gradient(135deg, transparent 50%, rgba(175, 234, 0, 0.03) 50%);
        transition: var(--transition-base);
    }

    .member-card:hover::before {
        width: 140px;
        height: 140px;
        background: linear-gradient(135deg, transparent 50%, rgba(175, 234, 0, 0.06) 50%);
    }

    /* ── Card Header (Avatar + Info) ──────────────────────── */
    .card-header {
        display: flex;
        align-items: flex-start;
        gap: 16px;
        margin-bottom: 20px;
        position: relative;
        z-index: 1;
    }

    .member-avatar {
        width: 56px;
        height: 56px;
        border-radius: var(--radius-md);
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 800;
        font-size: 1.1rem;
        color: #000;
        flex-shrink: 0;
        position: relative;
        letter-spacing: 0.02em;
    }

    .member-avatar::after {
        content: '';
        position: absolute;
        inset: -3px;
        border-radius: calc(var(--radius-md) + 3px);
        border: 1px solid currentColor;
        opacity: 0.15;
    }

    .member-info {
        flex: 1;
        min-width: 0;
    }

    .member-name {
        font-size: 1.1rem;
        font-weight: 700;
        letter-spacing: -0.01em;
        line-height: 1.3;
        margin-bottom: 4px;
        word-wrap: break-word;
    }

    .member-role {
        font-size: 0.78rem;
        font-weight: 600;
        letter-spacing: 0.1em;
        text-transform: uppercase;
        padding: 3px 10px;
        border-radius: var(--radius-pill);
        display: inline-block;
    }

    /* ── Card Details ─────────────────────────────────────── */
    .card-details {
        position: relative;
        z-index: 1;
    }

    .detail-row {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 10px 0;
        border-top: 1px solid var(--color-border);
    }

    .detail-label {
        font-size: 0.75rem;
        font-weight: 600;
        letter-spacing: 0.12em;
        text-transform: uppercase;
        color: var(--color-text-dim);
    }

    .detail-value {
        font-size: 0.9rem;
        font-weight: 600;
        color: var(--color-text);
        font-variant-numeric: tabular-nums;
        letter-spacing: 0.03em;
    }

    .detail-value.nim {
        font-family: 'Courier New', monospace;
        color: var(--color-accent);
        font-weight: 700;
    }

    /* ── Member Number Badge ──────────────────────────────── */
    .member-number {
        position: absolute;
        bottom: 12px;
        right: 16px;
        font-size: 4rem;
        font-weight: 900;
        color: rgba(255, 255, 255, 0.03);
        line-height: 1;
        pointer-events: none;
        z-index: 0;
        transition: var(--transition-base);
    }

    .member-card:hover .member-number {
        color: rgba(175, 234, 0, 0.06);
        transform: scale(1.1);
    }

    /* ── Stats Bar ────────────────────────────────────────── */
    .stats-bar {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 16px;
        margin-bottom: 48px;
    }

    .stat-card {
        background: var(--color-bg-card);
        border: 1px solid var(--color-border);
        border-radius: var(--radius-lg);
        padding: 24px;
        text-align: center;
        transition: var(--transition-fast);
    }

    .stat-card:hover {
        border-color: var(--color-border-hover);
    }

    .stat-value {
        font-size: 2rem;
        font-weight: 900;
        color: var(--color-accent);
        line-height: 1;
        margin-bottom: 6px;
    }

    .stat-label {
        font-size: 0.7rem;
        font-weight: 600;
        letter-spacing: 0.15em;
        text-transform: uppercase;
        color: var(--color-text-dim);
    }

    /* ── Project Info Footer ──────────────────────────────── */
    .project-footer {
        text-align: center;
        padding: 32px 0;
        border-top: 1px solid var(--color-border);
        margin-top: 24px;
    }

    .project-footer p {
        font-size: 0.8rem;
        color: var(--color-text-dim);
        letter-spacing: 0.05em;
    }

    .project-footer .accent {
        color: var(--color-accent);
        font-weight: 700;
    }

    /* ── Responsive ───────────────────────────────────────── */
    @media (max-width: 768px) {
        .member-card {
            max-width: 100%;
            padding: 22px;
        }

        .stats-bar {
            grid-template-columns: 1fr;
            gap: 12px;
        }

        .hero-title {
            font-size: 2rem;
        }
    }

    @media (min-width: 769px) and (max-width: 1024px) {
        .member-card {
            max-width: calc((100% - 20px) / 2);
        }
    }
</style>
@endsection

@section('server-indicator')
{{-- ═══════ Server Indicator — Proves Load Balancer is Working ═══════ --}}
<div class="server-indicator-bar" id="server-indicator-bar">
    <div class="server-badge" id="server-badge" title="Current server instance handling this request">
        <span class="pulse-dot"></span>
        <span>Instance: {{ $serverIndicator }}</span>
    </div>
</div>
@endsection

@section('content')
{{-- ═══════ Navigation Bar ═══════ --}}
<nav class="navbar" id="main-navbar">
    <a href="{{ route('dashboard') }}" class="navbar-brand">
        <div class="brand-icon">CC</div>
        <div class="brand-text">Cloud<span>Computing</span></div>
    </a>
    <div class="navbar-actions">
        <span class="nav-user">{{ Auth::user()->name }}</span>
        <form action="{{ route('logout') }}" method="POST" style="display:inline;">
            @csrf
            <button type="submit" class="btn-logout" id="btn-logout">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/>
                    <polyline points="16 17 21 12 16 7"/>
                    <line x1="21" y1="12" x2="9" y2="12"/>
                </svg>
                Logout
            </button>
        </form>
    </div>
</nav>

{{-- ═══════ Main Dashboard Content ═══════ --}}
<main class="main-content" id="maincontent">

    {{-- ── Hero Section ──────────────────────────────────── --}}
    <div class="dashboard-hero">
        <div class="hero-overline">
            <span class="dot"></span>
            Cloud Computing Final Project
        </div>
        <h1 class="hero-title">
            Team Members
            <span class="accent-line">Dashboard</span>
        </h1>
        <p class="hero-description">
            Cloud infrastructure deployed across multiple instances with load balancing.
            Currently connected to server <strong class="text-accent">{{ $serverIndicator }}</strong>.
        </p>
    </div>

    {{-- ── Stats Bar ─────────────────────────────────────── --}}
    <div class="stats-bar">
        <div class="stat-card">
            <div class="stat-value">{{ $members->count() }}</div>
            <div class="stat-label">Team Members</div>
        </div>
        <div class="stat-card">
            <div class="stat-value" style="color: var(--color-info);">{{ $serverIndicator }}</div>
            <div class="stat-label">Active Server</div>
        </div>
        <div class="stat-card">
            <div class="stat-value">✓</div>
            <div class="stat-label">Load Balanced</div>
        </div>
    </div>

    {{-- ── Section Divider ───────────────────────────────── --}}
    <div class="section-label">
        <div class="line"></div>
        <span>Group Members — Data from MySQL</span>
        <div class="line"></div>
    </div>

    {{-- ── Members Grid ──────────────────────────────────── --}}
    <div class="members-grid" id="members-grid">
        @foreach ($members as $index => $member)
            <div class="member-card" id="member-card-{{ $member->id }}">
                <div class="card-header">
                    {{-- Avatar with dynamic color --}}
                    <div class="member-avatar" style="background-color: {{ $member->avatar_color }}; color: #000;">
                        {{ $member->initials }}
                    </div>
                    <div class="member-info">
                        <div class="member-name">{{ $member->name }}</div>
                        @if ($member->role)
                            <span class="member-role" style="background: {{ $member->avatar_color }}20; color: {{ $member->avatar_color }}; border: 1px solid {{ $member->avatar_color }}30;">
                                {{ $member->role }}
                            </span>
                        @endif
                    </div>
                </div>

                <div class="card-details">
                    <div class="detail-row">
                        <span class="detail-label">NIM</span>
                        <span class="detail-value nim">{{ $member->nim }}</span>
                    </div>
                    <div class="detail-row">
                        <span class="detail-label">Member</span>
                        <span class="detail-value">#{{ $index + 1 }} of {{ $members->count() }}</span>
                    </div>
                </div>

                {{-- Background number decoration --}}
                <div class="member-number">{{ str_pad($index + 1, 2, '0', STR_PAD_LEFT) }}</div>
            </div>
        @endforeach
    </div>

    {{-- ── Project Footer ────────────────────────────────── --}}
    <div class="project-footer">
        <p>Cloud Computing Final Project &copy; {{ date('Y') }} — <span class="accent">Telkom University</span></p>
        <p style="margin-top: 4px;">Server Instance: <span class="accent">{{ $serverIndicator }}</span> &middot; Laravel {{ app()->version() }}</p>
    </div>
</main>
@endsection
