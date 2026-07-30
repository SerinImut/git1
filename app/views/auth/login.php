<div class="w-full max-w-md">
    <div class="bento-card overflow-hidden">
        <div class="p-8 sm:p-10">
            <div class="text-center mb-8">
                <img src="<?= BASEURL; ?>/logo.png" alt="SIGAP Logo" class="h-16 w-auto mx-auto mb-4 object-contain drop-shadow-sm hover:scale-105 transition-transform duration-300">
                <h2 class="text-2xl font-bold text-slate-800 tracking-tight">Selamat Datang di SIGAP</h2>
                <p class="text-sm text-slate-500 mt-2">Sistem Informasi Pengaduan & Aspirasi Siswa</p>
            </div>

            <form action="<?= BASEURL; ?>/auth/proses_login" method="POST" class="space-y-5" autocomplete="off">
                <div>
                    <label for="username" class="block text-sm font-medium text-slate-700 mb-1">Username</label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <svg class="h-5 w-5 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                            </svg>
                        </div>
                        <input id="username" name="username" type="text" autocomplete="username" required class="pl-10 block w-full border-slate-300 rounded-xl shadow-sm focus:ring-primary focus:border-primary sm:text-sm py-3 transition-colors bg-white/50 backdrop-blur-sm" placeholder="Masukkan username">
                    </div>
                </div>

                <div>
                    <label for="password" class="block text-sm font-medium text-slate-700 mb-1">Password</label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <svg class="h-5 w-5 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                            </svg>
                        </div>
                        <input id="password" name="password" type="password" autocomplete="current-password" required class="pl-10 block w-full border-slate-300 rounded-xl shadow-sm focus:ring-primary focus:border-primary sm:text-sm py-3 transition-colors bg-white/50 backdrop-blur-sm" placeholder="••••••••">
                    </div>
                </div>

                <div class="pt-2">
                    <button type="submit" class="w-full flex justify-center py-3 px-4 border border-transparent rounded-[1rem] shadow-sm text-sm font-semibold text-white bg-primary hover:opacity-90 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary transition-all duration-200 hover:-translate-y-0.5">
                        Masuk ke Akun
                    </button>
                </div>
            </form>
        </div>
        
        <div class="px-8 py-4 bg-slate-50 border-t border-slate-100 text-center">
            <p class="text-sm text-slate-600">
                Belum punya akun? 
                <a href="<?= BASEURL; ?>/auth/register" class="font-medium text-primary hover:opacity-80 hover:underline transition-all">Daftar sekarang</a>
            </p>
        </div>
    </div>
</div>