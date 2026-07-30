<div class="max-w-3xl mx-auto">
    <div class="mb-6 flex items-center gap-3">
        <a href="<?= BASEURL; ?>/dashboard" class="inline-flex items-center justify-center w-10 h-10 rounded-xl bg-white border border-slate-200 text-slate-500 hover:bg-slate-50 hover:text-slate-700 transition-colors shadow-sm">
            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
            </svg>
        </a>
        <div>
            <h1 class="text-2xl font-bold text-slate-800">Tulis Laporan / Aspirasi</h1>
        </div>
    </div>

    <!-- Flash message untuk error dari proses input jika ada -->
    <?php if(isset($_SESSION['flash'])): ?>
        <div class="mb-6 bg-rose-50 border-l-4 border-rose-500 p-4 rounded-r-md shadow-sm">
            <p class="text-sm text-rose-700 font-medium">
                <?= $_SESSION['flash']; unset($_SESSION['flash']); ?>
            </p>
        </div>
    <?php endif; ?>

    <div class="bento-card overflow-hidden">
        <div class="p-6 sm:p-8">
            <form action="<?= BASEURL; ?>/pengaduan/proses_input" method="POST" enctype="multipart/form-data" class="space-y-6">
                
                <div>
                    <label for="judul" class="block text-sm font-medium text-slate-700 mb-1">Judul Laporan</label>
                    <input type="text" id="judul" name="judul" required placeholder="Contoh: Lampu Kelas XI-A Mati" class="w-full px-4 py-2.5 rounded-lg border border-slate-300 focus:ring-2 focus:ring-primary focus:border-primary transition-colors text-slate-700">
                </div>

                <div>
                    <label for="kategori_id" class="block text-sm font-medium text-slate-700 mb-1">Kategori</label>
                    <div class="relative">
                        <select id="kategori_id" name="kategori_id" required class="w-full px-4 py-2.5 rounded-lg border border-slate-300 focus:ring-2 focus:ring-primary focus:border-primary transition-colors text-slate-700 appearance-none bg-white">
                            <option value="" disabled selected>Pilih Kategori</option>
                            <?php foreach($data['kategori'] as $k): ?>
                                <option value="<?= $k['id']; ?>"><?= $k['nama_kategori']; ?></option>
                            <?php endforeach; ?>
                        </select>
                        <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-4 text-slate-500">
                            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                        </div>
                    </div>
                </div>

                <div>
                    <label for="isi_laporan" class="block text-sm font-medium text-slate-700 mb-1">Isi Laporan / Aspirasi</label>
                    <textarea id="isi_laporan" name="isi_laporan" rows="6" required placeholder="Jelaskan secara detail masalah atau aspirasi Anda..." class="w-full px-4 py-3 rounded-lg border border-slate-300 focus:ring-2 focus:ring-primary focus:border-primary transition-colors text-slate-700 resize-none"></textarea>
                </div>

                <div>
                    <label for="foto" class="block text-sm font-medium text-slate-700 mb-1">Lamping Foto <span class="text-slate-400 font-normal">(Opsional)</span></label>
                    <div class="mt-1 flex justify-center">
                        <label for="foto" class="w-full px-6 pt-5 pb-6 border-2 border-slate-300 border-dashed rounded-lg bg-slate-50 hover:bg-slate-100 transition-colors cursor-pointer">
                            <div class="space-y-1 text-center">
                                <svg class="mx-auto h-12 w-12 text-slate-400" stroke="currentColor" fill="none" viewBox="0 0 48 48" aria-hidden="true">
                                    <path d="M28 8H12a4 4 0 00-4 4v20m32-12v8m0 0v8a4 4 0 01-4 4H12a4 4 0 01-4-4v-4m32-4l-3.172-3.172a4 4 0 00-5.656 0L28 28M8 32l9.172-9.172a4 4 0 015.656 0L28 28m0 0l4 4m4-24h8m-4-4v8m-12 4h.02" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                                </svg>
                                <div class="flex text-sm text-slate-600 justify-center">
                                    <span class="relative bg-white rounded-md font-medium text-primary hover:text-blue-600 px-1">
                                        Upload file
                                    </span>
                                    <p class="pl-1">atau drag and drop</p>
                                </div>
                                <p class="text-xs text-slate-500">PNG, JPG, up to 2MB</p>
                                <!-- Script sederhana untuk preview nama file yang dipilih -->
                                <p id="file-name-preview" class="text-xs font-semibold text-primary mt-2 hidden"></p>
                            </div>
                        </label>
                        <input id="foto" name="foto" type="file" class="sr-only" accept="image/jpeg, image/png, image/jpg">
                    </div>
                </div>

                <div class="bg-indigo-50 border border-indigo-100 p-4 rounded-lg flex items-start gap-3">
                    <div class="flex items-center h-5 mt-0.5">
                        <input id="anonim" name="anonim" type="checkbox" class="focus:ring-indigo-500 h-4 w-4 text-indigo-600 border-slate-300 rounded cursor-pointer">
                    </div>
                    <div class="flex-1">
                        <label for="anonim" class="font-medium text-indigo-900 cursor-pointer">Kirim sebagai Anonim</label>
                        <p class="text-sm text-indigo-700 mt-1">Identitas (nama) Anda tidak akan ditampilkan kepada publik atau admin lain.</p>
                    </div>
                </div>

                <div class="pt-4 border-t border-slate-100 flex justify-end gap-3">
                    <a href="<?= BASEURL; ?>/dashboard" class="px-5 py-2.5 bg-white border border-slate-300 text-slate-700 rounded-lg hover:bg-slate-50 transition-colors font-medium">Batal</a>
                    <button type="submit" class="px-6 py-2.5 bg-primary text-white rounded-lg hover:bg-blue-700 focus:ring-4 focus:ring-blue-100 transition-all font-medium flex items-center gap-2">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"></path></svg>
                        Kirim Laporan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    // Preview selected file name
    document.getElementById('foto').addEventListener('change', function(e) {
        if(e.target.files.length > 0) {
            const preview = document.getElementById('file-name-preview');
            preview.textContent = 'File terpilih: ' + e.target.files[0].name;
            preview.classList.remove('hidden');
        }
    });
</script>
