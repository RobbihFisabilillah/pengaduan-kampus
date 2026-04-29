<x-app-layout>
    <div class="max-w-2xl mx-auto">
        <div class="bg-white rounded-[2.5rem] shadow-2xl border border-slate-100 p-10">
            <h2 class="text-3xl font-black text-slate-900 mb-2">
                {{ Auth::user()->role == 'admin' ? 'Tanggapi Laporan' : 'Edit Laporan Anda' }}
            </h2>
            <p class="text-slate-500 mb-8 font-medium">Laporan: <span class="text-indigo-600 font-bold">#{{ $report->id }} - {{ $report->title }}</span></p>

            <form action="{{ route('reports.update', $report->id) }}" method="POST">
                @csrf @method('PUT')

                @if(Auth::user()->role == 'admin')
                    <!-- VIEW KHUSUS ADMIN -->
                    <div class="space-y-6">
                        <div>
                            <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest block mb-3">Pilih Status Terbaru</label>
                            <select name="status" class="w-full bg-slate-50 border-none rounded-2xl px-6 py-4 font-bold text-slate-700 focus:ring-2 focus:ring-indigo-500">
                                <option value="pending" {{ $report->status == 'pending' ? 'selected' : '' }}>⏳ Tetapkan: PENDING</option>
                                <option value="diproses" {{ $report->status == 'diproses' ? 'selected' : '' }}>⚙️ Tetapkan: DIPROSES</option>
                                <option value="selesai" {{ $report->status == 'selesai' ? 'selected' : '' }}>✅ Tetapkan: SELESAI</option>
                            </select>
                        </div>
                        <div>
                            <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest block mb-3">Berikan Tanggapan/Pesan ke Pelapor</label>
                            <textarea name="tanggapan" class="w-full bg-slate-50 border-none rounded-2xl px-6 py-4 font-bold text-slate-700 focus:ring-2 focus:ring-indigo-500 shadow-inner" rows="5" placeholder="Tulis instruksi atau info perbaikan di sini...">{{ $report->tanggapan }}</textarea>
                        </div>
                    </div>
                @else
                    <!-- VIEW KHUSUS MAHASISWA -->
                    <div class="space-y-6">
                        <div>
                            <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest block mb-2">Judul Kerusakan</label>
                            <input type="text" name="title" value="{{ $report->title }}" class="w-full bg-slate-50 border-none rounded-2xl px-6 py-4 font-bold focus:ring-2 focus:ring-indigo-500">
                        </div>
                        <div>
                            <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest block mb-2">Deskripsi Lengkap</label>
                            <textarea name="description" class="w-full bg-slate-50 border-none rounded-2xl px-6 py-4 font-bold focus:ring-2 focus:ring-indigo-500" rows="4">{{ $report->description }}</textarea>
                        </div>
                    </div>
                @endif

                <div class="flex gap-3 mt-10">
                    <button type="submit" class="flex-1 py-4 bg-indigo-600 text-white font-black rounded-2xl shadow-xl hover:bg-indigo-700 transition-all uppercase tracking-widest text-sm">
                        {{ Auth::user()->role == 'admin' ? 'Kirim Tanggapan' : 'Simpan Perubahan' }}
                    </button>
                    <a href="{{ route('reports.index') }}" class="px-10 py-4 bg-slate-100 text-slate-500 font-black rounded-2xl hover:bg-slate-200 transition-all uppercase tracking-widest text-sm text-center">Batal</a>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>