<div class="w-full max-w-md">
    <div class="bento-card overflow-hidden">
        <div class="p-8 sm:p-10">
            <div class="text-center mb-8">
                <img src="<?= BASEURL; ?>/logo.png" alt="SIGAP Logo" class="h-12 w-auto mx-auto mb-4 object-contain drop-shadow-sm hover:scale-105 transition-transform duration-300">
                <h2 class="text-2xl font-bold text-slate-800 tracking-tight">Buat Akun Siswa</h2>
                <p class="text-sm text-slate-500 mt-2">Daftar untuk mulai menyampaikan aspirasi</p>
            </div>

            <form action="<?= BASEURL; ?>/auth/proses_register" method="POST" class="space-y-4" autocomplete="off">
                <div>
                    <label for="nama" class="block text-sm font-medium text-slate-700 mb-1">Nama Lengkap</label>
                    <input id="nama" name="nama" type="text" autocomplete="off" required class="block w-full border-slate-300 rounded-xl shadow-sm focus:ring-primary focus:border-primary sm:text-sm py-2.5 px-3 transition-colors bg-white/50 backdrop-blur-sm" placeholder="Masukkan nama lengkap">
                </div>

                <div>
                    <label for="username" class="block text-sm font-medium text-slate-700 mb-1">Username</label>
                    <input id="username" name="username" type="text" autocomplete="off" required class="block w-full border-slate-300 rounded-xl shadow-sm focus:ring-primary focus:border-primary sm:text-sm py-2.5 px-3 transition-colors bg-white/50 backdrop-blur-sm" placeholder="Pilih username unik">
                </div>

                <div>
                    <label for="password" class="block text-sm font-medium text-slate-700 mb-1">Password</label>
                    <input id="password" name="password" type="password" minlength="6" autocomplete="new-password" required class="block w-full border-slate-300 rounded-xl shadow-sm focus:ring-primary focus:border-primary sm:text-sm py-2.5 px-3 transition-colors bg-white/50 backdrop-blur-sm" placeholder="Min. 6 karakter">
                </div>

                <div class="pt-4">
                    <button type="submit" class="w-full flex justify-center py-3 px-4 border border-transparent rounded-[1rem] shadow-sm text-sm font-semibold text-white bg-primary hover:opacity-90 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary transition-all duration-200 hover:-translate-y-0.5">
                        Daftar Akun
                    </button>
                </div>
            </form>
        </div>
        
        <div class="px-8 py-4 bg-slate-50 border-t border-slate-100 text-center">
            <p class="text-sm text-slate-600">
                Sudah punya akun? 
                <a href="<?= BASEURL; ?>/auth/login" class="font-medium text-primary hover:opacity-80 hover:underline transition-all">Masuk di sini</a>
            </p>
        </div>
    </div>
</div>