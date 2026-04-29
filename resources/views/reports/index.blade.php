<x-app-layout>
    <div class="flex justify-between items-end mb-10">
        <div>
            <h1 class="text-4xl font-black text-slate-900 tracking-tight">{{ Auth::user()->role == 'admin' ? 'Antrean Perbaikan' : 'Laporan Saya' }}</h1>
            <p class="text-slate-500 font-medium italic">Sistem Komunikasi Kerusakan Fasilitas Kampus.</p>
        </div>
        <div class="flex gap-4">
            @if(Auth::user()->role == 'admin')
                <a href="{{ route('reports.excel') }}" class="px-6 py-3 bg-emerald-500 text-white font-black rounded-2xl shadow-lg hover:bg-emerald-600 transition-all text-sm">📊 EXCEL</a>
                <a href="{{ route('reports.pdf') }}" class="px-6 py-3 bg-rose-500 text-white font-black rounded-2xl shadow-lg hover:bg-rose-600 transition-all text-sm">📄 PDF</a>
            @else
                <a href="{{ route('reports.create') }}" class="px-8 py-3 bg-indigo-600 text-white font-black rounded-2xl shadow-lg hover:bg-indigo-700 transition-all">+ BUAT LAPORAN</a>
            @endif
        </div>
    </div>

    <div class="space-y-6">
        @foreach($reports as $r)
        <div class="bg-white rounded-[2rem] shadow-xl border border-slate-100 overflow-hidden flex flex-col md:flex-row">
            <!-- Foto Samping -->
            <div class="md:w-48 shrink-0 bg-slate-200">
                @if($r->image)
                    <img src="{{ asset('storage/'.$r->image) }}" class="w-full h-48 md:h-full object-cover">
                @else
                    <div class="w-full h-48 md:h-full flex items-center justify-center text-[10px] font-black text-slate-400 uppercase">No Photo</div>
                @endif
            </div>

            <!-- Isi Laporan -->
            <div class="flex-1 p-8">
                <div class="flex justify-between items-start mb-4">
                    <div>
                        <span class="px-3 py-1 bg-slate-100 text-slate-600 rounded-lg text-[10px] font-black uppercase tracking-wider border border-slate-200">{{ $r->category }}</span>
                        <h3 class="text-2xl font-black text-slate-800 mt-2">{{ $r->title }}</h3>
                        <p class="text-indigo-600 font-bold text-sm">{{ $r->location }}</p>
                    </div>
                    <span class="px-4 py-2 rounded-full text-[10px] font-black uppercase tracking-[0.15em] {{ $r->status == 'pending' ? 'bg-amber-100 text-amber-600' : ($r->status == 'diproses' ? 'bg-indigo-100 text-indigo-600' : 'bg-emerald-100 text-emerald-600') }}">
                        {{ $r->status }}
                    </span>
                </div>
                
                <p class="text-slate-500 text-sm leading-relaxed mb-6">{{ $r->description }}</p>

                <!-- AREA TANGGAPAN ADMIN (PENTING) -->
                @if($r->tanggapan)
                    <div class="p-5 bg-indigo-50 border-l-4 border-indigo-500 rounded-xl mb-6">
                        <div class="text-[10px] font-black text-indigo-400 uppercase tracking-widest mb-1">Pesan dari Admin:</div>
                        <p class="text-indigo-900 font-bold text-sm italic">"{{ $r->tanggapan }}"</p>
                    </div>
                @endif

                <div class="flex justify-between items-center pt-6 border-t border-slate-50">
                    <div class="text-xs text-slate-400 font-bold italic">
                        Oleh: {{ $r->user->name }} — {{ $r->created_at->format('d M Y, H:i') }} WIB
                    </div>
                    <div class="flex gap-2">
                        <a href="{{ route('reports.edit', $r->id) }}" class="px-5 py-2 bg-slate-100 text-slate-600 rounded-xl font-black text-xs hover:bg-indigo-600 hover:text-white transition-all uppercase tracking-widest">
                            {{ Auth::user()->role == 'admin' ? '⚙️ Tanggapi' : '✎ Edit' }}
                        </a>
                        <form action="{{ route('reports.destroy', $r->id) }}" method="POST" onsubmit="return confirm('Hapus permanen?')">
                            @csrf @method('DELETE')
                            <button class="p-2 text-rose-300 hover:text-rose-600 transition-all text-xl">🗑</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
        @endforeach
    </div>
</x-app-layout>