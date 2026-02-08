<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>SAJADAH - Sahabat Jariyah dan Sedekah</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-50 text-gray-800">

    <!-- Navbar -->
    <nav class="bg-green-700 text-white shadow">
        <div class="container mx-auto px-6 py-4 flex justify-between items-center">
            <h1 class="text-2xl font-bold">SAJADAH</h1>
            <div class="space-x-6">
                <a href="{{ route('home') }}" class="hover:text-yellow-300">Home</a>
                <a href="{{ route('program') }}" class="hover:text-yellow-300">Program</a>
                <a href="{{ route('login') }}" class="hover:text-yellow-300">Login</a>
            </div>
        </div>
    </nav>

    <!-- Content -->
    <main class="py-12">
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="bg-green-800 text-white text-center py-6 mt-10">
        <p>© {{ date('Y') }} SAJADAH - Sahabat Jariyah dan Sedekah</p>
    </footer>

</body>
</html>
