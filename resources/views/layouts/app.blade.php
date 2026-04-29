<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CampusCare</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap" rel="stylesheet">
    <style> body { font-family: 'Plus Jakarta Sans', sans-serif; } </style>
</head>
<body class="bg-slate-50 flex h-screen overflow-hidden">

    <aside class="w-72 bg-indigo-900 text-white flex flex-col h-full shadow-2xl z-20 shrink-0">
        <div class="h-24 flex items-center px-8 border-b border-indigo-800 text-2xl font-black">
            CampusCare<span class="text-indigo-400">.</span>
        </div>
        
        <nav class="flex-1 px-5 py-8 space-y-2 overflow-y-auto">
            <a href="{{ route('dashboard') }}" class="flex items-center px-5 py-4 rounded-2xl {{ request()->routeIs('dashboard') ? 'bg-indigo-700 font-bold' : 'text-indigo-200 hover:bg-indigo-800' }} transition-all">
                🏠 Dashboard
            </a>

            <div class="px-5 pt-6 pb-2 text-[10px] font-black text-indigo-400 uppercase tracking-[0.2em]">Manajemen</div>
            
            <a href="{{ route('reports.index') }}" class="flex items-center px-5 py-4 rounded-2xl {{ request()->routeIs('reports.*') ? 'bg-indigo-700 font-bold' : 'text-indigo-200 hover:bg-indigo-800' }} transition-all">
                📄 Data Laporan
            </a>

            <a href="{{ route('profile.edit') }}" class="flex items-center px-5 py-4 rounded-2xl {{ request()->routeIs('profile.*') ? 'bg-indigo-700 font-bold' : 'text-indigo-200 hover:bg-indigo-800' }} transition-all">
                👤 Profil Akun
            </a>
        </nav>

        <div class="p-6 border-t border-indigo-800 bg-indigo-950/30">
            <div class="flex items-center gap-3 mb-4 px-2">
                <div class="w-10 h-10 rounded-full bg-indigo-500 flex items-center justify-center font-bold">{{ substr(Auth::user()->name, 0, 1) }}</div>
                <div>
                    <div class="text-sm font-bold truncate w-32">{{ Auth::user()->name }}</div>
                    <div class="text-[10px] uppercase font-black text-indigo-400">{{ Auth::user()->role }}</div>
                </div>
            </div>
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="w-full py-3 bg-red-500/10 text-red-400 font-bold rounded-xl hover:bg-red-500 hover:text-white transition-all">🚪 Keluar</button>
            </form>
        </div>
    </aside>

    <main class="flex-1 overflow-y-auto p-10 bg-slate-50">
        @if(session('success'))
            <div class="mb-6 p-4 bg-emerald-500 text-white rounded-2xl shadow-lg font-bold animate-pulse">
                ✅ {{ session('success') }}
            </div>
        @endif
        {{ $slot }}
    </main>
</body>
</html>