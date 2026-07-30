<?php
    $p = $data['pengaduan'];
    
    // Status badges mapping
    $statusClass = '';
    $statusText = '';
    $statusIcon = '';
    
    switch($p['status']) {
        case '0':
            $statusClass = 'bg-slate-100 text-slate-700 border-slate-200';
            $statusText = 'Terkirim';
            $statusIcon = '<svg class="w-4 h-4 mr-1.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 19v-8.93a2 2 0 01.89-1.664l7-4.666a2 2 0 012.22 0l7 4.666A2 2 0 0121 10.07V19M3 19a2 2 0 002 2h14a2 2 0 002-2M3 19l6.75-4.5M21 19l-6.75-4.5M3 10l6.75 4.5M21 10l-6.75 4.5m0 0l-1.14.76a2 2 0 01-2.22 0l-1.14-.76" /></svg>';
            break;
        case 'proses':
            $statusClass = 'bg-amber-100 text-amber-800 border-amber-200';
            $statusText = 'Sedang Diproses';
            $statusIcon = '<svg class="w-4 h-4 mr-1.5 animate-spin-slow" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>';
            break;
        case 'selesai':
            $statusClass = 'bg-emerald-100 text-emerald-800 border-emerald-200';
            $statusText = 'Selesai';
            $statusIcon = '<svg class="w-4 h-4 mr-1.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>';
            break;
        case 'ditolak':
            $statusClass = 'bg-rose-100 text-rose-800 border-rose-200';
            $statusText = 'Ditolak';
            $statusIcon = '<svg class="w-4 h-4 mr-1.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>';
            break;
    }
?>

