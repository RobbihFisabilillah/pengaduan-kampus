<x-guest-layout>
    <div class="w-full max-w-md bg-white p-10 rounded-[2.5rem] shadow-2xl shadow-slate-200 border border-slate-100">
        
        <!-- Header Branding -->
        <div class="text-center mb-8">
            <div class="inline-flex items-center justify-center w-16 h-16 bg-indigo-600 rounded-2xl shadow-lg shadow-indigo-200 mb-6 text-white text-3xl font-black">
                C
            </div>
            <h2 class="text-3xl font-black text-slate-900 tracking-tight">Selamat Datang</h2>
            <p class="text-sm text-slate-500 mt-2 font-medium text-center text-balance">Masuk untuk mengelola laporan fasilitas</p>
        </div>

        <!-- PESAN SUKSES SETELAH DAFTAR -->
        @if (session('status'))
            <div class="mb-6 p-4 bg-emerald-50 border border-emerald-200 text-emerald-700 text-sm font-bold rounded-2xl text-center">
                {{ session('status') }}
            </div>
        @endif

        <form method="POST" action="{{ route('login') }}" class="space-y-6">
            @csrf

            <div class="space-y-1">
                <label class="block font-bold text-slate-700 ml-1 text-sm">Alamat Email</label>
                <input id="email" class="block w-full px-5 py-4 bg-slate-50 border-none rounded-2xl focus:ring-2 focus:ring-indigo-500 font-semibold text-slate-700 transition-all" type="email" name="email" value="{{ old('email') }}" required autofocus placeholder="nama@email.com" />
                @error('email')
                    <p class="text-red-500 text-xs mt-1 ml-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="space-y-1">
                <label class="block font-bold text-slate-700 ml-1 text-sm">Password</label>
                <input id="password" class="block w-full px-5 py-4 bg-slate-50 border-none rounded-2xl focus:ring-2 focus:ring-indigo-500 font-semibold text-slate-700 transition-all" type="password" name="password" required placeholder="••••••••" />
                @error('password')
                    <p class="text-red-500 text-xs mt-1 ml-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex items-center justify-between mt-4">
                <label for="remember_me" class="inline-flex items-center cursor-pointer">
                    <input id="remember_me" type="checkbox" class="rounded-lg border-slate-300 text-indigo-600 shadow-sm focus:ring-indigo-500 w-5 h-5" name="remember">
                    <span class="ms-2 text-sm text-slate-600 font-bold tracking-tight">Ingat Saya</span>
                </label>
            </div>

            <div class="pt-2">
                <button type="submit" class="w-full py-4 bg-indigo-600 hover:bg-indigo-700 text-white font-black rounded-2xl shadow-lg shadow-indigo-200 transition-all transform hover:-translate-y-1 active:scale-[0.98] uppercase tracking-widest text-sm text-center">
                    Masuk Sekarang
                </button>
            </div>

            <div class="text-center pt-4 border-t border-slate-50 mt-4 text-center">
                <p class="text-sm text-slate-500 font-medium text-center">
                    Belum punya akun? 
                    <a href="{{ route('register') }}" class="text-indigo-600 font-black hover:underline decoration-2 underline-offset-4 transition-all">
                        Daftar Gratis
                    </a>
                </p>
            </div>
        </form>
    </div>
</x-guest-layout>