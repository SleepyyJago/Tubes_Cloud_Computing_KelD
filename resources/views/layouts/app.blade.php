<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Cloud Computing Final Project - Group Dashboard">
    <title>@yield('title', 'Cloud Computing') — CC Project</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">

    {{-- Google Fonts: Noto Sans (matching FWC26 design language) --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Noto+Sans:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">

    <style>
        /* ═══════════════════════════════════════════════════════════════
           CSS DESIGN SYSTEM — Inspired by Toronto FWC26
           Colors: Deep black + neon green (#afea00) accent
           Typography: Noto Sans, bold condensed headings
           ═══════════════════════════════════════════════════════════════ */

        :root {
            /* ── Core Palette ─────────────────────────────────── */
            --color-bg:         #0a0a0a;
            --color-bg-surface: #111111;
            --color-bg-card:    #161616;
            --color-bg-elevated:#1a1a1a;
            --color-border:     #2a2a2a;
            --color-border-hover:#3a3a3a;

            /* ── Accent (Neon Green — FWC26 signature) ────────── */
            --color-accent:     #afea00;
            --color-accent-dim: rgba(175, 234, 0, 0.15);
            --color-accent-glow:rgba(175, 234, 0, 0.30);
            --color-accent-dark:#8bc100;

            /* ── Text ─────────────────────────────────────────── */
            --color-text:       #ffffff;
            --color-text-muted: #888888;
            --color-text-dim:   #555555;

            /* ── Status Colors ────────────────────────────────── */
            --color-danger:     #ff4757;
            --color-info:       #00d4ff;

            /* ── Typography ───────────────────────────────────── */
            --font-primary:     'Noto Sans', 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;

            /* ── Spacing ──────────────────────────────────────── */
            --radius-sm:    8px;
            --radius-md:    12px;
            --radius-lg:    16px;
            --radius-xl:    24px;
            --radius-pill:  9999px;

            /* ── Transitions ──────────────────────────────────── */
            --transition-fast: 150ms ease;
            --transition-base: 250ms ease;
            --transition-slow: 400ms cubic-bezier(0.6, 0, 0.5, 1);
        }

        /* ── Reset & Base ──────────────────────────────────────── */
        *, *::before, *::after {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        html {
            font-size: 16px;
            scroll-behavior: smooth;
            -webkit-font-smoothing: antialiased;
            -moz-osx-font-smoothing: grayscale;
        }

        body {
            font-family: var(--font-primary);
            background-color: var(--color-bg);
            color: var(--color-text);
            line-height: 1.6;
            min-height: 100vh;
            overflow-x: hidden;
        }

        /* ── Animated Background Pattern ───────────────────────── */
        body::before {
            content: '';
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background:
                radial-gradient(ellipse 600px 600px at 20% 20%, rgba(175, 234, 0, 0.04), transparent),
                radial-gradient(ellipse 800px 800px at 80% 80%, rgba(0, 212, 255, 0.03), transparent),
                radial-gradient(ellipse 400px 400px at 50% 50%, rgba(175, 234, 0, 0.02), transparent);
            pointer-events: none;
            z-index: 0;
        }

        /* ── Geometric Grid Overlay ────────────────────────────── */
        body::after {
            content: '';
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-image:
                linear-gradient(rgba(175, 234, 0, 0.03) 1px, transparent 1px),
                linear-gradient(90deg, rgba(175, 234, 0, 0.03) 1px, transparent 1px);
            background-size: 60px 60px;
            pointer-events: none;
            z-index: 0;
        }

        /* ── Server Indicator Badge ────────────────────────────── */
        .server-indicator-bar {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            z-index: 1000;
            display: flex;
            justify-content: center;
            padding: 12px 24px;
            pointer-events: none;
        }

        .server-badge {
            pointer-events: auto;
            display: inline-flex;
            align-items: center;
            gap: 10px;
            background: rgba(0, 0, 0, 0.85);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border: 1px solid var(--color-accent);
            border-radius: var(--radius-pill);
            padding: 8px 20px;
            font-size: 0.8rem;
            font-weight: 700;
            letter-spacing: 0.12em;
            text-transform: uppercase;
            color: var(--color-accent);
            box-shadow:
                0 0 20px rgba(175, 234, 0, 0.15),
                0 0 60px rgba(175, 234, 0, 0.05),
                inset 0 0 20px rgba(175, 234, 0, 0.05);
            animation: badgePulse 3s ease-in-out infinite;
        }

        .server-badge .pulse-dot {
            width: 8px;
            height: 8px;
            border-radius: 50%;
            background: var(--color-accent);
            box-shadow: 0 0 8px var(--color-accent);
            animation: dotPulse 2s ease-in-out infinite;
        }

        @keyframes badgePulse {
            0%, 100% { box-shadow: 0 0 20px rgba(175, 234, 0, 0.15), 0 0 60px rgba(175, 234, 0, 0.05); }
            50%      { box-shadow: 0 0 30px rgba(175, 234, 0, 0.25), 0 0 80px rgba(175, 234, 0, 0.1); }
        }

        @keyframes dotPulse {
            0%, 100% { opacity: 1; transform: scale(1); }
            50%      { opacity: 0.5; transform: scale(1.4); }
        }

        /* ── Navbar ────────────────────────────────────────────── */
        .navbar {
            position: fixed;
            top: 50px;
            left: 16px;
            right: 16px;
            z-index: 900;
            height: 64px;
            background: rgba(0, 0, 0, 0.88);
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
            border-radius: var(--radius-pill);
            border: 1px solid var(--color-border);
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 28px;
            transition: var(--transition-base);
        }

        .navbar:hover {
            border-color: var(--color-border-hover);
        }

        .navbar-brand {
            display: flex;
            align-items: center;
            gap: 12px;
            text-decoration: none;
            color: var(--color-text);
        }

        .brand-icon {
            width: 36px;
            height: 36px;
            background: var(--color-accent);
            border-radius: var(--radius-sm);
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 900;
            font-size: 0.85rem;
            color: #000;
            letter-spacing: 0.05em;
        }

        .brand-text {
            font-weight: 700;
            font-size: 1rem;
            letter-spacing: 0.05em;
            text-transform: uppercase;
        }

        .brand-text span {
            color: var(--color-accent);
        }

        .navbar-actions {
            display: flex;
            align-items: center;
            gap: 16px;
        }

        .nav-user {
            font-size: 0.85rem;
            color: var(--color-text-muted);
            font-weight: 500;
        }

        .btn-logout {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            background: transparent;
            border: 1px solid var(--color-border);
            color: var(--color-text);
            padding: 8px 18px;
            border-radius: var(--radius-pill);
            font-family: var(--font-primary);
            font-size: 0.8rem;
            font-weight: 600;
            letter-spacing: 0.08em;
            text-transform: uppercase;
            cursor: pointer;
            transition: var(--transition-fast);
            text-decoration: none;
        }

        .btn-logout:hover {
            background: var(--color-danger);
            border-color: var(--color-danger);
            color: #fff;
            box-shadow: 0 0 20px rgba(255, 71, 87, 0.3);
        }

        /* ── Main Content ──────────────────────────────────────── */
        .main-content {
            position: relative;
            z-index: 1;
            max-width: 1200px;
            margin: 0 auto;
            padding: 140px 24px 80px;
        }

        /* ── Utility Classes ───────────────────────────────────── */
        .text-accent { color: var(--color-accent); }
        .text-muted  { color: var(--color-text-muted); }

        /* ── Responsive ────────────────────────────────────────── */
        @media (max-width: 768px) {
            .navbar {
                left: 10px;
                right: 10px;
                padding: 0 16px;
                height: 56px;
                top: 44px;
            }

            .main-content {
                padding: 120px 16px 60px;
            }

            .nav-user {
                display: none;
            }
        }
    </style>
    @yield('styles')
</head>
<body>
    {{-- ═══════ Server Indicator Badge (Load Balancer Proof) ═══════ --}}
    @hasSection('server-indicator')
        @yield('server-indicator')
    @endif

    {{-- ═══════ Main Content ═══════ --}}
    @yield('content')

    @yield('scripts')
</body>
</html>
