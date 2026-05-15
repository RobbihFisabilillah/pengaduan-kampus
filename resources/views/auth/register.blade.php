<x-guest-layout>
    <div class="w-full max-w-xl bg-white p-10 rounded-[2.5rem] shadow-2xl shadow-slate-200 border border-slate-100">
        
        <!-- Header Branding -->
        <div class="text-center mb-10">
            <div class="inline-flex items-center justify-center w-16 h-16 bg-indigo-600 rounded-2xl shadow-lg shadow-indigo-200 mb-6 text-white text-3xl font-black">
                C
            </div>
            <h2 class="text-3xl font-black text-slate-900 tracking-tight">Daftar Akun Baru</h2>
            <p class="text-sm text-slate-500 mt-2 font-medium text-center">Lengkapi data di bawah untuk bergabung dengan CampusCare</p>
        </div>

        <form method="POST" action="{{ route('register') }}" class="space-y-5">
            @csrf

            <!-- Nama Lengkap -->
            <div class="space-y-1">
                <label class="block font-bold text-slate-700 ml-1 text-sm">Nama Lengkap</label>
                <input id="name" class="block w-full px-5 py-4 bg-slate-50 border-none rounded-2xl focus:ring-2 focus:ring-indigo-500 font-semibold text-slate-700 transition-all" type="text" name="name" value="{{ old('name') }}" required autofocus placeholder="Masukkan nama lengkap" />
                @error('name')
                    <p class="text-red-500 text-xs mt-1 ml-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Email Address -->
            <div class="space-y-1">
                <label class="block font-bold text-slate-700 ml-1 text-sm">Alamat Email Kampus</label>
                <input id="email" class="block w-full px-5 py-4 bg-slate-50 border-none rounded-2xl focus:ring-2 focus:ring-indigo-500 font-semibold text-slate-700 transition-all" type="email" name="email" value="{{ old('email') }}" required placeholder="email@kampus.com" />
                @error('email')
                    <p class="text-red-500 text-xs mt-1 ml-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Password Section -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div class="space-y-1">
                    <label class="block font-bold text-slate-700 ml-1 text-sm">Password</label>
                    <input id="password" class="block w-full px-5 py-4 bg-slate-50 border-none rounded-2xl focus:ring-2 focus:ring-indigo-500 font-semibold text-slate-700 transition-all" type="password" name="password" required placeholder="Min. 8 karakter" />
                </div>
                <div class="space-y-1">
                    <label class="block font-bold text-slate-700 ml-1 text-sm">Konfirmasi</label>
                    <input id="password_confirmation" class="block w-full px-5 py-4 bg-slate-50 border-none rounded-2xl focus:ring-2 focus:ring-indigo-500 font-semibold text-slate-700 transition-all" type="password" name="password_confirmation" required placeholder="Ulangi password" />
                </div>
            </div>
            @error('password')
                <p class="text-red-500 text-xs mt-1 ml-1">{{ $message }}</p>
            @enderror

            <!-- Tombol Daftar -->
            <div class="pt-4">
                <button type="submit" class="w-full py-4 bg-indigo-600 hover:bg-indigo-700 text-white font-black rounded-2xl shadow-lg shadow-indigo-200 transition-all transform hover:-translate-y-1 active:scale-[0.98] uppercase tracking-widest text-sm">
                    Daftar Sekarang
                </button>
            </div>

            <!-- Link Login -->
            <div class="text-center pt-4 border-t border-slate-50 mt-4">
                <p class="text-sm text-slate-500 font-medium text-center">
                    Sudah punya akun? 
                    <a href="{{ route('login') }}" class="text-indigo-600 font-black hover:underline decoration-2 underline-offset-4 transition-all">
                        Masuk di Sini
                    </a>
                </p>
            </div>
        </form>
    </div>
</x-guest-layout>