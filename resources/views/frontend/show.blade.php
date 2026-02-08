<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Program Donasi</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=DM+Sans:wght@400;500;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --green-deep: #064e24;
            --green-primary: #0d6e38;
            --green-mid: #15803d;
            --green-light: #22c55e;
            --green-pale: #dcfce7;
            --gold-primary: #d4a017;
            --gold-light: #fbbf24;
            --gold-pale: #fef3c7;
            --surface: #ffffff;
            --surface-2: #f8faf9;
            --text-primary: #111827;
            --text-secondary: #4b5563;
            --text-muted: #9ca3af;
            --border: #e5e7eb;
            --input-bg: #f9fafb;
            --input-border: #d1d5db;
            --input-focus: #15803d;
        }

        .dark {
            --surface: #1a2332;
            --surface-2: #1e2a3a;
            --text-primary: #f1f5f9;
            --text-secondary: #94a3b8;
            --text-muted: #64748b;
            --border: #2d3a4a;
            --input-bg: #1e2a3a;
            --input-border: #374151;
            --input-focus: #22c55e;
        }

        * { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            font-family: 'Plus Jakarta Sans', 'DM Sans', sans-serif;
            background: #f0fdf4;
            min-height: 100vh;
            overflow-x: hidden;
        }

        .dark body, .dark { background: #0f1723; }

        /* ─── HERO BANNER ─── */
        .hero-banner {
            position: relative;
            background: linear-gradient(160deg, #064e24 0%, #0a5c2f 30%, #0d6e38 60%, #0b5e30 100%);
            padding: 2.5rem 0 5rem;
            overflow: hidden;
        }

        @media (min-width: 768px) {
            .hero-banner { padding: 3.5rem 0 6.5rem; }
        }

        .hero-banner::before {
            content: '';
            position: absolute;
            inset: 0;
            background-image: url("data:image/svg+xml,%3Csvg width='48' height='48' viewBox='0 0 48 48' xmlns='http://www.w3.org/2000/svg'%3E%3Cpath d='M22.5 24h3M24 22.5v3' stroke='%23ffffff' stroke-width='1.2' stroke-linecap='round' opacity='0.12'/%3E%3C/svg%3E");
            background-size: 48px 48px;
            pointer-events: none;
            z-index: 0;
        }

        .hero-banner::after {
            content: '';
            position: absolute;
            top: -30%;
            right: -15%;
            width: 65%;
            height: 100%;
            background: radial-gradient(ellipse, rgba(251,191,36,0.06) 0%, transparent 70%);
            pointer-events: none;
            z-index: 0;
        }

        .hero-banner > * {
            position: relative;
            z-index: 1;
        }

        .hero-inner {
            max-width: 860px;
            margin: 0 auto;
            padding: 0 1.25rem;
        }

        /* Breadcrumb */
        .breadcrumb {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            margin-bottom: 1.5rem;
            flex-wrap: wrap;
        }

        .breadcrumb a {
            color: rgba(255,255,255,0.5);
            text-decoration: none;
            font-size: 0.8rem;
            font-weight: 500;
            transition: color 0.2s;
        }

        .breadcrumb a:hover { color: rgba(255,255,255,0.85); }

        .breadcrumb .sep {
            color: rgba(255,255,255,0.25);
            font-size: 0.7rem;
        }

        .breadcrumb .current {
            color: rgba(255,255,255,0.8);
            font-size: 0.8rem;
            font-weight: 600;
        }

        .hero-badge {
            display: inline-flex;
            align-items: center;
            gap: 0.4rem;
            padding: 0.35rem 0.85rem;
            background: rgba(34,197,94,0.15);
            border: 1px solid rgba(34,197,94,0.25);
            border-radius: 100px;
            color: #86efac;
            font-size: 0.7rem;
            font-weight: 700;
            letter-spacing: 0.03em;
            text-transform: uppercase;
            margin-bottom: 1rem;
        }

        .hero-badge .dot {
            width: 6px;
            height: 6px;
            background: #4ade80;
            border-radius: 50%;
            animation: pulse-dot 2s ease-in-out infinite;
        }

        @keyframes pulse-dot {
            0%, 100% { opacity: 1; transform: scale(1); }
            50% { opacity: 0.4; transform: scale(0.7); }
        }

        .hero-title {
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-size: 1.65rem;
            font-weight: 800;
            color: #ffffff;
            line-height: 1.25;
            margin-bottom: 0.75rem;
        }

        @media (min-width: 768px) {
            .hero-title { font-size: 2.25rem; }
        }

        .hero-desc {
            font-family: 'DM Sans', sans-serif;
            color: rgba(255,255,255,0.55);
            font-size: 0.9rem;
            line-height: 1.7;
            max-width: 640px;
        }

        @media (min-width: 768px) {
            .hero-desc { font-size: 1rem; }
        }

        /* ─── MAIN CONTENT ─── */
        .main-content {
            max-width: 860px;
            margin: -3rem auto 3rem;
            padding: 0 1.25rem;
            position: relative;
            z-index: 2;
        }

        @media (min-width: 768px) {
            .main-content { margin-top: -4rem; }
        }

        /* ─── PROGRESS CARD ─── */
        .progress-card {
            background: var(--surface);
            border-radius: 1.25rem;
            box-shadow: 0 8px 32px rgba(0,0,0,0.08);
            padding: 1.5rem;
            margin-bottom: 1.25rem;
            border: 1px solid var(--border);
        }

        @media (min-width: 768px) {
            .progress-card { padding: 2rem; }
        }

        .progress-stats {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 1rem;
            margin-bottom: 1.25rem;
        }

        @media (min-width: 640px) {
            .progress-stats { grid-template-columns: 1fr 1fr 1fr; }
        }

        .stat-box {
            background: var(--surface-2);
            border-radius: 0.875rem;
            padding: 1rem;
            text-align: center;
            border: 1px solid var(--border);
            transition: transform 0.2s, box-shadow 0.2s;
        }

        .stat-box:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(0,0,0,0.06);
        }

        .stat-icon {
            width: 36px;
            height: 36px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 0.5rem;
        }

        .stat-icon svg { width: 18px; height: 18px; }

        .stat-icon.green { background: rgba(34,197,94,0.12); color: var(--green-mid); }
        .stat-icon.gold { background: rgba(251,191,36,0.12); color: var(--gold-primary); }
        .stat-icon.blue { background: rgba(59,130,246,0.12); color: #3b82f6; }

        .dark .stat-icon.green { background: rgba(34,197,94,0.15); color: var(--green-light); }
        .dark .stat-icon.gold { background: rgba(251,191,36,0.15); color: var(--gold-light); }
        .dark .stat-icon.blue { background: rgba(59,130,246,0.15); color: #60a5fa; }

        .stat-value {
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-size: 1.1rem;
            font-weight: 800;
            color: var(--text-primary);
            line-height: 1.2;
            margin-bottom: 0.15rem;
        }

        @media (min-width: 768px) {
            .stat-value { font-size: 1.25rem; }
        }

        .stat-label {
            font-size: 0.68rem;
            font-weight: 600;
            color: var(--text-muted);
            text-transform: uppercase;
            letter-spacing: 0.04em;
        }

        /* Progress bar */
        .progress-bar-wrap { margin-top: 0.25rem; }

        .progress-bar-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 0.5rem;
        }

        .progress-bar-label {
            font-size: 0.75rem;
            font-weight: 600;
            color: var(--text-muted);
            text-transform: uppercase;
            letter-spacing: 0.05em;
        }

        .progress-bar-pct {
            font-size: 0.85rem;
            font-weight: 800;
            color: var(--green-mid);
        }

        .dark .progress-bar-pct { color: var(--green-light); }

        .progress-track {
            width: 100%;
            height: 10px;
            background: var(--surface-2);
            border-radius: 100px;
            overflow: hidden;
            position: relative;
            border: 1px solid var(--border);
        }

        .progress-fill {
            height: 100%;
            background: linear-gradient(90deg, var(--green-mid), var(--green-light));
            border-radius: 100px;
            transition: width 1.2s cubic-bezier(0.22, 1, 0.36, 1);
            position: relative;
        }

        .progress-fill::after {
            content: '';
            position: absolute;
            inset: 0;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.3), transparent);
            animation: shimmer 2.5s ease-in-out infinite;
        }

        @keyframes shimmer {
            0% { transform: translateX(-100%); }
            100% { transform: translateX(200%); }
        }

        /* ─── FORM CARD ─── */
        .form-card {
            background: var(--surface);
            border-radius: 1.25rem;
            box-shadow: 0 8px 32px rgba(0,0,0,0.08);
            overflow: hidden;
            border: 1px solid var(--border);
        }

        .form-header {
            background: linear-gradient(135deg, rgba(34,197,94,0.06) 0%, rgba(251,191,36,0.04) 100%);
            padding: 1.25rem 1.5rem;
            border-bottom: 1px solid var(--border);
            display: flex;
            align-items: center;
            gap: 0.75rem;
        }

        .dark .form-header {
            background: linear-gradient(135deg, rgba(34,197,94,0.08) 0%, rgba(251,191,36,0.05) 100%);
        }

        @media (min-width: 768px) {
            .form-header { padding: 1.5rem 2rem; }
        }

        .form-header-icon {
            width: 40px;
            height: 40px;
            border-radius: 12px;
            background: linear-gradient(135deg, var(--green-mid), var(--green-light));
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        .form-header-icon svg {
            width: 20px;
            height: 20px;
            color: #ffffff;
        }

        .form-header-text h3 {
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-size: 1.15rem;
            font-weight: 700;
            color: var(--text-primary);
            margin-bottom: 0.1rem;
        }

        .form-header-text p {
            font-size: 0.78rem;
            color: var(--text-muted);
            font-weight: 500;
        }

        .form-body {
            padding: 1.5rem;
        }

        @media (min-width: 768px) {
            .form-body { padding: 2rem; }
        }

        /* Quick amount pills */
        .quick-amounts {
            display: flex;
            flex-wrap: wrap;
            gap: 0.5rem;
            margin-bottom: 1.5rem;
        }

        .quick-amounts label {
            font-size: 0.75rem;
            font-weight: 600;
            color: var(--text-muted);
            text-transform: uppercase;
            letter-spacing: 0.04em;
            width: 100%;
            margin-bottom: 0.25rem;
        }

        .pill-btn {
            padding: 0.5rem 1rem;
            border-radius: 100px;
            border: 1.5px solid var(--input-border);
            background: var(--surface-2);
            color: var(--text-secondary);
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-size: 0.8rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.2s;
        }

        .pill-btn:hover {
            border-color: var(--green-mid);
            color: var(--green-mid);
            background: rgba(34,197,94,0.06);
        }

        .pill-btn.active {
            border-color: var(--green-mid);
            background: var(--green-mid);
            color: #ffffff;
        }

        .dark .pill-btn.active {
            background: var(--green-light);
            border-color: var(--green-light);
            color: #064e24;
        }

        /* Form field */
        .form-group {
            margin-bottom: 1.25rem;
        }

        .form-label {
            display: flex;
            align-items: center;
            gap: 0.35rem;
            font-size: 0.8rem;
            font-weight: 600;
            color: var(--text-secondary);
            margin-bottom: 0.45rem;
        }

        .form-label .req {
            color: #ef4444;
            font-weight: 700;
        }

        .form-label svg {
            width: 14px;
            height: 14px;
            color: var(--text-muted);
        }

        .form-input {
            width: 100%;
            padding: 0.8rem 1rem;
            background: var(--input-bg);
            border: 1.5px solid var(--input-border);
            border-radius: 0.75rem;
            font-family: 'DM Sans', sans-serif;
            font-size: 16px;
            color: var(--text-primary);
            transition: border-color 0.25s, box-shadow 0.25s;
            outline: none;
        }

        .form-input::placeholder {
            color: var(--text-muted);
            font-size: 0.85rem;
        }

        .form-input:focus {
            border-color: var(--input-focus);
            box-shadow: 0 0 0 3px rgba(21,128,61,0.1);
        }

        .dark .form-input:focus {
            box-shadow: 0 0 0 3px rgba(34,197,94,0.15);
        }

        textarea.form-input {
            resize: vertical;
            min-height: 90px;
        }

        /* Amount input wrapper */
        .amount-input-wrap {
            position: relative;
        }

        .amount-prefix {
            position: absolute;
            left: 1rem;
            top: 50%;
            transform: translateY(-50%);
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-size: 0.85rem;
            font-weight: 700;
            color: var(--text-muted);
            pointer-events: none;
        }

        .amount-input-wrap .form-input {
            padding-left: 2.5rem;
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-weight: 700;
            font-size: 16px;
        }

        /* Two-col row */
        .form-row {
            display: grid;
            grid-template-columns: 1fr;
            gap: 0;
        }

        @media (min-width: 640px) {
            .form-row {
                grid-template-columns: 1fr 1fr;
                gap: 1rem;
            }
        }

        /* Submit button */
        .submit-btn {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.6rem;
            width: 100%;
            padding: 1rem 2rem;
            background: linear-gradient(135deg, var(--gold-light) 0%, var(--gold-primary) 100%);
            color: #ffffff;
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-weight: 700;
            font-size: 1rem;
            border-radius: 0.875rem;
            border: none;
            cursor: pointer;
            transition: all 0.3s;
            text-shadow: 0 1px 2px rgba(0,0,0,0.15);
            box-shadow: 0 4px 16px rgba(212,160,23,0.3);
            margin-top: 0.5rem;
        }

        .submit-btn:hover {
            background: linear-gradient(135deg, var(--gold-primary) 0%, #b8860b 100%);
            box-shadow: 0 8px 24px rgba(212,160,23,0.4);
            transform: translateY(-2px);
        }

        .submit-btn:active {
            transform: translateY(0);
        }

        .submit-btn svg {
            width: 20px;
            height: 20px;
            transition: transform 0.25s;
        }

        .submit-btn:hover svg {
            transform: scale(1.1) rotate(-5deg);
        }

        /* Trust badges */
        .trust-row {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 1.25rem;
            margin-top: 1.25rem;
            flex-wrap: wrap;
        }

        .trust-item {
            display: flex;
            align-items: center;
            gap: 0.35rem;
            font-size: 0.7rem;
            font-weight: 500;
            color: var(--text-muted);
        }

        .trust-item svg {
            width: 14px;
            height: 14px;
            color: var(--green-mid);
        }

        .dark .trust-item svg { color: var(--green-light); }

        /* ─── ANIMATIONS ─── */
        .fade-up {
            opacity: 0;
            transform: translateY(20px);
            animation: fadeUp 0.6s ease forwards;
        }

        .fade-up.d1 { animation-delay: 0.1s; }
        .fade-up.d2 { animation-delay: 0.2s; }
        .fade-up.d3 { animation-delay: 0.3s; }

        @keyframes fadeUp {
            to { opacity: 1; transform: translateY(0); }
        }

        /* ─── SCROLLBAR ─── */
        ::-webkit-scrollbar { width: 6px; }
        ::-webkit-scrollbar-track { background: transparent; }
        ::-webkit-scrollbar-thumb { background: rgba(0,0,0,0.12); border-radius: 10px; }

        /* ─── DECORATIVE ─── */
        .deco-circle {
            position: absolute;
            border-radius: 50%;
            pointer-events: none;
            z-index: 0;
        }
        .deco-circle.c1 {
            width: 280px; height: 280px;
            bottom: -80px; left: -60px;
            background: radial-gradient(circle, rgba(255,255,255,0.03) 0%, transparent 70%);
        }
        .deco-circle.c2 {
            width: 200px; height: 200px;
            top: -40px; right: -50px;
            background: radial-gradient(circle, rgba(251,191,36,0.05) 0%, transparent 70%);
        }
    </style>
</head>
<body>
    <script>
        if (window.matchMedia && window.matchMedia('(prefers-color-scheme: dark)').matches) {
            document.documentElement.classList.add('dark');
        }
        window.matchMedia('(prefers-color-scheme: dark)').addEventListener('change', function(event) {
            if (event.matches) {
                document.documentElement.classList.add('dark');
            } else {
                document.documentElement.classList.remove('dark');
            }
        });
    </script>

    <!-- ====== HERO BANNER ====== -->
    <div class="hero-banner">
        <div class="deco-circle c1"></div>
        <div class="deco-circle c2"></div>
        <div class="hero-inner">
          <!-- Breadcrumb -->
<nav class="breadcrumb">
    <a href="{{ route('home') }}">Beranda</a>
    <span class="sep">›</span>
    <a href="{{ route('program') }}">Program</a>
    <span class="sep">›</span>
    <span class="current">Detail</span>
</nav>

            <span class="hero-badge">
                <span class="dot"></span>
                Sedekah Aktif
            </span>

            <h1 class="hero-title">{{ $program->title }}</h1>
            <p class="hero-desc">{{ $program->description }}</p>
        </div>
    </div>

    <!-- ====== MAIN CONTENT ====== -->
    <div class="main-content">

        @php
            $progress = $program->target_amount > 0
                ? ($program->collected_amount / $program->target_amount) * 100
                : 0;
        @endphp

        <!-- Progress Card -->
        <div class="progress-card fade-up d1">
            <div class="progress-stats">
                <div class="stat-box">
                    <div class="stat-icon green">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    </div>
                    <p class="stat-value" style="color:var(--green-mid);">Rp {{ number_format($program->collected_amount, 0, ',', '.') }}</p>
                    <p class="stat-label">Terkumpul</p>
                </div>
                <div class="stat-box">
                    <div class="stat-icon gold">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    </div>
                    <p class="stat-value">Rp {{ number_format($program->target_amount, 0, ',', '.') }}</p>
                    <p class="stat-label">Target</p>
                </div>
                <div class="stat-box" style="grid-column: 1 / -1;">
                    <div class="stat-icon blue">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"/></svg>
                    </div>
                    <p class="stat-value" style="color:var(--green-mid);">{{ number_format(min($progress, 100), 1) }}%</p>
                    <p class="stat-label">Tercapai</p>
                </div>
            </div>

            <div class="progress-bar-wrap">
                <div class="progress-bar-header">
                    <span class="progress-bar-label">Progress Donasi</span>
                    <span class="progress-bar-pct">{{ number_format(min($progress, 100), 1) }}%</span>
                </div>
                <div class="progress-track">
                    <div class="progress-fill" style="width: {{ min($progress, 100) }}%"></div>
                </div>
            </div>
        </div>

        <!-- Donation Form Card -->
        <div class="form-card fade-up d2">
            <div class="form-header">
                <div class="form-header-icon">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/>
                    </svg>
                </div>
                <div class="form-header-text">
                    <h3>Form Donasi</h3>
                    <p>Isi data di bawah untuk menyalurkan donasi Anda</p>
                </div>
            </div>

            <div class="form-body">
                <form action="{{ route('donation.store', $program->id) }}" method="POST">
                    @csrf

                    <!-- Name & Email row -->
                    <div class="form-row">
                        <div class="form-group">
                            <label class="form-label">
                                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                                Nama <span class="req">*</span>
                            </label>
                            <input type="text" name="donor_name" class="form-input" placeholder="Masukkan nama lengkap" required>
                        </div>

                        <div class="form-group">
                            <label class="form-label">
                                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                                Email
                            </label>
                            <input type="email" name="email" class="form-input" placeholder="contoh@email.com">
                        </div>
                    </div>

                  

                    <!-- Amount input -->
                    <div class="form-group">
                        <label class="form-label">
                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            Nominal Donasi <span class="req">*</span>
                        </label>
                        <div class="amount-input-wrap">
                            <span class="amount-prefix">Rp</span>
                            <input type="number" name="amount" id="amountInput" class="form-input" placeholder="0" required min="1000">
                        </div>
                    </div>

                    <!-- Message -->
                    <div class="form-group">
                        <label class="form-label">
                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"/></svg>
                            Pesan / Do'a
                        </label>
                        <textarea name="message" class="form-input" placeholder="Tulis pesan atau do'a untuk penerima manfaat..."></textarea>
                    </div>

                    <!-- Submit -->
                    <button type="submit" class="submit-btn">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/>
                        </svg>
                        Donasi Sekarang
                    </button>

                    <!-- Trust badges -->
                    <div class="trust-row">
                        <span class="trust-item">
                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                            Aman & Terpercaya
                        </span>
                        <span class="trust-item">
                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
                            Data Terenkripsi
                        </span>
                        <span class="trust-item">
                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/></svg>
                            Laporan Transparan
                        </span>
                    </div>
                </form>
            </div>
        </div>

    </div>

    <script>
        // Quick amount pill selection
        document.querySelectorAll('.pill-btn').forEach(function(btn) {
            btn.addEventListener('click', function() {
                document.querySelectorAll('.pill-btn').forEach(function(b) {
                    b.classList.remove('active');
                });
                btn.classList.add('active');
                document.getElementById('amountInput').value = btn.getAttribute('data-amount');
                document.getElementById('amountInput').focus();
            });
        });

        // Sync manual input with pills
        var amountInput = document.getElementById('amountInput');
        if (amountInput) {
            amountInput.addEventListener('input', function() {
                var val = this.value;
                document.querySelectorAll('.pill-btn').forEach(function(b) {
                    if (b.getAttribute('data-amount') === val) {
                        b.classList.add('active');
                    } else {
                        b.classList.remove('active');
                    }
                });
            });
        }
    </script>
</body>
</html>