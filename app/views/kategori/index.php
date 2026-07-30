<div class="max-w-4xl mx-auto">
    <div class="mb-6 flex items-center justify-between">
        <div class="flex items-center gap-3">
            <a href="<?= BASEURL; ?>/dashboard" class="inline-flex items-center justify-center w-10 h-10 rounded-xl bg-white border border-slate-200 text-slate-500 hover:bg-slate-50 hover:text-slate-700 transition-colors shadow-sm">
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                </svg>
            </a>
            <div>
                <h1 class="text-2xl font-bold text-slate-800">Manajemen Kategori</h1>
                <p class="text-slate-500 mt-1 text-sm">Kelola kategori laporan yang akan tampil untuk siswa.</p>
            </div>
        </div>
    </div>

    <?php if(isset($_SESSION['flash'])): ?>
        <div class="mb-6 bg-emerald-50 border-l-4 border-emerald-500 p-4 rounded-r-md shadow-sm">
            <p class="text-sm text-emerald-700 font-medium">
                <?= $_SESSION['flash']; unset($_SESSION['flash']); ?>
            </p>
        </div>
    <?php endif; ?>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <!-- Form Tambah -->
        <div class="md:col-span-1">
            <div class="bento-card overflow-hidden sticky top-24">
                <div class="px-5 py-4 border-b border-slate-100 bg-slate-50/50">
                    <h3 class="text-base font-bold text-slate-800">Tambah Kategori</h3>
                </div>
                <div class="p-5">
                    <form action="<?= BASEURL; ?>/kategori/tambah" method="POST" class="space-y-4">
                        <div>
                            <label for="nama_kategori" class="block text-sm font-medium text-slate-700 mb-1">Nama Kategori</label>
                            <input type="text" id="nama_kategori" name="nama_kategori" required placeholder="Cth: Kebersihan" class="w-full px-4 py-2 rounded-xl border border-slate-300 focus:ring-2 focus:ring-primary focus:border-primary transition-colors text-slate-700 text-sm">
                        </div>
                        <button type="submit" class="w-full bg-primary hover:bg-blue-700 text-white py-2.5 rounded-xl text-sm font-medium transition-all shadow-sm">
                            Simpan Kategori
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <!-- Tabel List -->
        <div class="md:col-span-2">
            <div class="bento-card overflow-hidden">
                <?php if(empty($data['kategori'])): ?>
                    <div class="text-center py-10">
                        <p class="text-slate-500 font-medium">Belum ada kategori. Silakan tambahkan baru.</p>
                    </div>
                <?php else: ?>
                    <ul class="divide-y divide-slate-100">
                        <?php foreach($data['kategori'] as $index => $k): ?>
                            <li class="p-4 sm:px-6 flex items-center justify-between hover:bg-slate-50 transition-colors group">
                                <div class="flex items-center gap-3">
                                    <div class="w-8 h-8 rounded-full bg-blue-50 text-blue-600 flex items-center justify-center font-semibold text-sm border border-blue-100">
                                        <?= $index + 1; ?>
                                    </div>
                                    <span class="font-medium text-slate-800"><?= $k['nama_kategori']; ?></span>
                                </div>
                                
                                <a href="<?= BASEURL; ?>/kategori/hapus/<?= $k['id']; ?>" onclick="return confirm('Yakin ingin menghapus kategori ini? Semua pengaduan dengan kategori ini akan ikut terhapus!');" class="p-2 text-rose-500 hover:text-white hover:bg-rose-500 rounded-lg transition-colors bg-rose-50 border border-rose-100 opacity-80 group-hover:opacity-100" title="Hapus">
                                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                    </svg>
                                </a>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>
