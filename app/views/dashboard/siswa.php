<?php if (isset($_SESSION['flash'])): ?>
    <div id="flash-alert" class="mb-4 p-4 bg-emerald-50 border border-emerald-200 text-emerald-800 flex justify-between items-center shadow-sm">
        <div class="flex items-center gap-2 text-sm font-medium">
            <svg class="w-5 h-5 text-emerald-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
            </svg>
            <span><?= $_SESSION['flash']; ?></span>
        </div>
        <button onclick="document.getElementById('flash-alert').remove()" class="text-emerald-500 hover:text-emerald-700 text-sm font-bold">×</button>
    </div>
    <?php unset($_SESSION['flash']); ?>
<?php endif; ?>

<div class="relative bg-white border border-slate-200 p-4 sm:p-8 mb-6 sm:mb-8 overflow-hidden shadow-sm">
    <div class="absolute top-0 right-0 -mr-16 -mt-16 w-64 h-64 bg-slate-50 opacity-50 blur-3xl"></div>
    <div class="absolute bottom-0 left-0 -ml-10 -mb-10 w-40 h-40 bg-primary opacity-5 blur-2xl"></div>
    <div class="absolute top-10 right-20 w-12 h-12 border-2 border-slate-100 opacity-50"></div>
    
    <div class="relative z-10 flex flex-col md:flex-row justify-between items-start md:items-center gap-6">
        <div>
            <div class="flex items-center gap-3 mb-2">
                <span class="text-slate-500 font-medium text-sm tracking-wide">SIGAP DASHBOARD</span>
            </div>
            <h1 class="text-2xl md:text-3xl lg:text-4xl font-bold mb-2 text-slate-900">Selamat Datang, <?= explode(' ', $_SESSION['user']['nama'])[0]; ?></h1>
            <p class="text-slate-500 max-w-xl text-sm md:text-base leading-relaxed">Pantau status laporan, sampaikan aspirasi, dan lihat perkembangan tindak lanjut sekolah secara real-time.</p>
        </div>
        
        <div class="flex flex-col sm:flex-row gap-3 w-full sm:w-auto z-20">
            <button onclick="toggleProfileModal()" class="group flex items-center justify-center gap-3 bg-white border border-slate-300 hover:bg-slate-50 text-slate-700 px-5 py-3 font-medium transition-all shadow-sm w-full sm:w-auto">
                <span class="bg-slate-100 p-1.5 group-hover:bg-slate-200 transition-colors">
                    <svg class="w-5 h-5 text-slate-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z" />
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                    </svg>
                </span>
                <span>Ubah Profil</span>
            </button>

            <a href="<?= BASEURL; ?>/pengaduan/input" class="group flex items-center justify-center gap-3 bg-primary hover:bg-rose-600 text-white px-5 py-3 font-medium transition-all shadow-md hover:shadow-lg hover:shadow-primary/25 w-full sm:w-auto">
                <span class="bg-white/20 p-1.5 group-hover:bg-white/30 transition-colors">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                    </svg>
                </span>
                <span>Buat Laporan</span>
            </a>
        </div>
    </div>
    
    <div class="grid grid-cols-2 sm:grid-cols-3 gap-6 mt-8 pt-8 border-t border-slate-100">
        <div class="flex items-center gap-3 sm:gap-4">
            <div class="relative w-10 h-10 sm:w-12 sm:h-12 flex items-center justify-center flex-shrink-0">
                <svg class="w-10 h-10 sm:w-12 sm:h-12 text-slate-100 absolute" viewBox="0 0 36 36">
                    <path class="text-slate-100" d="M18 2.0845 a 15.9155 15.9155 0 0 1 0 31.831 a 15.9155 15.9155 0 0 1 0 -31.831" fill="none" stroke="currentColor" stroke-width="3" />
                    <path class="text-slate-400" stroke-dasharray="<?= $data['terkirim'] ? '100' : '0'; ?>, 100" d="M18 2.0845 a 15.9155 15.9155 0 0 1 0 31.831 a 15.9155 15.9155 0 0 1 0 -31.831" fill="none" stroke="currentColor" stroke-width="3" />
                </svg>
                <span class="font-bold text-xs sm:text-sm text-slate-600"><?= $data['terkirim']; ?></span>
            </div>
            <div>
                <p class="text-[10px] sm:text-xs text-slate-400 uppercase tracking-wider font-semibold">Terkirim</p>
                <p class="hidden xs:block text-[10px] sm:text-xs text-slate-500">Menunggu respons</p>
            </div>
        </div>
        
        <div class="flex items-center gap-3 sm:gap-4">
             <div class="relative w-10 h-10 sm:w-12 sm:h-12 flex items-center justify-center flex-shrink-0">
                <svg class="w-10 h-10 sm:w-12 sm:h-12 text-slate-100 absolute" viewBox="0 0 36 36">
                    <path class="text-slate-100" d="M18 2.0845 a 15.9155 15.9155 0 0 1 0 31.831 a 15.9155 15.9155 0 0 1 0 -31.831" fill="none" stroke="currentColor" stroke-width="3" />
                    <path class="text-amber-500" stroke-dasharray="<?= $data['proses'] ? '100' : '0'; ?>, 100" d="M18 2.0845 a 15.9155 15.9155 0 0 1 0 31.831 a 15.9155 15.9155 0 0 1 0 -31.831" fill="none" stroke="currentColor" stroke-width="3" />
                </svg>
                <span class="font-bold text-xs sm:text-sm text-amber-600"><?= $data['proses']; ?></span>
            </div>
            <div>
                <p class="text-[10px] sm:text-xs text-amber-500 uppercase tracking-wider font-semibold">Diproses</p>
                <p class="hidden xs:block text-[10px] sm:text-xs text-slate-500">Sedang ditindaklanjuti</p>
            </div>
        </div>
        
        <div class="flex items-center gap-3 sm:gap-4 col-span-2 sm:col-span-1 border-t sm:border-t-0 pt-4 sm:pt-0 mt-2 sm:mt-0">
             <div class="relative w-10 h-10 sm:w-12 sm:h-12 flex items-center justify-center flex-shrink-0">
                <svg class="w-10 h-10 sm:w-12 sm:h-12 text-slate-100 absolute" viewBox="0 0 36 36">
                    <path class="text-slate-100" d="M18 2.0845 a 15.9155 15.9155 0 0 1 0 31.831 a 15.9155 15.9155 0 0 1 0 -31.831" fill="none" stroke="currentColor" stroke-width="3" />
                    <path class="text-emerald-500" stroke-dasharray="<?= $data['selesai'] ? '100' : '0'; ?>, 100" d="M18 2.0845 a 15.9155 15.9155 0 0 1 0 31.831 a 15.9155 15.9155 0 0 1 0 -31.831" fill="none" stroke="currentColor" stroke-width="3" />
                </svg>
                <span class="font-bold text-xs sm:text-sm text-emerald-600"><?= $data['selesai']; ?></span>
            </div>
            <div>
                <p class="text-[10px] sm:text-xs text-emerald-500 uppercase tracking-wider font-semibold">Selesai</p>
                <p class="hidden xs:block text-[10px] sm:text-xs text-slate-500">Kasus ditutup</p>
            </div>
        </div>
    </div>
