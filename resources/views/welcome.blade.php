<!DOCTYPE html>
<html lang="id">
<head>
    <title>Sistem Pengaduan Kampus</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
    <style>body { font-family: 'Poppins', sans-serif; }</style>
</head>
<body class="bg-gray-50 text-gray-800">
    <!-- Navbar -->
    <nav class="absolute w-full z-10 px-6 py-4 flex justify-between items-center max-w-7xl mx-auto inset-x-0">
        <h1 class="text-2xl font-bold text-white tracking-widest">CampusCare.</h1>
        <div class="space-x-4">
            @auth
                <a href="{{ url('/dashboard') }}" class="text-white font-medium hover:text-indigo-200">Dashboard</a>
            @else
                <a href="{{ route('login') }}" class="text-white font-medium hover:text-indigo-200">Login</a>
                <a href="{{ route('register') }}" class="bg-white text-indigo-900 px-5 py-2 rounded-full font-semibold shadow hover:bg-gray-100 transition">Daftar</a>
            @endauth
        </div>
    </nav>

    <!-- Hero Section -->
    <div class="relative bg-indigo-900 h-screen flex items-center justify-center text-center overflow-hidden">
        <img src="https://images.unsplash.com/photo-1541339907198-e08756dedf3f?q=80&w=2000" class="absolute inset-0 w-full h-full object-cover opacity-20 mix-blend-overlay">
        <div class="relative z-10 px-6 max-w-3xl">
            <h1 class="text-5xl md:text-6xl font-bold text-white mb-6 leading-tight">Fasilitas Kampus Rusak? <br> <span class="text-indigo-300">Biar Kami Urus.</span></h1>
            <p class="text-lg text-indigo-100 mb-8">Layanan pengaduan kerusakan fasilitas kampus seperti AC, proyektor, hingga bangunan dengan respon cepat tanggap.</p>
            <a href="{{ route('register') }}" class="bg-indigo-500 text-white px-8 py-4 rounded-full font-bold text-lg shadow-xl hover:bg-indigo-600 transition inline-block">Mulai Lapor Sekarang &rarr;</a>
        </div>
    </div>
</body>
</html>