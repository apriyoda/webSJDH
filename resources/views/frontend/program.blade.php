<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Program Sedekah Kami</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=DM+Sans:wght@400;500;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --green-deep: #0a5c2f;
            --green-primary: #0d6e38;
            --green-mid: #15803d;
            --green-light: #22c55e;
            --green-pale: #dcfce7;
            --gold-primary: #d4a017;
            --gold-light: #fbbf24;
            --gold-pale: #fef3c7;
        }

        * { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            font-family: 'Plus Jakarta Sans', 'DM Sans', sans-serif;
            background: #f0fdf4;
            min-height: 100vh;
            overflow-x: hidden;
        }

        /* ─── BREADCRUMB ─── */
        .breadcrumb-bar {
            background: linear-gradient(135deg, #064e24 0%, #0a5c2f 100%);
            border-bottom: 1px solid rgba(255,255,255,0.08);
        }

        .breadcrumb-inner {
            max-width: 1280px;
            margin: 0 auto;
            padding: 0.875rem 1.25rem;
            display: flex;
            align-items: center;
            gap: 0;
        }

        .breadcrumb-inner a,
        .breadcrumb-inner .bc-current {
            font-family: 'DM Sans', sans-serif;
            font-size: 0.82rem;
            font-weight: 500;
            text-decoration: none;
            transition: color 0.2s, background 0.2s;
        }

        .breadcrumb-inner a {
            color: rgba(255,255,255,0.6);
            padding: 0.25rem 0.5rem;
            border-radius: 6px;
        }

        .breadcrumb-inner a:hover {
            color: #ffffff;
            background: rgba(255,255,255,0.1);
        }

        .breadcrumb-inner a svg {
            width: 14px;
            height: 14px;
            vertical-align: -2px;
            margin-right: 4px;
        }

        .bc-sep {
            color: rgba(255,255,255,0.25);
            font-size: 0.75rem;
            margin: 0 0.15rem;
            user-select: none;
        }

        .bc-current {
            color: var(--gold-light);
            font-weight: 600;
            padding: 0.25rem 0.5rem;
        }

        /* ─── PATTERNED BACKGROUND SECTION ─── */
        .programs-section {
            position: relative;
            background: linear-gradient(160deg, #064e24 0%, #0a5c2f 30%, #0d6e38 60%, #0b5e30 100%);
            padding: 3.5rem 0 4rem;
            overflow: hidden;
        }

        @media (min-width: 768px) {
            .programs-section { padding: 5rem 0 6rem; }
        }

        .programs-section::before {
            content: '';
            position: absolute;
            inset: 0;
            background-image: url("data:image/svg+xml,%3Csvg width='48' height='48' viewBox='0 0 48 48' xmlns='http://www.w3.org/2000/svg'%3E%3Cpath d='M22.5 24h3M24 22.5v3' stroke='%23ffffff' stroke-width='1.2' stroke-linecap='round' opacity='0.12'/%3E%3C/svg%3E");
            background-size: 48px 48px;
            pointer-events: none;
            z-index: 0;
        }

        .programs-section::after {
            content: '';
            position: absolute;
            top: -20%;
            right: -10%;
            width: 60%;
            height: 80%;
            background: radial-gradient(ellipse, rgba(34, 197, 94, 0.08) 0%, transparent 70%);
            pointer-events: none;
            z-index: 0;
        }

        .programs-section > * {
            position: relative;
            z-index: 1;
        }

        /* ─── SECTION HEADER ─── */
        .section-header {
            text-align: center;
            margin-bottom: 2.5rem;
        }

        @media (min-width: 768px) {
            .section-header { margin-bottom: 3.5rem; }
        }

        .section-subtitle {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            padding: 0.4rem 1rem;
            background: rgba(255,255,255,0.08);
            border: 1px solid rgba(255,255,255,0.12);
            border-radius: 100px;
            color: rgba(255,255,255,0.7);
            font-size: 0.75rem;
            font-weight: 600;
            letter-spacing: 0.08em;
            text-transform: uppercase;
            margin-bottom: 1rem;
            backdrop-filter: blur(4px);
        }

        .section-subtitle svg {
            width: 14px;
            height: 14px;
            color: var(--gold-light);
        }

        .section-title {
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-size: 1.75rem;
            font-weight: 800;
            color: #ffffff;
            line-height: 1.2;
            margin-bottom: 0.75rem;
        }

        @media (min-width: 768px) {
            .section-title { font-size: 2.25rem; }
        }

        @media (min-width: 1024px) {
            .section-title { font-size: 2.75rem; }
        }

        .section-desc {
            color: rgba(255,255,255,0.55);
            font-size: 0.9rem;
            max-width: 480px;
            margin: 0 auto;
            line-height: 1.6;
        }

        .title-accent {
            display: block;
            width: 48px;
            height: 3px;
            background: linear-gradient(90deg, var(--gold-light), var(--gold-primary));
            border-radius: 4px;
            margin: 1rem auto 0;
        }

        /* ─── CARD GRID ─── */
        .programs-grid {
            display: grid;
            grid-template-columns: 1fr;
            gap: 1.25rem;
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 1rem;
        }

        @media (min-width: 640px) {
            .programs-grid {
                grid-template-columns: repeat(2, 1fr);
                gap: 1.5rem;
                padding: 0 1.5rem;
            }
        }

        @media (min-width: 1024px) {
            .programs-grid {
                grid-template-columns: repeat(3, 1fr);
                gap: 1.75rem;
                padding: 0 2rem;
            }
        }

        /* ─── PROGRAM CARD ─── */
        .program-card {
            background: #ffffff;
            border-radius: 1.25rem;
            overflow: hidden;
            transition: transform 0.35s cubic-bezier(0.22, 1, 0.36, 1), box-shadow 0.35s ease;
            box-shadow: 0 4px 24px rgba(0,0,0,0.08);
            display: flex;
            flex-direction: column;
        }

        .program-card:hover {
            transform: translateY(-6px);
            box-shadow: 0 20px 48px rgba(0,0,0,0.16);
        }

        .card-accent {
            height: 4px;
            background: linear-gradient(90deg, var(--green-mid), var(--green-light), var(--gold-light));
        }

        .card-body {
            padding: 1.5rem;
            display: flex;
            flex-direction: column;
            flex: 1;
        }

        @media (min-width: 768px) {
            .card-body { padding: 1.75rem; }
        }

        .card-badges {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 0.875rem;
        }

        .badge-active {
            display: inline-flex;
            align-items: center;
            gap: 0.35rem;
            padding: 0.3rem 0.75rem;
            background: var(--green-pale);
            color: var(--green-mid);
            border-radius: 100px;
            font-size: 0.7rem;
            font-weight: 700;
            letter-spacing: 0.02em;
        }

        .badge-active .dot {
            width: 6px;
            height: 6px;
            background: var(--green-light);
            border-radius: 50%;
            animation: pulse-dot 2s ease-in-out infinite;
        }

        @keyframes pulse-dot {
            0%, 100% { opacity: 1; transform: scale(1); }
            50% { opacity: 0.5; transform: scale(0.8); }
        }

        .badge-category {
            display: inline-flex;
            align-items: center;
            gap: 0.3rem;
            padding: 0.3rem 0.6rem;
            background: #fef9ee;
            color: #b8860b;
            border-radius: 100px;
            font-size: 0.65rem;
            font-weight: 600;
        }

        .card-title {
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-size: 1.125rem;
            font-weight: 700;
            color: #1a1a2e;
            line-height: 1.35;
            margin-bottom: 0.625rem;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
            min-height: 3rem;
            transition: color 0.25s;
        }

        .program-card:hover .card-title {
            color: var(--green-mid);
        }

        @media (min-width: 768px) {
            .card-title { font-size: 1.25rem; }
        }

        .card-desc {
            font-family: 'DM Sans', sans-serif;
            font-size: 0.85rem;
            color: #6b7280;
            line-height: 1.65;
            display: -webkit-box;
            -webkit-line-clamp: 3;
            -webkit-box-orient: vertical;
            overflow: hidden;
            margin-bottom: 1.25rem;
            flex: 1;
        }

        /* ─── PROGRESS SECTION ─── */
        .progress-container {
            background: linear-gradient(135deg, #f0fdf4 0%, #fefce8 100%);
            border-radius: 1rem;
            padding: 1.125rem;
            margin-bottom: 1.25rem;
            border: 1px solid rgba(34,197,94,0.1);
        }

        .progress-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 0.625rem;
        }

        .progress-label {
            font-size: 0.7rem;
            font-weight: 600;
            color: #6b7280;
            text-transform: uppercase;
            letter-spacing: 0.05em;
        }

        .progress-pct {
            font-size: 0.8rem;
            font-weight: 800;
            color: var(--green-mid);
        }

        .progress-track {
            width: 100%;
            height: 8px;
            background: #e5e7eb;
            border-radius: 100px;
            overflow: hidden;
            position: relative;
        }

        .progress-fill {
            height: 100%;
            background: linear-gradient(90deg, var(--green-mid), var(--green-light));
            border-radius: 100px;
            transition: width 1s cubic-bezier(0.22, 1, 0.36, 1);
            position: relative;
        }

        .progress-fill::after {
            content: '';
            position: absolute;
            inset: 0;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.35), transparent);
            animation: shimmer 2.5s ease-in-out infinite;
        }

        @keyframes shimmer {
            0% { transform: translateX(-100%); }
            100% { transform: translateX(200%); }
        }

        .amount-grid {
            display: grid;
            grid-template-columns: 1fr auto 1fr;
            align-items: center;
            gap: 0;
            margin-top: 0.875rem;
        }

        .amount-item.right { text-align: right; }

        .amount-label {
            font-size: 0.65rem;
            font-weight: 600;
            color: #9ca3af;
            text-transform: uppercase;
            letter-spacing: 0.04em;
            margin-bottom: 0.2rem;
        }

        .amount-value {
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-weight: 700;
            line-height: 1.2;
        }

        .amount-value.collected {
            font-size: 1rem;
            color: var(--green-mid);
        }

        @media (min-width: 768px) {
            .amount-value.collected { font-size: 1.1rem; }
        }

        .amount-value.target {
            font-size: 0.9rem;
            color: #4b5563;
        }

        .amount-divider {
            width: 1px;
            height: 36px;
            background: linear-gradient(to bottom, transparent, #d1d5db, transparent);
            margin: 0 0.75rem;
        }

        /* ─── CTA BUTTON ─── */
        .cta-btn {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
            width: 100%;
            padding: 0.9rem 1.5rem;
            background: linear-gradient(135deg, var(--gold-light) 0%, var(--gold-primary) 100%);
            color: #ffffff;
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-weight: 700;
            font-size: 0.9rem;
            border-radius: 0.875rem;
            text-decoration: none;
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
            border: none;
            cursor: pointer;
            text-shadow: 0 1px 2px rgba(0,0,0,0.15);
            box-shadow: 0 4px 12px rgba(212, 160, 23, 0.25);
        }

        .cta-btn:hover {
            background: linear-gradient(135deg, var(--gold-primary) 0%, #b8860b 100%);
            box-shadow: 0 6px 20px rgba(212, 160, 23, 0.4);
            transform: translateY(-1px);
        }

        .cta-btn:active {
            transform: translateY(0);
        }

        .cta-btn svg {
            width: 18px;
            height: 18px;
            transition: transform 0.25s;
        }

        .cta-btn:hover svg {
            transform: scale(1.15);
        }

        /* ─── FLOATING DECORATIONS ─── */
        .deco-circle {
            position: absolute;
            border-radius: 50%;
            pointer-events: none;
            z-index: 0;
        }

        .deco-circle.c1 {
            width: 300px;
            height: 300px;
            bottom: -100px;
            left: -80px;
            background: radial-gradient(circle, rgba(255,255,255,0.03) 0%, transparent 70%);
        }

        .deco-circle.c2 {
            width: 200px;
            height: 200px;
            top: -50px;
            right: -60px;
            background: radial-gradient(circle, rgba(251,191,36,0.06) 0%, transparent 70%);
        }

        /* ─── STAGGER ANIMATION ─── */
        .program-card {
            opacity: 0;
            transform: translateY(24px);
            animation: fadeUp 0.6s ease forwards;
        }

        .program-card:nth-child(1) { animation-delay: 0.1s; }
        .program-card:nth-child(2) { animation-delay: 0.2s; }
        .program-card:nth-child(3) { animation-delay: 0.3s; }
        .program-card:nth-child(4) { animation-delay: 0.4s; }
        .program-card:nth-child(5) { animation-delay: 0.5s; }
        .program-card:nth-child(6) { animation-delay: 0.6s; }

        @keyframes fadeUp {
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* ─── DARK MODE ─── */
        .dark body {
            background: #0f1a12;
        }

        .dark .breadcrumb-bar {
            background: linear-gradient(135deg, #022c14 0%, #053d1e 100%);
            border-bottom-color: rgba(255,255,255,0.05);
        }

        .dark .programs-section {
            background: linear-gradient(160deg, #022c14 0%, #053d1e 30%, #064e24 60%, #043a1c 100%);
        }

        .dark .program-card {
            background: #1a2332;
            box-shadow: 0 4px 24px rgba(0,0,0,0.3);
        }

        .dark .program-card:hover {
            box-shadow: 0 20px 48px rgba(0,0,0,0.45);
        }

        .dark .card-title {
            color: #f1f5f9;
        }

        .dark .program-card:hover .card-title {
            color: var(--green-light);
        }

        .dark .card-desc {
            color: #94a3b8;
        }

        .dark .progress-container {
            background: linear-gradient(135deg, rgba(34,197,94,0.08) 0%, rgba(234,179,8,0.06) 100%);
            border-color: rgba(34,197,94,0.15);
        }

        .dark .progress-track {
            background: #2d3748;
        }

        .dark .amount-label {
            color: #64748b;
        }

        .dark .amount-value.target {
            color: #94a3b8;
        }

        .dark .amount-divider {
            background: linear-gradient(to bottom, transparent, #374151, transparent);
        }

        .dark .badge-active {
            background: rgba(34,197,94,0.15);
            color: var(--green-light);
        }

        .dark .badge-category {
            background: rgba(234,179,8,0.12);
            color: var(--gold-light);
        }

        .dark .section-desc {
            color: rgba(255,255,255,0.45);
        }

        /* ─── SCROLLBAR ─── */
        ::-webkit-scrollbar { width: 6px; }
        ::-webkit-scrollbar-track { background: transparent; }
        ::-webkit-scrollbar-thumb { background: rgba(0,0,0,0.15); border-radius: 10px; }

        /* ─── DONORS INFO ─── */
        .donors-row {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            margin-bottom: 1rem;
        }

        .donors-avatars {
            display: flex;
        }

        .donor-avatar {
            width: 26px;
            height: 26px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 0.55rem;
            font-weight: 700;
            color: #fff;
            border: 2px solid #fff;
            margin-left: -6px;
        }

        .donor-avatar:first-child { margin-left: 0; }

        .dark .donor-avatar { border-color: #1a2332; }

        .donors-text {
            font-size: 0.72rem;
            color: #9ca3af;
            font-weight: 500;
        }

        .donors-text strong {
            color: #4b5563;
            font-weight: 700;
        }

        .dark .donors-text { color: #64748b; }
        .dark .donors-text strong { color: #94a3b8; }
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

    <!-- ====== BREADCRUMB ====== -->
    <nav class="breadcrumb-bar">
        <div class="breadcrumb-inner">
            <a href="{{ route('home') }}">
                <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-4 0a1 1 0 01-1-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 01-1 1h-2z"/></svg>
                Beranda
            </a>
            <span class="bc-sep">›</span>
            <span class="bc-current">Program</span>
        </div>
    </nav>

    <!-- ====== PROGRAMS SECTION ====== -->
    <section class="programs-section">
        <!-- Decorative circles -->
        <div class="deco-circle c1"></div>
        <div class="deco-circle c2"></div>

        <div style="max-width:1280px; margin:0 auto; padding:0 1rem;">

            <!-- Section Header -->
            <div class="section-header">
                <span class="section-subtitle">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/>
                    </svg>
                    Berbagi Kebaikan
                </span>
                <h2 class="section-title">Program Sedekah Kami</h2>
                <p class="section-desc">Salurkan donasi terbaik Anda untuk membantu sesama yang membutuhkan</p>
                <div class="title-accent"></div>
            </div>

            <!-- Programs Grid -->
            <div class="programs-grid">

                @foreach($programs as $program)

                @php
                    $progress = $program->target_amount > 0
                        ? ($program->collected_amount / $program->target_amount) * 100
                        : 0;
                @endphp

                <div class="program-card">
                    <div class="card-accent"></div>
                    <div class="card-body">
                        <div class="card-badges">
                            <span class="badge-active">
                                <span class="dot"></span>
                                Aktif
                            </span>
                            <span class="badge-category">
                                <svg width="12" height="12" fill="currentColor" viewBox="0 0 20 20">
                                    <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                                </svg>
                                Sedekah
                            </span>
                        </div>

                        <h3 class="card-title">{{ $program->title }}</h3>
                        <p class="card-desc">{{ Str::limit($program->description, 120) }}</p>

                        <div class="progress-container">
                            <div class="progress-header">
                                <span class="progress-label">Progress</span>
                                <span class="progress-pct">{{ number_format(min($progress, 100), 1) }}%</span>
                            </div>
                            <div class="progress-track">
                                <div class="progress-fill" style="width: {{ min($progress, 100) }}%"></div>
                            </div>
                            <div class="amount-grid">
                                <div class="amount-item">
                                    <p class="amount-label">Terkumpul</p>
                                    <p class="amount-value collected">Rp {{ number_format($program->collected_amount, 0, ',', '.') }}</p>
                                </div>
                                <div class="amount-divider"></div>
                                <div class="amount-item right">
                                    <p class="amount-label">Target</p>
                                    <p class="amount-value target">Rp {{ number_format($program->target_amount, 0, ',', '.') }}</p>
                                </div>
                            </div>
                        </div>

                        <a href="{{ route('program.show', $program->slug) }}" class="cta-btn">
                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                            Donasi Sekarang
                        </a>
                    </div>
                </div>

                @endforeach

            </div>

        </div>
    </section>

</body>
</html>