<div class="max-w-4xl mx-auto">
    <div class="mb-6 flex items-center justify-between">
        <div class="flex items-center gap-3">
            <a href="<?= BASEURL; ?>/dashboard" class="inline-flex items-center justify-center w-10 h-10 rounded-xl bg-white border border-slate-200 text-slate-500 hover:bg-slate-50 hover:text-slate-700 transition-colors shadow-sm">
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                </svg>
            </a>
            <h1 class="text-2xl font-bold text-slate-800">Detail Laporan</h1>
        </div>
        
        <span class="inline-flex items-center px-3 py-1.5 rounded-full text-sm font-semibold border <?= $statusClass; ?>">
            <?= $statusIcon; ?>
            <?= $statusText; ?>
        </span>
    </div>

    <!-- Flash message -->
    <?php if(isset($_SESSION['flash'])): ?>
        <div class="mb-6 bg-emerald-50 border-l-4 border-emerald-500 p-4 rounded-r-md shadow-sm">
            <p class="text-sm text-emerald-700 font-medium">
                <?= $_SESSION['flash']; unset($_SESSION['flash']); ?>
            </p>
        </div>
    <?php endif; ?>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Kolom Kiri: Detail Laporan (Lebar 2/3) -->
        <div class="lg:col-span-2 space-y-6">
            <div class="bento-card overflow-hidden">
                <div class="p-6 sm:p-8">
                    <div class="flex items-center gap-3 mb-4">
                        <span class="bg-blue-50 text-blue-700 px-3 py-1 rounded-md text-xs font-semibold border border-blue-100 tracking-wide uppercase">
                            <?= $p['nama_kategori']; ?>
                        </span>
                        <span class="text-sm text-slate-500 flex items-center">
                            <svg class="w-4 h-4 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                            <?= date('d M Y', strtotime($p['tgl_pengaduan'])); ?>
                        </span>
                    </div>

                    <h2 class="text-xl sm:text-2xl font-bold text-slate-900 mb-4"><?= $p['judul']; ?></h2>

                    <div class="flex items-center gap-3 py-4 border-y border-slate-100 mb-6">
                        <div class="w-10 h-10 rounded-full bg-slate-100 flex items-center justify-center text-slate-500">
                            <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z" clip-rule="evenodd"></path></svg>
                        </div>
                        <div>
                            <p class="text-sm font-medium text-slate-800">
                                <?php if($p['anonim']): ?>
                                    Anonim
                                <?php else: ?>
                                    <?= $p['nama_siswa']; ?>
                                <?php endif; ?>
                            </p>
                            <p class="text-xs text-slate-500">Pelapor</p>
                        </div>
                    </div>

                    <div class="prose prose-slate prose-sm sm:prose-base max-w-none text-slate-700">
                        <p class="whitespace-pre-line leading-relaxed"><?= htmlspecialchars($p['isi_laporan']); ?></p>
                    </div>

                    <?php if($p['foto']): ?>
                        <div class="mt-8">
                            <h3 class="text-sm font-semibold text-slate-800 mb-3 flex items-center">
                                <svg class="w-4 h-4 mr-2 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                                Lampiran Foto
                            </h3>
                            <div class="border border-slate-200 overflow-hidden">
                                <img src="<?= BASEURL; ?>/uploads/<?= $p['foto']; ?>" alt="Lampiran Pengaduan" class="w-full max-h-[400px] object-cover">
                            </div>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
            
            <!-- Riwayat Tanggapan -->
            <div class="bento-card overflow-hidden">
                <div class="px-6 sm:px-8 py-5 border-b border-slate-100 bg-slate-50/50">
                    <h3 class="text-base font-bold text-slate-800">Tanggapan & Penanganan</h3>
                </div>
                
                <div class="p-6 sm:p-8">
                    <?php if(empty($data['tanggapan'])): ?>
                        <div class="text-center py-6">
                            <div class="inline-flex items-center justify-center w-12 h-12 rounded-full bg-slate-100 mb-3 text-slate-400">
                                <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"></path></svg>
                            </div>
                            <p class="text-slate-500 font-medium">Belum ada tanggapan dari admin.</p>
                            <?php if($_SESSION['user']['role'] == 'siswa' && $p['status'] == '0'): ?>
                                <p class="text-xs text-slate-400 mt-1">Laporan Anda sedang menunggu untuk diproses.</p>
                            <?php endif; ?>
                        </div>
                    <?php else: ?>
                        <div class="space-y-4">
                            <?php foreach($data['tanggapan'] as $t): ?>
                                <div class="border border-slate-200 bg-white p-4 shadow-sm">
                                    <div class="flex items-center justify-between mb-2">
                                        <span class="text-xs font-semibold uppercase tracking-wide text-slate-500">Tanggapan</span>
                                        <span class="text-xs font-medium text-slate-500 bg-slate-50 px-2 py-0.5 border border-slate-200">
                                            <?= date('d M Y', strtotime($t['tgl_tanggapan'])); ?>
                                        </span>
                                    </div>
                                    <p class="text-slate-600 text-sm whitespace-pre-line"><?= htmlspecialchars($t['tanggapan']); ?></p>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <!-- Kolom Kanan: Aksi Admin -->
        <?php if($_SESSION['user']['role'] == 'admin'): ?>
            <div class="space-y-6">
                <!-- Ubah Status -->
                <div class="bento-card overflow-hidden">
                    <div class="px-5 py-4 border-b border-slate-100 bg-slate-50/50">
                        <h3 class="text-sm font-bold text-slate-800">Update Status</h3>
                    </div>
                    <div class="p-5">
                        <form action="<?= BASEURL; ?>/pengaduan/update_status/<?= $p['id']; ?>" method="POST" class="space-y-4">
                            <select name="status" class="w-full px-3 py-2 rounded-lg border border-slate-300 focus:ring-2 focus:ring-primary focus:border-primary text-sm text-slate-700 bg-white shadow-sm">
                                <option value="0" <?= $p['status'] == '0' ? 'selected' : ''; ?>>Belum Diproses (Terkirim)</option>
                                <option value="proses" <?= $p['status'] == 'proses' ? 'selected' : ''; ?>>Sedang Diproses</option>
                                <option value="selesai" <?= $p['status'] == 'selesai' ? 'selected' : ''; ?>>Selesai</option>
                                <option value="ditolak" <?= $p['status'] == 'ditolak' ? 'selected' : ''; ?>>Ditolak</option>
                            </select>
                            <button type="submit" class="w-full bg-slate-800 hover:bg-slate-900 text-white py-2 rounded-lg text-sm font-medium transition-colors">
                                Simpan Status
                            </button>
                        </form>
                    </div>
                </div>

                <!-- Beri Tanggapan -->
                <div class="bento-card overflow-hidden">
                    <div class="px-5 py-4 border-b border-slate-100 bg-slate-50/50">
                        <h3 class="text-sm font-bold text-slate-800">Beri Tanggapan</h3>
                    </div>
                    <div class="p-5">
                        <form action="<?= BASEURL; ?>/tanggapan/proses" method="POST" class="space-y-4">
                            <input type="hidden" name="pengaduan_id" value="<?= $p['id']; ?>">
                            
                            <div>
                                <label for="tanggapan" class="sr-only">Tanggapan</label>
                                <textarea id="tanggapan" name="tanggapan" rows="4" required placeholder="Tulis tanggapan atau solusi untuk pengaduan ini..." class="w-full px-3 py-2 rounded-lg border border-slate-300 focus:ring-2 focus:ring-primary focus:border-primary text-sm text-slate-700 resize-none shadow-sm"></textarea>
                            </div>

                            <div class="bg-blue-50/50 p-3 rounded-lg border border-blue-100">
                                <label class="block text-xs font-semibold text-slate-700 mb-2">Update status sekaligus?</label>
                                <select name="status" class="w-full px-3 py-1.5 rounded-lg border border-brand-light focus:ring-2 focus:ring-primary focus:border-primary text-xs text-slate-700 bg-white">
                                    <option value="proses" <?= $p['status'] == 'proses' ? 'selected' : ''; ?>>Proses Pengaduan</option>
                                    <option value="selesai" <?= $p['status'] == 'selesai' ? 'selected' : ''; ?>>Selesaikan Pengaduan</option>
                                    <option value="ditolak" <?= $p['status'] == 'ditolak' ? 'selected' : ''; ?>>Tolak Pengaduan</option>
                                    <option value="0" <?= $p['status'] == '0' ? 'selected' : ''; ?>>Biarkan / Kembali ke Terkirim</option>
                                </select>
                            </div>

                            <button type="submit" class="w-full flex items-center justify-center gap-2 bg-primary hover:bg-blue-700 text-white py-2 rounded-lg text-sm font-medium transition-all shadow-sm">
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"></path></svg>
                                Kirim Tanggapan
                            </button>
                        </form>
                    </div>
                </div>

                <!-- Hapus Laporan -->
                <div class="bento-card overflow-hidden border border-rose-200">
                    <div class="px-5 py-4 border-b border-rose-100 bg-rose-50/60">
                        <h3 class="text-sm font-bold text-rose-700">Hapus Laporan</h3>
                    </div>
                    <div class="p-5 space-y-3">
                        <p class="text-xs text-rose-700">
                            Aksi ini akan menghapus laporan dari daftar utama dan memindahkannya ke arsip siswa. Tindakan tidak dapat dibatalkan.
                        </p>
                        <form action="<?= BASEURL; ?>/pengaduan/hapus/<?= $p['id']; ?>" method="POST" class="space-y-3">
                            <div>
                                <label for="alasan_hapus" class="block text-xs font-medium text-slate-700 mb-1">
                                    Alasan penghapusan <span class="text-slate-400 font-normal">(opsional)</span>
                                </label>
                                <textarea id="alasan_hapus" name="alasan" rows="3" placeholder="Contoh: Bahasa tidak pantas / duplikat / sudah tidak relevan." class="w-full px-3 py-2 rounded-lg border border-slate-300 focus:ring-2 focus:ring-rose-500 focus:border-rose-500 text-xs text-slate-700 resize-none"></textarea>
                            </div>
                            <button type="submit" class="w-full flex items-center justify-center gap-2 bg-rose-600 hover:bg-rose-700 text-white py-2 rounded-lg text-sm font-medium transition-all">
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                </svg>
                                Hapus Laporan
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        <?php endif; ?>
    </div>
</div>
