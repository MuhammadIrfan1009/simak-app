<x-guest-layout>
    <div class="min-h-screen flex flex-col lg:flex-row bg-white">

        {{-- Left Brand Panel (Desktop) --}}
        <div class="hidden lg:flex lg:w-[440px] shrink-0 bg-[#15132B] text-white flex-col justify-between p-10 relative overflow-hidden">
            <svg class="absolute inset-0 w-full h-full pointer-events-none opacity-60" viewBox="0 0 440 760" xmlns="http://www.w3.org/2000/svg" preserveAspectRatio="xMidYMid slice">
                <defs>
                    <pattern id="hex" x="0" y="0" width="60" height="52" patternUnits="userSpaceOnUse">
                        <polygon points="30,2 58,17 58,47 30,62 2,47 2,17" fill="none" stroke="rgba(255,255,255,0.05)" stroke-width="1"/>
                    </pattern>
                </defs>
                <rect width="440" height="760" fill="url(#hex)"/>
                <circle cx="380" cy="90" r="140" fill="none" stroke="rgba(129,140,248,0.2)" stroke-width="1"/>
                <circle cx="380" cy="90" r="85" fill="rgba(99,102,241,0.12)"/>
                <circle cx="40" cy="680" r="120" fill="none" stroke="rgba(16,185,129,0.18)" stroke-width="1"/>
                <circle cx="40" cy="680" r="65" fill="rgba(16,185,129,0.08)"/>
            </svg>

            <div class="relative z-10 flex items-center gap-3">
                <div class="h-11 w-11 rounded-xl bg-indigo-600 flex items-center justify-center shadow-lg shadow-indigo-600/30">
                    <svg class="h-6 w-6 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path d="M22 10v6M2 10l10-5 10 5-10 5z"/>
                        <path d="M6 12v5c3 3 9 3 12 0v-5"/>
                    </svg>
                </div>
                <div>
                    <div class="text-lg font-extrabold tracking-wider">SIMAK</div>
                    <div class="text-[11px] uppercase tracking-[0.2em] text-indigo-300/70 font-semibold">Portal Akademik Terpadu</div>
                </div>
            </div>

            <div class="relative z-10 my-auto py-8">
                <span class="inline-flex items-center gap-2 px-3 py-1 rounded-full text-xs font-semibold bg-white/10 text-indigo-200 border border-white/10 mb-5">
                    <span class="h-1.5 w-1.5 rounded-full bg-emerald-400"></span>
                    Mahasiswa · Dosen · Staf Akademik
                </span>
                <h2 class="text-3xl font-extrabold leading-tight tracking-tight">
                    Kelola aktivitas akademik dalam <span class="text-indigo-400">satu portal</span>.
                </h2>
                <p class="text-sm text-slate-300/75 leading-relaxed mt-4 max-w-xs">
                    Akses KRS online, jadwal perkuliahan, presensi kehadiran, penilaian, hingga cetak KHS dan transkrip akademik dengan mudah.
                </p>

                <div class="flex flex-wrap gap-2 mt-7">
                    <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full text-xs font-medium bg-white/5 border border-white/10 text-slate-200">
                        <span class="h-2 w-2 rounded-full bg-emerald-400"></span>KRS Online
                    </span>
                    <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full text-xs font-medium bg-white/5 border border-white/10 text-slate-200">
                        <span class="h-2 w-2 rounded-full bg-indigo-400"></span>Jadwal & Presensi
                    </span>
                    <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full text-xs font-medium bg-white/5 border border-white/10 text-slate-200">
                        <span class="h-2 w-2 rounded-full bg-amber-400"></span>KHS & Transkrip PDF
                    </span>
                </div>
            </div>

            <div class="relative z-10 text-xs text-slate-400/70">
                &copy; {{ date('Y') }} SIMAK · Sistem Informasi Manajemen Akademik
            </div>
        </div>

        {{-- Right / Mobile Form Panel --}}
        <div class="flex-1 flex flex-col justify-between bg-slate-50 lg:bg-white">

            {{-- Compact Brand Banner on Mobile/Tablet --}}
            <div class="lg:hidden bg-[#15132B] text-white px-6 pt-8 pb-10 rounded-b-3xl shadow-lg relative overflow-hidden">
                <div class="flex items-center gap-3 relative z-10">
                    <div class="h-10 w-10 rounded-xl bg-indigo-600 flex items-center justify-center shadow-md shadow-indigo-600/30">
                        <svg class="h-5 w-5 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path d="M22 10v6M2 10l10-5 10 5-10 5z"/>
                            <path d="M6 12v5c3 3 9 3 12 0v-5"/>
                        </svg>
                    </div>
                    <div>
                        <div class="text-base font-extrabold tracking-wider">SIMAK</div>
                        <div class="text-[10px] uppercase tracking-[0.18em] text-indigo-300/80 font-semibold">Portal Akademik</div>
                    </div>
                </div>
                <p class="mt-4 text-sm text-slate-300/90 leading-relaxed relative z-10">
                    Masuk untuk mengakses KRS, jadwal kuliah, presensi, dan nilai akademik Anda.
                </p>
            </div>

            {{-- Form Container --}}
            <div class="flex-1 flex items-center justify-center px-5 py-8 sm:px-8">
                <div class="w-full max-w-md bg-white lg:bg-transparent p-6 sm:p-8 lg:p-0 rounded-2xl shadow-sm lg:shadow-none border border-slate-200/70 lg:border-0 -mt-12 lg:mt-0 relative z-20">
                    <p class="text-xs font-bold uppercase tracking-[0.18em] text-indigo-600 mb-2">Selamat Datang</p>
                    <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight">Masuk ke SIMAK</h1>
                    <p class="text-sm text-slate-500 mt-1.5 mb-7">
                        Gunakan email akun kampus Anda (Mahasiswa, Dosen, atau Staf Akademik).
                    </p>

                    @if (session('status'))
                        <div class="mb-5 rounded-xl bg-emerald-50 border border-emerald-200 px-4 py-3 text-sm text-emerald-800">
                            {{ session('status') }}
                        </div>
                    @endif

                    <form method="POST" action="{{ route('login') }}" class="space-y-4">
                        @csrf

                        <div>
                            <label for="email" class="block text-sm font-semibold text-slate-700 mb-1.5">Email Akun</label>
                            <div class="relative">
                                <span class="absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400 pointer-events-none">
                                    <svg class="h-4.5 w-4.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                        <rect x="2" y="4" width="20" height="16" rx="2"/>
                                        <path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"/>
                                    </svg>
                                </span>
                                <input id="email" type="email" name="email" value="{{ old('email') }}"
                                       placeholder="nama@kampus.ac.id" required autofocus autocomplete="username"
                                       class="w-full min-h-[46px] pl-10 pr-4 py-2.5 rounded-xl border border-slate-200 bg-slate-50/70 focus:bg-white focus:border-indigo-600 focus:ring-2 focus:ring-indigo-500/15 outline-none text-base sm:text-sm text-slate-900 placeholder:text-slate-400 transition"/>
                            </div>
                            @error('email')
                                <p class="mt-1.5 text-xs font-medium text-rose-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="password" class="block text-sm font-semibold text-slate-700 mb-1.5">Kata Sandi</label>
                            <div class="relative">
                                <span class="absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400 pointer-events-none">
                                    <svg class="h-4.5 w-4.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                        <rect x="3" y="11" width="18" height="11" rx="2"/>
                                        <path d="M7 11V7a5 5 0 0 1 10 0v4"/>
                                    </svg>
                                </span>
                                <input id="password" type="password" name="password"
                                       placeholder="Masukkan kata sandi" required autocomplete="current-password"
                                       class="w-full min-h-[46px] pl-10 pr-11 py-2.5 rounded-xl border border-slate-200 bg-slate-50/70 focus:bg-white focus:border-indigo-600 focus:ring-2 focus:ring-indigo-500/15 outline-none text-base sm:text-sm text-slate-900 placeholder:text-slate-400 transition"/>
                                <button type="button" id="togglePassword" aria-label="Tampilkan kata sandi"
                                        class="absolute right-3 top-1/2 -translate-y-1/2 p-1.5 text-slate-400 hover:text-indigo-600 rounded-lg cursor-pointer">
                                    <svg id="eyeShow" class="h-4.5 w-4.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                        <path d="M2 12s3-7 10-7 10 7 10 7-3 7-10 7-10-7-10-7z"/>
                                        <circle cx="12" cy="12" r="3"/>
                                    </svg>
                                    <svg id="eyeHide" class="h-4.5 w-4.5 hidden" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                        <path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19"/>
                                        <line x1="1" y1="1" x2="23" y2="23"/>
                                    </svg>
                                </button>
                            </div>
                            @error('password')
                                <p class="mt-1.5 text-xs font-medium text-rose-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="flex items-center justify-between pt-1 pb-2">
                            <label for="remember_me" class="inline-flex items-center gap-2 text-sm text-slate-600 cursor-pointer select-none">
                                <input id="remember_me" type="checkbox" name="remember" class="h-4 w-4 rounded border-slate-300 text-indigo-600 focus:ring-indigo-500">
                                <span>Ingat saya</span>
                            </label>
                            @if (Route::has('password.request'))
                                <a href="{{ route('password.request') }}" class="text-sm font-semibold text-indigo-600 hover:text-indigo-700">
                                    Lupa kata sandi?
                                </a>
                            @endif
                        </div>

                        <button type="submit"
                                class="w-full min-h-[46px] px-4 py-3 rounded-xl bg-indigo-600 hover:bg-indigo-700 active:scale-[0.99] text-white font-semibold text-sm shadow-md shadow-indigo-600/20 flex items-center justify-center gap-2 transition cursor-pointer">
                            <span>Masuk ke Portal</span>
                            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14M12 5l7 7-7 7"/>
                            </svg>
                        </button>
                    </form>

                    @if (Route::has('register'))
                        <p class="mt-6 text-center text-sm text-slate-500">
                            Belum memiliki akun?
                            <a href="{{ route('register') }}" class="font-semibold text-indigo-600 hover:text-indigo-700">Daftar di sini</a>
                        </p>
                    @endif

                    <p class="mt-4 text-center text-xs text-slate-400">
                        Mengalami kendala akses? Hubungi Bagian Administrasi Akademik kampus Anda.
                    </p>
                </div>
            </div>

            <div class="lg:hidden py-4 text-center text-xs text-slate-400">
                &copy; {{ date('Y') }} SIMAK · Portal Akademik
            </div>
        </div>
    </div>

    <script>
        const pwInput = document.getElementById('password');
        const eyeShow = document.getElementById('eyeShow');
        const eyeHide = document.getElementById('eyeHide');

        document.getElementById('togglePassword').addEventListener('click', function () {
            const visible = pwInput.type === 'text';
            pwInput.type = visible ? 'password' : 'text';
            eyeShow.classList.toggle('hidden', !visible);
            eyeHide.classList.toggle('hidden', visible);
            this.setAttribute('aria-label', visible ? 'Tampilkan kata sandi' : 'Sembunyikan kata sandi');
        });
    </script>
</x-guest-layout>
