<x-app-layout>
    <!-- HEADER DINAMIS -->
    <div class="flex justify-between items-center mb-10">
        @if(Auth::user()->role == 'admin')
            <div class="flex items-center gap-4">
                <div class="p-4 bg-indigo-600 rounded-2xl shadow-lg shadow-indigo-200 text-white text-3xl">🛡️</div>
                <div>
                    <h1 class="text-4xl font-black text-slate-900 tracking-tight">Pusat Kendali Admin</h1>
                    <p class="text-slate-500 font-bold uppercase text-[10px] tracking-[0.2em]">Sistem Manajemen Fasilitas Kampus</p>
                </div>
            </div>
            <div class="flex gap-3">
                <a href="{{ route('reports.excel') }}" class="px-6 py-3 bg-emerald-500 text-white font-black rounded-2xl shadow-lg hover:scale-105 transition-all text-sm">Export Excel</a>
                <a href="{{ route('reports.pdf') }}" class="px-6 py-3 bg-rose-500 text-white font-black rounded-2xl shadow-lg hover:scale-105 transition-all text-sm">Export PDF</a>
            </div>
        @else
            <div>
                <h1 class="text-4xl font-black text-slate-900 tracking-tight">Halo, {{ Auth::user()->name }}! 👋</h1>
                <p class="text-slate-500 font-medium mt-1">Status laporan fasilitas Anda hari ini.</p>
            </div>
            <a href="{{ route('reports.create') }}" class="px-8 py-3 bg-indigo-600 text-white font-bold rounded-2xl shadow-lg shadow-indigo-200 hover:scale-105 transition-all">
                + Buat Laporan Baru
            </a>
        @endif
    </div>

    <!-- STATISTIK -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-12">
        <div class="bg-indigo-600 p-8 rounded-[2rem] shadow-xl shadow-indigo-100 text-white">
            <div class="text-[10px] font-black text-indigo-200 uppercase tracking-widest mb-1">
                {{ Auth::user()->role == 'admin' ? 'Total Aduan Kampus' : 'Total Aduan Saya' }}
            </div>
            <div class="text-5xl font-black">{{ $totalLaporan }}</div>
        </div>
        <div class="bg-white p-8 rounded-[2rem] shadow-sm border border-slate-100">
            <div class="text-[10px] font-black text-amber-500 uppercase tracking-widest mb-1 text-center">Menunggu</div>
            <div class="text-4xl font-black text-slate-900 text-center">{{ $laporanPending }}</div>
        </div>
        <div class="bg-white p-8 rounded-[2rem] shadow-sm border border-slate-100">
            <div class="text-[10px] font-black text-indigo-400 uppercase tracking-widest mb-1 text-center">Diproses</div>
            <div class="text-4xl font-black text-slate-900 text-center">{{ $laporanDiproses }}</div>
        </div>
        <div class="bg-white p-8 rounded-[2rem] shadow-sm border border-slate-100">
            <div class="text-[10px] font-black text-emerald-500 uppercase tracking-widest mb-1 text-center">Selesai</div>
            <div class="text-4xl font-black text-slate-900 text-center">{{ $laporanSelesai }}</div>
        </div>
    </div>

    <!-- RECENT TABLE -->
    <div class="bg-white rounded-[2.5rem] shadow-2xl border border-slate-50 overflow-hidden">
        <div class="px-10 py-8 border-b border-slate-50 flex justify-between items-center bg-slate-50/50">
            <h3 class="text-xl font-black text-slate-900 italic uppercase tracking-tighter">
                {{ Auth::user()->role == 'admin' ? 'Antrean Laporan Masuk' : 'Riwayat Pengaduan Terakhir' }}
            </h3>
            <a href="{{ route('reports.index') }}" class="text-indigo-600 font-black text-sm hover:underline tracking-tight">LIHAT SELURUH DATA →</a>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left">
                <thead class="bg-white">
                    <tr>
                        <th class="px-10 py-5 text-[10px] font-black text-slate-300 uppercase tracking-widest">Detail Kerusakan</th>
                        @if(Auth::user()->role == 'admin')
                            <th class="px-10 py-5 text-[10px] font-black text-slate-300 uppercase tracking-widest">Identitas Pelapor</th>
                        @endif
                        <th class="px-10 py-5 text-[10px] font-black text-slate-300 uppercase tracking-widest text-center">Status Terkini</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-50">
                    @forelse($recentReports as $r)
                    <tr class="hover:bg-indigo-50/30 transition-all group">
                        <td class="px-10 py-6">
                            <div class="font-black text-slate-800 group-hover:text-indigo-600 transition-colors">{{ $r->title }}</div>
                            <div class="text-[10px] font-bold text-slate-400 uppercase mt-1">{{ $r->category }} — {{ $r->location }}</div>
                        </td>
                        @if(Auth::user()->role == 'admin')
                            <td class="px-10 py-6">
                                <div class="flex items-center gap-3">
                                    <div class="w-8 h-8 rounded-full bg-slate-100 flex items-center justify-center text-[10px] font-black text-indigo-600">
                                        {{ substr($r->user->name, 0, 1) }}
                                    </div>
                                    <div class="text-sm font-bold text-slate-600">{{ $r->user->name }}</div>
                                </div>
                            </td>
                        @endif
                        <td class="px-10 py-6 text-center">
                            <span class="inline-block px-5 py-2 rounded-full text-[9px] font-black uppercase tracking-[0.15em] {{ $r->status == 'pending' ? 'bg-amber-100 text-amber-600' : ($r->status == 'diproses' ? 'bg-indigo-100 text-indigo-600' : 'bg-emerald-100 text-emerald-600') }}">
                                {{ $r->status }}
                            </span>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="4" class="py-20 text-center text-slate-300 font-black italic">TIDAK ADA DATA TERSEDIA</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</x-app-layout>