</div>

<div class="mb-8">
    <h2 class="text-lg font-bold text-slate-800 mb-4 px-1">Ringkasan Aktivitas</h2>
    <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
        <div class="bg-white border border-slate-200 p-5 hover:shadow-md transition-shadow cursor-default group shadow-sm">
            <div class="flex justify-between items-start mb-4">
                <div class="p-2.5 bg-slate-50 text-slate-600 group-hover:bg-slate-100 transition-colors">
                    <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                    </svg>
                </div>
                <span class="text-2xl font-bold text-slate-800"><?= $data['terkirim']; ?></span>
            </div>
            <h3 class="font-semibold text-slate-800 mb-1">Laporan Terkirim</h3>
            <p class="text-sm text-slate-500">Laporan baru yang belum ditinjau oleh admin.</p>
        </div>

        <div class="bg-white border border-slate-200 p-5 hover:shadow-md transition-shadow cursor-default group shadow-sm">
            <div class="flex justify-between items-start mb-4">
                <div class="p-2.5 bg-amber-50 text-amber-600 group-hover:bg-amber-100 transition-colors">
                    <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </div>
                <span class="text-2xl font-bold text-slate-800"><?= $data['proses']; ?></span>
            </div>
            <h3 class="font-semibold text-slate-800 mb-1">Sedang Diproses</h3>
            <p class="text-sm text-slate-500">Laporan yang sedang dalam penanganan sekolah.</p>
        </div>

        <div class="bg-white border border-slate-200 p-5 hover:shadow-md transition-shadow cursor-default group shadow-sm">
            <div class="flex justify-between items-start mb-4">
                <div class="p-2.5 bg-emerald-50 text-emerald-600 group-hover:bg-emerald-100 transition-colors">
                    <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </div>
                <span class="text-2xl font-bold text-slate-800"><?= $data['selesai']; ?></span>
            </div>
            <h3 class="font-semibold text-slate-800 mb-1">Laporan Selesai</h3>
            <p class="text-sm text-slate-500">Masalah yang telah diselesaikan atau ditutup.</p>
        </div>
    </div>
