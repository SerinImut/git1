<div class="mb-8 flex flex-col md:flex-row md:items-end justify-between gap-4">
    <div>
        <h1 class="text-3xl font-bold text-slate-800">Dashboard Admin</h1>
        <p class="text-slate-500 mt-1">Kelola dan tanggapi laporan siswa.</p>
    </div>
    <div class="flex gap-3">
        <a href="<?= BASEURL; ?>/kategori" class="inline-flex items-center gap-2 bg-white border border-slate-300 hover:bg-slate-50 text-slate-700 px-4 py-2.5 rounded-xl font-medium transition-all shadow-sm">
            <svg class="w-5 h-5 text-slate-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z" />
            </svg>
            Kelola Kategori
        </a>
    </div>
</div>

<div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
    <div class="bento-card border-l-4 border-slate-400 p-6 relative overflow-hidden group">
        <div class="absolute -right-6 -top-6 text-slate-100 group-hover:scale-110 transition-transform duration-500">
            <svg class="w-32 h-32" fill="currentColor" viewBox="0 0 20 20"><path d="M2.003 5.884L10 9.882l7.997-3.998A2 2 0 0016 4H4a2 2 0 00-1.997 1.884z"></path><path d="M18 8.118l-8 4-8-4V14a2 2 0 002 2h12a2 2 0 002-2V8.118z"></path></svg>
        </div>
        <div class="relative z-10">
            <p class="text-sm font-medium text-slate-500 uppercase tracking-wider mb-1">Masuk / Terkirim</p>
            <h3 class="text-3xl font-bold text-slate-800"><?= isset($data['terkirim']) ? $data['terkirim'] : 0; ?></h3>
        </div>
    </div>

    <div class="bento-card border-l-4 border-amber-400 p-6 relative overflow-hidden group">
        <div class="absolute -right-6 -top-6 text-amber-50 group-hover:scale-110 transition-transform duration-500"><svg class="w-32 h-32" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M11.49 3.17c-.38-1.56-2.6-1.56-2.98 0a1.532 1.532 0 01-2.286.948c-1.372-.836-2.942.734-2.106 2.106.54.886.061 2.042-.947 2.287-1.561.379-1.561 2.6 0 2.978a1.532 1.532 0 01.947 2.287c-.836 1.372.734 2.942 2.106 2.106a1.532 1.532 0 012.287.947c.379 1.561 2.6 1.561 2.978 0a1.533 1.533 0 012.287-.947c1.372.836 2.942-.734 2.106-2.106a1.533 1.533 0 01.947-2.287c1.561-.379 1.561-2.6 0-2.978a1.532 1.532 0 01-.947-2.287c.836-1.372-.734-2.942-2.106-2.106a1.532 1.532 0 01-2.287-.947zM10 13a3 3 0 100-6 3 3 0 000 6z" clip-rule="evenodd"></path></svg></div>
        <div class="relative z-10">
            <p class="text-sm font-medium text-slate-500 uppercase tracking-wider mb-1">Sedang Diproses</p>
            <h3 class="text-3xl font-bold text-slate-800"><?= isset($data['proses']) ? $data['proses'] : 0; ?></h3>
        </div>
    </div>

    <div class="bento-card border-l-4 border-emerald-400 p-6 relative overflow-hidden group">
        <div class="absolute -right-6 -top-6 text-emerald-50 group-hover:scale-110 transition-transform duration-500"><svg class="w-32 h-32" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path></svg></div>
        <div class="relative z-10">
            <p class="text-sm font-medium text-slate-500 uppercase tracking-wider mb-1">Selesai/Ditolak</p>
            <h3 class="text-3xl font-bold text-slate-800"><?= isset($data['selesai']) ? $data['selesai'] : 0; ?></h3>
        </div>
    </div>
</div>

<div class="bento-card p-6 border-0">
    <div class="flex justify-between items-center mb-4">
        <h2 class="text-lg font-bold text-slate-800 cursor-default">Semua Laporan Pengaduan</h2>
    </div>
    
    <?php if(empty($data['pengaduan'])): ?>
        <div class="text-center py-10 bg-slate-50 rounded-xl border border-dashed border-slate-300">
            <p class="text-slate-500 font-medium">Belum ada laporan yang masuk.</p>
        </div>
    <?php else: ?>
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-50 border-y border-slate-200 text-sm p-4 text-slate-600">
                        <th class="p-4 font-semibold rounded-tl-xl whitespace-nowrap">Tanggal</th>
                        <th class="p-4 font-semibold whitespace-nowrap">Pelapor</th>
                        <th class="p-4 font-semibold w-1/3">Judul</th>
                        <th class="p-4 font-semibold whitespace-nowrap">Status</th>
                        <th class="p-4 font-semibold text-right rounded-tr-xl">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    <?php foreach($data['pengaduan'] as $p): ?>
                        <tr class="hover:bg-slate-50 transition-colors group">
                            <td class="p-4 text-sm text-slate-600 whitespace-nowrap"><?= date('d M Y', strtotime($p['tgl_pengaduan'])); ?></td>
                            <td class="p-4 text-sm font-medium text-slate-700 whitespace-nowrap">
                                <?php if($p['anonim']): ?>
                                    <span class="text-slate-500 italic flex items-center gap-1" title="Dilaporkan Anonim">
                                        <svg class="w-4 h-4 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21"></path></svg>
                                        Anonim
                                    </span>
                                <?php else: ?>
                                    <?= $p['nama_siswa']; ?>
                                <?php endif; ?>
                            </td>
                            <td class="p-4 text-sm text-slate-800">
                                <?= $p['judul']; ?>
                                <span class="block text-xs text-slate-500 mt-1"><?= $p['nama_kategori']; ?></span>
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
                                <span class="px-2.5 py-1 rounded-full text-xs font-semibold border <?= $statusClass; ?>">
                                    <?= $statusText; ?>
                                </span>
                            </td>
                            <td class="p-4 text-right">
                                <a href="<?= BASEURL; ?>/pengaduan/detail/<?= $p['id']; ?>" class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-white border border-slate-200 hover:border-slate-300 hover:bg-slate-50 rounded-lg text-sm font-medium text-slate-600 transition-colors shadow-sm">
                                    Tanggapi
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</div>