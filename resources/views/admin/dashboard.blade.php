<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Admin Dashboard - SAJADA</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <style>
        * { box-sizing: border-box; font-family: 'Segoe UI', sans-serif; }
        body { margin: 0; background: #f4f6f8; }
        .wrapper { display: flex; min-height: 100vh; }
        
        .sidebar { width: 240px; background: linear-gradient(180deg, #4f46e5, #4338ca); color: white; padding: 25px; }
        .sidebar h2 { text-align: center; margin-bottom: 40px; letter-spacing: 1px; }
        .sidebar a { display: block; color: white; text-decoration: none; padding: 12px 16px; border-radius: 8px; margin-bottom: 10px; transition: 0.2s; }
        .sidebar a:hover { background: rgba(255,255,255,0.15); }
        .active-menu { background: rgba(255,255,255,0.2); font-weight: bold; }

        .content { flex: 1; padding: 40px; }
        .card { background: white; border-radius: 14px; padding: 30px; box-shadow: 0 10px 25px rgba(0,0,0,0.08); }
        
        .logout-btn { background: #ef4444; border: none; color: white; padding: 10px 16px; border-radius: 8px; cursor: pointer; font-weight: 600; width: 100%; text-align: left; }
        .logout-btn:hover { background: #dc2626; }
        
        /* Form & Table Style */
        .input { width: 100%; padding: 12px; margin-bottom: 18px; border-radius: 8px; border: 1px solid #d1d5db; display: block; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th { background: #f8fafc; text-align: left; padding: 12px; border-bottom: 2px solid #e2e8f0; }
        td { padding: 12px; border-bottom: 1px solid #e2e8f0; }
    </style>
</head>
<body>
<div class="wrapper">
    <div class="sidebar">
        <h2>SAJADA</h2>
        <a href="{{ route('admin.dashboard') }}" class="{{ Request::is('admin/dashboard') ? 'active-menu' : '' }}">Dashboard</a>
        <a href="{{ route('admin.program.index') }}" class="{{ Request::is('admin/program*') ? 'active-menu' : '' }}">Program</a>
        <a href="/">Kembali ke Website</a>

        <form action="/logout" method="POST" style="margin-top: 30px;">
            @csrf
            <button class="logout-btn">Logout</button>
        </form>
    </div>

    <div class="content">
        @if(Request::is('admin/dashboard'))
            <div class="card">
                <h1>Dashboard Admin</h1>
                <p>Selamat datang 👋, Anda login sebagai <b>Admin</b>.</p>
                <p>Gunakan menu di samping untuk mengelola data website SAJADA.</p>
            </div>
        @endif

        {{-- TEMPAT KONTEN HALAMAN LAIN MUNCUL --}}
        @yield('content')
    </div>
</div>
</body>
</html>