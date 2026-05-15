<x-app-layout>
    <!-- HEADER & ACTION BUTTONS -->
    <div class="flex flex-col md:flex-row justify-between items-start md:items-end mb-10 gap-6">
        <div>
            <h1 class="text-4xl font-black text-slate-900 tracking-tight">
                {{ Auth::user()->role == 'admin' ? 'Seluruh Pengaduan Kampus' : 'Laporan Saya' }}
            </h1>
            <p class="text-slate-500 text-lg font-medium mt-1">
                {{ Auth::user()->role == 'admin' ? 'Manajemen data kerusakan fasilitas universitas.' : 'Pantau status perbaikan fasilitas yang Anda laporkan.' }}
            </p>
        </div>
        
        <div class="flex flex-wrap gap-4">
            @if(Auth::user()->role == 'admin')
                <!-- Tombol Export Khusus Admin -->
                <a href="{{ route('reports.excel') }}" class="inline-flex items-center px-6 py-3.5 bg-emerald-500 hover:bg-emerald-600 text-white text-sm font-black rounded-2xl shadow-lg shadow-emerald-200 transition-all transform hover:-translate-y-1">
                    <span class="mr-2 text-xl">📊</span> EXCEL
                </a>
                <a href="{{ route('reports.pdf') }}" class="inline-flex items-center px-6 py-3.5 bg-rose-500 hover:bg-rose-600 text-white text-sm font-black rounded-2xl shadow-lg shadow-rose-200 transition-all transform hover:-translate-y-1">
                    <span class="mr-2 text-xl">📄</span> PDF
                </a>
            @endif

            @if(Auth::user()->role == 'user')
                <!-- Tombol Tambah Khusus Mahasiswa -->
                <a href="{{ route('reports.create') }}" class="inline-flex items-center px-8 py-3.5 bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-black rounded-2xl shadow-lg shadow-indigo-200 transition-all transform hover:-translate-y-1">
                    <span class="mr-2 text-xl">➕</span> TAMBAH LAPORAN
                </a>
            @endif
        </div>
    </div>

    <!-- TABEL DATA -->
    <div class="bg-white rounded-[2.5rem] shadow-2xl shadow-slate-200/50 border border-slate-100 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-50/50 border-b border-slate-100">
                        <th class="px-8 py-6 text-[10px] font-black text-slate-400 uppercase tracking-widest text-center">Bukti</th>
                        <th class="px-8 py-6 text-[10px] font-black text-slate-400 uppercase tracking-widest">Detail Laporan</th>
                        @if(Auth::user()->role == 'admin')
                            <th class="px-8 py-6 text-[10px] font-black text-slate-400 uppercase tracking-widest">Pelapor</th>
                        @endif
                        <th class="px-8 py-6 text-[10px] font-black text-slate-400 uppercase tracking-widest text-center">Status</th>
                        <th class="px-8 py-6 text-[10px] font-black text-slate-400 uppercase tracking-widest text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($reports as $r)
                    <tr class="hover:bg-slate-50/50 transition-all group">
                        <!-- Kolom Foto -->
                        <td class="px-8 py-6 text-center">
                            @if($r->image)
                                <img src="{{ asset('storage/'.$r->image) }}" class="w-20 h-20 object-cover rounded-2xl shadow-md border-2 border-white mx-auto transition-transform group-hover:scale-110">
                            @else
                                <div class="w-20 h-20 bg-slate-100 rounded-2xl mx-auto flex items-center justify-center text-[8px] font-bold text-slate-400 uppercase">No Photo</div>
                            @endif
                        </td>

                        <!-- Kolom Info -->
                        <td class="px-8 py-6">
                            <div class="text-lg font-black text-slate-800 group-hover:text-indigo-600 transition-colors">{{ $r->title }}</div>
                            <div class="text-[10px] font-bold text-indigo-500 uppercase mt-1">
                                {{ $r->category }} — <span class="text-slate-400">{{ $r->location }}</span>
                            </div>
                            <div class="text-[10px] text-slate-400 mt-1 font-medium">{{ $r->created_at->format('d M Y, H:i') }} WIB</div>
                        </td>

                        <!-- Kolom Pelapor (Hanya Admin) -->
                        @if(Auth::user()->role == 'admin')
                            <td class="px-8 py-6">
                                <div class="flex items-center gap-3">
                                    <div class="w-10 h-10 rounded-2xl bg-indigo-50 flex items-center justify-center text-sm font-black text-indigo-600 border border-indigo-100">
                                        {{ substr($r->user->name, 0, 1) }}
                                    </div>
                                    <div>
                                        <div class="text-sm font-black text-slate-700">{{ $r->user->name }}</div>
                                        <div class="text-[10px] text-slate-400 font-bold lowercase tracking-tight">{{ $r->user->email }}</div>
                                    </div>
                                </div>
                            </td>
                        @endif

                        <!-- Kolom Status -->
                        <td class="px-8 py-6 text-center">
                            <span class="inline-block px-5 py-2 rounded-full text-[9px] font-black uppercase tracking-[0.15em] {{ $r->status == 'pending' ? 'bg-amber-100 text-amber-600' : ($r->status == 'diproses' ? 'bg-indigo-100 text-indigo-600' : 'bg-emerald-100 text-emerald-600') }}">
                                {{ $r->status }}
                            </span>
                        </td>

                        <!-- Kolom Aksi -->
                        <td class="px-8 py-6">
                            <div class="flex justify-center items-center gap-3">
                                <!-- Tombol Lihat Detail -->
                                <a href="{{ route('reports.show', $r->id) }}" class="p-3 bg-slate-100 text-slate-400 rounded-xl hover:bg-indigo-600 hover:text-white transition-all shadow-sm" title="Lihat Detail">
                                    👁️
                                </a>

                                <!-- Tombol Edit/Kelola -->
                                <a href="{{ route('reports.edit', $r->id) }}" class="p-3 bg-slate-100 text-slate-400 rounded-xl hover:bg-indigo-600 hover:text-white transition-all shadow-sm" title="Ubah">
                                    ✎
                                </a>

                                <!-- Tombol Hapus -->
                                <form action="{{ route('reports.destroy', $r->id) }}" method="POST" onsubmit="return confirm('Hapus permanen laporan ini?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="p-3 bg-rose-50 text-rose-400 rounded-xl hover:bg-rose-500 hover:text-white transition-all shadow-sm" title="Hapus">
                                        🗑
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="py-32 text-center">
                            <div class="flex flex-col items-center">
                                <span class="text-6xl mb-4 opacity-20">📂</span>
                                <h3 class="text-xl font-black text-slate-300 uppercase tracking-widest">Tidak ada data ditemukan</h3>
                                <p class="text-slate-400 font-medium">Laporan yang Anda buat akan muncul di sini.</p>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-8">
        {{-- $reports->links() --}}
    </div>
</x-app-layout>