</div>

<div class="bg-white border border-slate-200 shadow-sm overflow-hidden">
    <div class="border-b border-slate-100 px-4 sm:px-6">
        <div class="flex items-center justify-between">
            <div class="flex">
                <?php $activeTab = isset($data['tab']) ? $data['tab'] : 'riwayat'; ?>
                <a href="<?= BASEURL; ?>/dashboard?tab=riwayat"
                   class="px-4 py-3 text-sm font-semibold border-b-2 <?= $activeTab === 'riwayat' ? 'border-primary text-slate-900' : 'border-transparent text-slate-500 hover:text-slate-700'; ?>">
                     Riwayat Laporan
                </a>
                <a href="<?= BASEURL; ?>/dashboard?tab=arsip"
                   class="px-4 py-3 text-sm font-semibold border-b-2 flex items-center gap-2 <?= $activeTab === 'arsip' ? 'border-primary text-slate-900' : 'border-transparent text-slate-500 hover:text-slate-700'; ?>">
                     Arsip & Notifikasi
                    <?php if(!empty($data['arsip_unread'])): ?>
                        <span class="inline-flex items-center justify-center px-2 py-0.5 text-[11px] font-semibold rounded-full bg-primary text-white">
                            <?= $data['arsip_unread']; ?>
                        </span>
                    <?php endif; ?>
                </a>
            </div>
        </div>
    </div>

    <?php if($activeTab === 'riwayat'): ?>
        <?php if(empty($data['pengaduan'])): ?>
            <div class="p-10 text-center bg-slate-50 border-t border-slate-100">
                <svg class="w-12 h-12 text-slate-400 mx-auto mb-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                </svg>
                <p class="text-slate-500 font-medium">Belum ada laporan yang dibuat.</p>
            </div>
        <?php else: ?>
            <div class="overflow-x-auto scrollbar-thin scrollbar-thumb-slate-200">
                <table class="w-full text-left border-collapse min-w-[700px]">
                    <thead>
                        <tr class="bg-slate-50 border-y border-slate-200 text-xs uppercase tracking-wider text-slate-500">
                            <th class="p-4 font-bold whitespace-nowrap">Tanggal</th>
                            <th class="p-4 font-bold whitespace-nowrap">Kategori</th>
                            <th class="p-4 font-bold w-1/3">Judul</th>
                            <th class="p-4 font-bold whitespace-nowrap">Status</th>
                            <th class="p-4 font-bold text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        <?php foreach($data['pengaduan'] as $p): ?>
                            <tr class="hover:bg-slate-50 transition-colors group">
                                <td class="p-4 text-sm text-slate-600 whitespace-nowrap"><?= date('d M Y', strtotime($p['tgl_pengaduan'])); ?></td>
                                <td class="p-4 text-sm whitespace-nowrap">
                                    <span class="bg-blue-50 text-blue-700 px-2.5 py-1 text-xs font-medium border border-blue-100">
                                        <?= $p['nama_kategori']; ?>
                                    </span>
                                </td>
                                <td class="p-4 text-sm font-medium text-slate-800">
                                    <?= $p['judul']; ?>
                                    <?php if($p['anonim']): ?>
                                        <span class="ml-2 inline-flex items-center px-1.5 py-0.5 text-[10px] font-medium bg-slate-100 text-slate-500 border border-slate-200" title="Dilaporkan Anonim">
                                            <svg class="w-3 h-3 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21"></path></svg>
                                            Anonim
                                        </span>
                                    <?php endif; ?>
                                </td>
                                <td class="p-4">
                                    <?php
                                        $statusClass = '';
                                        $statusText = '';
                                        switch($p['status']) {
                                            case '0':
                                                $statusClass = 'bg-slate-100 text-slate-700 border-slate-200';
                                                $statusText = 'Terkirim';
                                                break;
                                            case 'proses':
                                                $statusClass = 'bg-amber-100 text-amber-800 border-amber-200';
                                                $statusText = 'Diproses';
                                                break;
                                            case 'selesai':
                                                $statusClass = 'bg-emerald-100 text-emerald-800 border-emerald-200';
                                                $statusText = 'Selesai';
                                                break;
                                            case 'ditolak':
                                                $statusClass = 'bg-rose-100 text-rose-800 border-rose-200';
                                                $statusText = 'Ditolak';
                                                break;
                                        }
                                    ?>
                                    <span class="px-2.5 py-1 text-xs font-semibold border <?= $statusClass; ?>">
                                        <?= $statusText; ?>
                                    </span>
                                </td>
                                <td class="p-4 text-right">
                                    <a href="<?= BASEURL; ?>/pengaduan/detail/<?= $p['id']; ?>" class="inline-flex items-center justify-center p-2 text-primary hover:bg-blue-50 transition-colors opacity-70 group-hover:opacity-100" title="Lihat Detail">
                                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                        </svg>
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    <?php else: ?>
        <?php if(empty($data['arsip_pengaduan'])): ?>
            <div class="p-10 text-center bg-slate-50 border-t border-slate-100">
                <svg class="w-12 h-12 text-slate-400 mx-auto mb-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6 6 0 10-12 0v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" />
                </svg>
                <p class="text-slate-500 font-medium">Belum ada arsip atau notifikasi perubahan.</p>
            </div>
        <?php else: ?>
            <div class="divide-y divide-slate-100">
                <?php foreach($data['arsip_pengaduan'] as $a): ?>
                    <div class="p-4 sm:p-5 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                        <div>
                            <?php if(!empty($a['masih_ada'])): ?>
                                <p class="text-sm font-semibold text-slate-800">
                                    Laporan "<span class="text-primary"><?= htmlspecialchars($a['judul']); ?></span>" mendapat pembaruan.
                                </p>
                            <?php else: ?>
                                <p class="text-sm font-semibold text-slate-800">
                                    Laporan "<span class="text-primary"><?= htmlspecialchars($a['judul']); ?></span>" telah dihapus oleh admin.
                                </p>
                            <?php endif; ?>

                            <?php if(!empty($a['alasan'])): ?>
                                <p class="text-xs text-slate-600 mt-1"> 
                                    alasan : <?= nl2br(htmlspecialchars($a['alasan'])); ?>
                                </p>
                            <?php else: ?>
                                <p class="text-xs text-slate-500 mt-1">
                                    Tidak ada alasan
                                </p>
                            <?php endif; ?>
                        </div>
                        <div class="text-xs text-slate-500 whitespace-nowrap">
                            <?= date('d M Y', strtotime($a['tgl_arsip'])); ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    <?php endif; ?>
</div>


<script>
function toggleProfileModal() {
    const modal = document.getElementById('profileModal');
    if(modal.classList.contains('hidden')) {
        modal.classList.remove('hidden');
    } else {
        modal.classList.add('hidden');
    }
}

// Menutup modal jika user tidak sengaja mengklik area background luar modal
window.onclick = function(event) {
    const modal = document.getElementById('profileModal');
    if (event.target == modal) {
        modal.classList.add('hidden');
    }
}
</script>