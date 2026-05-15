<x-app-layout>
    <div class="max-w-4xl mx-auto">
        <!-- Header -->
        <div class="flex justify-between items-center mb-8">
            <a href="{{ route('reports.index') }}" class="flex items-center text-slate-500 font-bold hover:text-indigo-600 transition">
                <span class="mr-2">←</span> Kembali ke Daftar
            </a>
            <span class="px-6 py-2 bg-indigo-100 text-indigo-700 rounded-full text-xs font-black uppercase tracking-widest">
                ID LAPORAN: #{{ $report->id }}
            </span>
        </div>

        <div class="bg-white rounded-[2.5rem] shadow-2xl border border-slate-100 overflow-hidden">
            <!-- Foto Utama -->
            <div class="w-full h-96 bg-slate-200">
                @if($report->image)
                    <img src="{{ asset('storage/'.$report->image) }}" class="w-full h-full object-cover">
                @else
                    <div class="w-full h-full flex flex-col items-center justify-center text-slate-400">
                        <span class="text-6xl mb-2">🖼️</span>
                        <p class="font-black uppercase text-xs tracking-widest">Tidak ada foto bukti</p>
                    </div>
                @endif
            </div>

            <div class="p-12">
                <div class="flex justify-between items-start mb-8">
                    <div>
                        <span class="px-4 py-1.5 bg-slate-100 text-slate-500 rounded-lg text-[10px] font-black uppercase tracking-widest border border-slate-200">{{ $report->category }}</span>
                        <h1 class="text-4xl font-black text-slate-900 mt-4 tracking-tight">{{ $report->title }}</h1>
                        <p class="text-indigo-600 font-bold text-lg mt-1">{{ $report->location }}</p>
                    </div>
                    <div class="text-center">
                        <div class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2">Status Saat Ini</div>
                        <span class="inline-block px-6 py-3 rounded-2xl font-black text-sm uppercase tracking-widest {{ $report->status == 'pending' ? 'bg-amber-100 text-amber-600' : ($report->status == 'diproses' ? 'bg-indigo-100 text-indigo-600' : 'bg-emerald-100 text-emerald-600') }}">
                            {{ $report->status }}
                        </span>
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-10">
                    <!-- Deskripsi Pelapor -->
                    <div class="md:col-span-2">
                        <h3 class="text-xs font-black text-slate-400 uppercase tracking-widest mb-4 flex items-center">
                            <span class="w-8 h-[2px] bg-slate-200 mr-3"></span> Deskripsi Kerusakan
                        </h3>
                        <p class="text-slate-600 leading-relaxed text-lg font-medium">
                            {{ $report->description }}
                        </p>
                    </div>

                    <!-- Info User -->
                    <div class="bg-slate-50 rounded-3xl p-6 border border-slate-100">
                        <h3 class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-4">Informasi Pelapor</h3>
                        <div class="flex items-center gap-4">
                            <div class="w-12 h-12 bg-indigo-600 rounded-2xl flex items-center justify-center text-white font-black text-xl shadow-lg shadow-indigo-100">
                                {{ substr($report->user->name, 0, 1) }}
                            </div>
                            <div>
                                <div class="font-black text-slate-800 text-sm">{{ $report->user->name }}</div>
                                <div class="text-[10px] text-slate-400 font-bold uppercase tracking-tight">{{ $report->created_at->format('d M Y, H:i') }}</div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- TANGGAPAN ADMIN -->
                <div class="mt-12 pt-10 border-t border-slate-100">
                    <h3 class="text-xs font-black text-indigo-400 uppercase tracking-widest mb-6">Tanggapan & Progres Admin</h3>
                    @if($report->tanggapan)
                        <div class="bg-indigo-900 text-white p-8 rounded-[2rem] shadow-xl shadow-indigo-100 relative overflow-hidden">
                            <span class="absolute top-0 right-0 text-8xl opacity-10 font-black -mr-4 -mt-4">"</span>
                            <p class="text-lg font-bold italic leading-relaxed relative z-10">
                                {{ $report->tanggapan }}
                            </p>
                            <div class="mt-6 flex items-center gap-3 text-indigo-300 font-black text-[10px] uppercase tracking-widest">
                                <span class="w-6 h-[2px] bg-indigo-400"></span> Petugas Fasilitas Kampus
                            </div>
                        </div>
                    @else
                        <div class="py-10 border-2 border-dashed border-slate-200 rounded-[2rem] flex flex-col items-center justify-center text-slate-400">
                            <span class="text-4xl mb-2">😴</span>
                            <p class="font-bold text-sm">Belum ada tanggapan resmi dari admin.</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>