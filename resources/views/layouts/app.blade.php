<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CampusCare - Sistem Pengaduan</title>
    <!-- Tailwind CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap" rel="stylesheet">
    <style> body { font-family: 'Plus Jakarta Sans', sans-serif; } </style>
</head>
<body class="bg-slate-50 flex h-screen overflow-hidden text-slate-800">

    <!-- SIDEBAR -->
    <aside class="w-72 bg-indigo-950 text-white flex flex-col h-full shadow-2xl z-20 shrink-0">
        <div class="h-24 flex items-center px-8 border-b border-indigo-900 text-2xl font-black tracking-tighter">
            CampusCare<span class="text-indigo-400">.</span>
        </div>
        
        <nav class="flex-1 px-5 py-8 space-y-2 overflow-y-auto">
            
            <!-- MENU UNTUK ADMIN -->
            @if(Auth::user()->role == 'admin')
                <div class="px-5 pb-2 text-[10px] font-black text-indigo-400 uppercase tracking-[0.2em]">Panel Utama</div>
                
                <a href="{{ route('dashboard') }}" class="flex items-center px-5 py-4 rounded-2xl {{ request()->routeIs('dashboard') ? 'bg-indigo-700 font-bold shadow-lg' : 'text-indigo-200 hover:bg-indigo-900' }} transition-all">
                    <span class="mr-4">📊</span> Pusat Kendali
                </a>

                <div class="px-5 pt-6 pb-2 text-[10px] font-black text-indigo-400 uppercase tracking-[0.2em]">Manajemen Data</div>
                
                <a href="{{ route('reports.index') }}" class="flex items-center px-5 py-4 rounded-2xl {{ request()->routeIs('reports.index') ? 'bg-indigo-700 font-bold shadow-lg' : 'text-indigo-200 hover:bg-indigo-900' }} transition-all">
                    <span class="mr-4">📑</span> Semua Pengaduan
                </a>

                <a href="{{ route('profile.edit') }}" class="flex items-center px-5 py-4 rounded-2xl {{ request()->routeIs('profile.*') ? 'bg-indigo-700 font-bold shadow-lg' : 'text-indigo-200 hover:bg-indigo-900' }} transition-all">
                    <span class="mr-4">🛡️</span> Profil Admin
                </a>

            <!-- MENU UNTUK MAHASISWA -->
            @else
                <div class="px-5 pb-2 text-[10px] font-black text-indigo-400 uppercase tracking-[0.2em]">Menu Utama</div>

                <a href="{{ route('dashboard') }}" class="flex items-center px-5 py-4 rounded-2xl {{ request()->routeIs('dashboard') ? 'bg-indigo-700 font-bold shadow-lg' : 'text-indigo-200 hover:bg-indigo-900' }} transition-all">
                    <span class="mr-4">🏠</span> Beranda
                </a>

                <div class="px-5 pt-6 pb-2 text-[10px] font-black text-indigo-400 uppercase tracking-[0.2em]">Layanan Saya</div>

                <a href="{{ route('reports.create') }}" class="flex items-center px-5 py-4 rounded-2xl {{ request()->routeIs('reports.create') ? 'bg-indigo-700 font-bold shadow-lg' : 'text-indigo-200 hover:bg-indigo-900' }} transition-all">
                    <span class="mr-4">➕</span> Lapor Kerusakan
                </a>
                
                <a href="{{ route('reports.index') }}" class="flex items-center px-5 py-4 rounded-2xl {{ request()->routeIs('reports.index') ? 'bg-indigo-700 font-bold shadow-lg' : 'text-indigo-200 hover:bg-indigo-900' }} transition-all">
                    <span class="mr-4">🕓</span> Riwayat Laporan
                </a>

                <a href="{{ route('profile.edit') }}" class="flex items-center px-5 py-4 rounded-2xl {{ request()->routeIs('profile.*') ? 'bg-indigo-700 font-bold shadow-lg' : 'text-indigo-200 hover:bg-indigo-900' }} transition-all">
                    <span class="mr-4">👤</span> Akun Saya
                </a>
            @endif

        </nav>

        <!-- INFO USER & LOGOUT -->
        <div class="p-6 border-t border-indigo-900 bg-black/10">
            <div class="flex items-center gap-3 mb-4 px-2">
                <div class="w-10 h-10 rounded-full bg-indigo-500 flex items-center justify-center font-bold text-white shadow-inner">
                    {{ substr(Auth::user()->name, 0, 1) }}
                </div>
                <div>
                    <div class="text-sm font-bold truncate w-32 text-white">{{ Auth::user()->name }}</div>
                    <div class="text-[9px] uppercase font-black text-indigo-400 tracking-wider">{{ Auth::user()->role }}</div>
                </div>
            </div>
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="w-full py-3 bg-red-500/10 text-red-400 font-bold rounded-xl hover:bg-red-500 hover:text-white transition-all shadow-sm text-xs uppercase tracking-widest">
                    🚪 Keluar (Logout)
                </button>
            </form>
        </div>
    </aside>

    <main class="flex-1 overflow-y-auto p-10 bg-slate-50">
        {{ $slot }}
    </main>

</body>
</html>