<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SAJADAH — Tebar Kebaikan</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Playfair+Display:wght@700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <style>
        :root {
            --primary: #15803d;
            --primary-light: #22c55e;
            --primary-dark: #166534;
            --accent: #f59e0b;
            --bg-main: #f8faf8;
            --bg-card: #ffffff;
            --text-heading: #1a2e1a;
            --text-body: #4a5e4a;
            --text-muted: #7a8f7a;
            --border-light: #e2ebe2;
            --gradient-hero: linear-gradient(135deg, #15803d 0%, #166534 40%, #1e3a2f 100%);
            --shadow-card: 0 4px 24px rgba(21, 128, 61, 0.08);
            --shadow-card-hover: 0 12px 40px rgba(21, 128, 61, 0.15);
            --shadow-btn: 0 4px 16px rgba(21, 128, 61, 0.3);
        }

        .dark {
            --primary: #4ade80;
            --primary-light: #86efac;
            --primary-dark: #22c55e;
            --accent: #fbbf24;
            --bg-main: #0f1a0f;
            --bg-card: #1a2e1a;
            --text-heading: #e8f5e8;
            --text-body: #b0c8b0;
            --text-muted: #7a9a7a;
            --border-light: #2a4a2a;
            --gradient-hero: linear-gradient(135deg, #0a1f0a 0%, #112211 40%, #0d1a0d 100%);
            --shadow-card: 0 4px 24px rgba(0, 0, 0, 0.3);
            --shadow-card-hover: 0 12px 40px rgba(74, 222, 128, 0.1);
            --shadow-btn: 0 4px 16px rgba(74, 222, 128, 0.25);
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: var(--bg-main);
            color: var(--text-body);
            overflow-x: hidden;
            -webkit-font-smoothing: antialiased;
        }

        /* ── Hero Section ── */
        .hero {
            background: var(--gradient-hero);
            position: relative;
            padding: 5rem 1.5rem 6rem;
            overflow: hidden;
        }

        .hero::before {
            content: '';
            position: absolute;
            top: -50%;
            right: -30%;
            width: 600px;
            height: 600px;
            background: radial-gradient(circle, rgba(74, 222, 128, 0.12) 0%, transparent 70%);
            border-radius: 50%;
            pointer-events: none;
        }

        .hero::after {
            content: '';
            position: absolute;
            bottom: -40%;
            left: -20%;
            width: 500px;
            height: 500px;
            background: radial-gradient(circle, rgba(245, 158, 11, 0.08) 0%, transparent 70%);
            border-radius: 50%;
            pointer-events: none;
        }

        .hero-pattern {
            position: absolute;
            inset: 0;
            opacity: 0.04;
            background-image: url("data:image/svg+xml,%3Csvg width='60' height='60' viewBox='0 0 60 60' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='none' fill-rule='evenodd'%3E%3Cg fill='%23ffffff' fill-opacity='1'%3E%3Cpath d='M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E");
            pointer-events: none;
        }

        .hero-wave {
            position: absolute;
            bottom: -2px;
            left: 0;
            width: 100%;
            line-height: 0;
        }

        .hero-wave svg {
            display: block;
            width: 100%;
            height: 60px;
        }

        .hero-content {
            position: relative;
            z-index: 2;
            max-width: 700px;
            margin: 0 auto;
            text-align: center;
        }

        .hero-badge {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(8px);
            -webkit-backdrop-filter: blur(8px);
            border: 1px solid rgba(255, 255, 255, 0.15);
            color: #bbf7d0;
            font-size: 0.8rem;
            font-weight: 600;
            letter-spacing: 0.06em;
            text-transform: uppercase;
            padding: 0.5rem 1.2rem;
            border-radius: 100px;
            margin-bottom: 1.75rem;
            animation: fadeSlideDown 0.6s ease-out both;
        }

        .hero-badge i {
            font-size: 0.65rem;
            animation: pulse-dot 2s ease-in-out infinite;
        }

        .hero-title {
            font-family: 'Playfair Display', serif;
            font-size: clamp(2rem, 6vw, 3.25rem);
            font-weight: 800;
            color: #ffffff;
            line-height: 1.15;
            margin-bottom: 1.25rem;
            animation: fadeSlideDown 0.6s ease-out 0.1s both;
        }

        .hero-title span {
            color: var(--accent);
            position: relative;
        }

        .hero-desc {
            font-size: clamp(0.95rem, 2.5vw, 1.1rem);
            color: rgba(255, 255, 255, 0.75);
            line-height: 1.7;
            max-width: 540px;
            margin: 0 auto 2.25rem;
            animation: fadeSlideDown 0.6s ease-out 0.2s both;
        }

        .hero-actions {
            display: flex;
            flex-wrap: wrap;
            gap: 0.875rem;
            justify-content: center;
            animation: fadeSlideDown 0.6s ease-out 0.3s both;
        }

        .btn-primary {
            display: inline-flex;
            align-items: center;
            gap: 0.6rem;
            background: var(--accent);
            color: #1a1a1a;
            font-weight: 700;
            font-size: 0.95rem;
            padding: 0.875rem 2rem;
            border-radius: 14px;
            text-decoration: none;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            box-shadow: 0 4px 20px rgba(245, 158, 11, 0.35);
            border: none;
            cursor: pointer;
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 30px rgba(245, 158, 11, 0.45);
            background: #fbbf24;
        }

        .btn-primary:active {
            transform: translateY(0);
        }

        .btn-secondary {
            display: inline-flex;
            align-items: center;
            gap: 0.6rem;
            background: rgba(255, 255, 255, 0.08);
            backdrop-filter: blur(8px);
            -webkit-backdrop-filter: blur(8px);
            border: 1.5px solid rgba(255, 255, 255, 0.2);
            color: #ffffff;
            font-weight: 600;
            font-size: 0.95rem;
            padding: 0.875rem 2rem;
            border-radius: 14px;
            text-decoration: none;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            cursor: pointer;
        }

        .btn-secondary:hover {
            background: rgba(255, 255, 255, 0.15);
            border-color: rgba(255, 255, 255, 0.35);
            transform: translateY(-2px);
        }

        .hero-stats {
            display: flex;
            justify-content: center;
            gap: 2.5rem;
            margin-top: 3rem;
            animation: fadeSlideDown 0.6s ease-out 0.45s both;
        }

        .stat-item {
            text-align: center;
        }

        .stat-number {
            font-family: 'Playfair Display', serif;
            font-size: 1.6rem;
            font-weight: 800;
            color: #ffffff;
        }

        .stat-label {
            font-size: 0.75rem;
            color: rgba(255, 255, 255, 0.55);
            text-transform: uppercase;
            letter-spacing: 0.06em;
            margin-top: 0.15rem;
        }

        .stat-divider {
            width: 1px;
            background: rgba(255, 255, 255, 0.15);
            align-self: stretch;
        }

        /* ── Program Section ── */
        .section-programs {
            padding: 4rem 1.5rem 5rem;
            max-width: 1100px;
            margin: 0 auto;
        }

        .section-header {
            text-align: center;
            margin-bottom: 2.75rem;
        }

        .section-label {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            font-size: 0.8rem;
            font-weight: 700;
            color: var(--primary);
            text-transform: uppercase;
            letter-spacing: 0.08em;
            margin-bottom: 0.75rem;
        }

        .section-label::before,
        .section-label::after {
            content: '';
            width: 20px;
            height: 2px;
            background: var(--primary);
            opacity: 0.3;
            border-radius: 2px;
        }

        .section-title {
            font-family: 'Playfair Display', serif;
            font-size: clamp(1.6rem, 4vw, 2.2rem);
            font-weight: 800;
            color: var(--text-heading);
            line-height: 1.2;
        }

        .section-subtitle {
            font-size: 0.95rem;
            color: var(--text-muted);
            margin-top: 0.6rem;
            max-width: 460px;
            margin-left: auto;
            margin-right: auto;
        }

        .programs-grid {
            display: grid;
            grid-template-columns: 1fr;
            gap: 1.25rem;
        }

        @media (min-width: 640px) {
            .programs-grid {
                grid-template-columns: repeat(2, 1fr);
                gap: 1.5rem;
            }
        }

        @media (min-width: 960px) {
            .programs-grid {
                grid-template-columns: repeat(3, 1fr);
                gap: 1.75rem;
            }
        }

        .program-card {
            background: var(--bg-card);
            border-radius: 20px;
            border: 1px solid var(--border-light);
            overflow: hidden;
            box-shadow: var(--shadow-card);
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            position: relative;
            animation: fadeSlideUp 0.5s ease-out both;
        }

        .program-card:nth-child(1) { animation-delay: 0.1s; }
        .program-card:nth-child(2) { animation-delay: 0.2s; }
        .program-card:nth-child(3) { animation-delay: 0.3s; }
        .program-card:nth-child(4) { animation-delay: 0.4s; }
        .program-card:nth-child(5) { animation-delay: 0.5s; }
        .program-card:nth-child(6) { animation-delay: 0.6s; }

        .program-card:hover {
            transform: translateY(-6px);
            box-shadow: var(--shadow-card-hover);
            border-color: var(--primary);
        }

        .card-accent {
            height: 4px;
            background: linear-gradient(90deg, var(--primary), var(--primary-light), var(--accent));
            border-radius: 0 0 4px 4px;
        }

        .card-body {
            padding: 1.75rem 1.5rem 1.5rem;
        }

        .card-icon-wrap {
            width: 48px;
            height: 48px;
            border-radius: 14px;
            background: linear-gradient(135deg, rgba(21, 128, 61, 0.08), rgba(21, 128, 61, 0.15));
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 1.15rem;
            transition: all 0.3s ease;
        }

        .dark .card-icon-wrap {
            background: linear-gradient(135deg, rgba(74, 222, 128, 0.1), rgba(74, 222, 128, 0.2));
        }

        .program-card:hover .card-icon-wrap {
            background: linear-gradient(135deg, var(--primary), var(--primary-light));
            transform: scale(1.05);
        }

        .card-icon-wrap i {
            font-size: 1.15rem;
            color: var(--primary);
            transition: color 0.3s ease;
        }

        .program-card:hover .card-icon-wrap i {
            color: #ffffff;
        }

        .card-title {
            font-size: 1.1rem;
            font-weight: 700;
            color: var(--text-heading);
            margin-bottom: 0.6rem;
            line-height: 1.35;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }

        .card-desc {
            font-size: 0.875rem;
            color: var(--text-muted);
            line-height: 1.65;
            margin-bottom: 1.25rem;
            display: -webkit-box;
            -webkit-line-clamp: 3;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }

        .card-link {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            font-size: 0.85rem;
            font-weight: 700;
            color: var(--primary);
            text-decoration: none;
            transition: all 0.25s ease;
            padding: 0.45rem 0;
        }

        .card-link i {
            font-size: 0.7rem;
            transition: transform 0.25s ease;
        }

        .card-link:hover {
            gap: 0.75rem;
        }

        .card-link:hover i {
            transform: translateX(3px);
        }

        /* ── CTA Section ── */
        .cta-section {
            padding: 0 1.5rem 5rem;
            max-width: 900px;
            margin: 0 auto;
        }

        .cta-card {
            background: var(--gradient-hero);
            border-radius: 24px;
            padding: 3rem 2rem;
            text-align: center;
            position: relative;
            overflow: hidden;
        }

        .cta-card::before {
            content: '';
            position: absolute;
            top: -40%;
            right: -20%;
            width: 350px;
            height: 350px;
            background: radial-gradient(circle, rgba(245, 158, 11, 0.15) 0%, transparent 70%);
            border-radius: 50%;
            pointer-events: none;
        }

        .cta-content {
            position: relative;
            z-index: 2;
        }

        .cta-emoji {
            font-size: 2.5rem;
            margin-bottom: 1rem;
            display: block;
        }

        .cta-title {
            font-family: 'Playfair Display', serif;
            font-size: clamp(1.4rem, 4vw, 1.8rem);
            font-weight: 800;
            color: #ffffff;
            margin-bottom: 0.75rem;
        }

        .cta-desc {
            font-size: 0.95rem;
            color: rgba(255, 255, 255, 0.7);
            max-width: 420px;
            margin: 0 auto 1.75rem;
            line-height: 1.65;
        }

        .cta-btn {
            display: inline-flex;
            align-items: center;
            gap: 0.6rem;
            background: #ffffff;
            color: var(--primary-dark);
            font-weight: 700;
            font-size: 0.95rem;
            padding: 0.875rem 2.25rem;
            border-radius: 14px;
            text-decoration: none;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.15);
        }

        .cta-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 30px rgba(0, 0, 0, 0.2);
        }

        /* ── Animations ── */
        @keyframes fadeSlideDown {
            from {
                opacity: 0;
                transform: translateY(-18px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes fadeSlideUp {
            from {
                opacity: 0;
                transform: translateY(24px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes pulse-dot {
            0%, 100% { opacity: 1; }
            50% { opacity: 0.4; }
        }

        /* ── Mobile Adjustments ── */
        @media (max-width: 640px) {
            .hero {
                padding: 3.5rem 1.25rem 5rem;
            }

            .hero-stats {
                gap: 1.5rem;
            }

            .stat-number {
                font-size: 1.3rem;
            }

            .hero-actions {
                flex-direction: column;
                align-items: center;
            }

            .btn-primary,
            .btn-secondary {
                width: 100%;
                max-width: 280px;
                justify-content: center;
            }

            .section-programs {
                padding: 3rem 1.25rem 4rem;
            }

            .card-body {
                padding: 1.5rem 1.25rem 1.25rem;
            }

            .cta-card {
                padding: 2.5rem 1.5rem;
                border-radius: 20px;
            }
        }

        /* ── Scrollbar ── */
        ::-webkit-scrollbar {
            width: 6px;
        }
        ::-webkit-scrollbar-track {
            background: var(--bg-main);
        }
        ::-webkit-scrollbar-thumb {
            background: var(--border-light);
            border-radius: 6px;
        }
        ::-webkit-scrollbar-thumb:hover {
            background: var(--text-muted);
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

    <!-- ════════════════════════════════ HERO ════════════════════════════════ -->
    <section class="hero">
        <div class="hero-pattern"></div>

        <div class="hero-content">
            <span class="hero-badge">
                <i class="fas fa-circle"></i>
                Organisasi Sosial Terpercaya
            </span>

            <h2 class="hero-title">
                Bersama Kita<br><span>Tebar Kebaikan</span>
            </h2>

            <p class="hero-desc">
                SAJADAH adalah organisasi yang bergerak dalam bidang sedekah dan program sosial untuk membantu sesama yang membutuhkan.
            </p>

            <div class="hero-actions">
                <a href="{{ route('program') }}" class="btn-primary">
                    <i class="fas fa-hand-holding-heart"></i>
                    Lihat Program
                </a>
                <a href="#programs" class="btn-secondary">
                    <i class="fas fa-arrow-down"></i>
                    Pelajari Lebih
                </a>
            </div>

            <div class="hero-stats">
                <div class="stat-item">
                    <div class="stat-number">50+</div>
                    <div class="stat-label">Program</div>
                </div>
                <div class="stat-divider"></div>
                <div class="stat-item">
                    <div class="stat-number">10K+</div>
                    <div class="stat-label">Penerima</div>
                </div>
                <div class="stat-divider"></div>
                <div class="stat-item">
                    <div class="stat-number">5K+</div>
                    <div class="stat-label">Donatur</div>
                </div>
            </div>
        </div>

        <div class="hero-wave">
            <svg viewBox="0 0 1440 60" preserveAspectRatio="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M0,30 C360,60 720,0 1080,30 C1260,45 1380,40 1440,35 L1440,60 L0,60 Z"
                      style="fill: var(--bg-main);"/>
            </svg>
        </div>
    </section>

    <!-- ════════════════════════════ PROGRAM SECTION ════════════════════════════ -->
    <section class="section-programs" id="programs">
        <div class="section-header">
            <div class="section-label">
                Program Kami
            </div>
            <h3 class="section-title">Program Terbaru</h3>
            <p class="section-subtitle">Pilih program yang ingin Anda dukung dan bantu mereka yang membutuhkan</p>
        </div>

        <div class="programs-grid">

            <!-- ╌╌╌╌╌ BLADE LOOP START ╌╌╌╌╌ -->
            <!-- @foreach($programs as $program) -->

           
            <!-- @endforeach -->
            <!-- ╌╌╌╌╌ BLADE LOOP END ╌╌╌╌╌ -->

        </div>
    </section>

    <!-- ════════════════════════════ CTA SECTION ════════════════════════════ -->
    <section class="cta-section">
        <div class="cta-card">
            <div class="cta-content">
                <span class="cta-emoji">🤲</span>
                <h3 class="cta-title">Mulai Berbagi Hari Ini</h3>
                <p class="cta-desc">Setiap kontribusi Anda, sekecil apapun, akan memberikan dampak nyata bagi mereka yang membutuhkan.</p>
                <a href="{{ route('program') }}" class="cta-btn">
                    <i class="fas fa-heart"></i>
                    Donasi Sekarang
                </a>
            </div>
        </div>
    </section>

</body>
</html>