<div class="mb-6 flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
    <div>
        <h1 class="text-2xl font-bold text-slate-900 tracking-tight">Laporan Rekapitulasi</h1>
        <p class="text-sm text-slate-500 mt-1">Cetak dan tinjau seluruh aspirasi serta pengaduan siswa.</p>
    </div>
    <button onclick="window.print()" class="btn-print inline-flex items-center gap-2 px-4 py-2 bg-primary hover:bg-rose-700 text-white text-sm font-semibold rounded-lg shadow-sm transition-colors no-print">
        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z" />
        </svg>
        Cetak Laporan / PDF
    </button>
</div>

<div class="bg-white border border-slate-200 rounded-xl overflow-hidden shadow-sm">
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse text-sm">
            <thead>
                <tr class="bg-slate-50 border-b border-slate-200 text-slate-600 font-semibold">
                    <th class="px-6 py-3.5">No</th>
                    <th class="px-6 py-3.5">Tanggal</th>
                    <th class="px-6 py-3.5">Pelapor</th>
                    <th class="px-6 py-3.5">Kategori</th>
                    <th class="px-6 py-3.5">Judul Pengaduan</th>
                    <th class="px-6 py-3.5">Status</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100 text-slate-700">
                <?php if(empty($data['pengaduan'])) : ?>
                <tr>
                    <td colspan="6" class="px-6 py-8 text-center text-slate-400 italic">
                        Belum ada data pengaduan masuk.
                    </td>
                </tr>
                <?php endif; ?>
                
                <?php $no = 1; foreach($data['pengaduan'] as $p) : ?>
                <tr class="hover:bg-slate-50/70 transition-colors">
                    <td class="px-6 py-4 font-medium"><?= $no++; ?></td>
                    <td class="px-6 py-4 whitespace-nowrap"><?= date('d M Y', strtotime($p['tgl_pengaduan'])); ?></td>
                    <td class="px-6 py-4 font-medium">
                        <?= ($p['anonim'] == 1) ? '<span class="text-slate-400 italic">Anonim</span>' : htmlspecialchars($p['nama_siswa']); ?>
                    </td>
                    <td class="px-6 py-4">
                        <span class="text-xs bg-slate-100 text-slate-600 px-2.5 py-1 rounded-md font-medium">
                            <?= htmlspecialchars($p['nama_kategori']); ?>
                        </span>
                    </td>
                    <td class="px-6 py-4 max-w-xs truncate font-medium text-slate-900">
                        <?= htmlspecialchars($p['judul']); ?>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <?php if($p['status'] == '0') : ?>
                            <span class="inline-flex items-center text-xs font-semibold bg-slate-100 text-slate-600 px-2.5 py-1 rounded-full">Terkirim</span>
                        <?php elseif($p['status'] == 'proses') : ?>
                            <span class="inline-flex items-center text-xs font-semibold bg-amber-50 text-amber-700 px-2.5 py-1 rounded-full">Diproses</span>
                        <?php elseif($p['status'] == 'selesai') : ?>
                            <span class="inline-flex items-center text-xs font-semibold bg-emerald-50 text-emerald-700 px-2.5 py-1 rounded-full">Selesai</span>
                        <?php elseif($p['status'] == 'ditolak') : ?>
                            <span class="inline-flex items-center text-xs font-semibold bg-rose-50 text-rose-700 px-2.5 py-1 rounded-full">Ditolak</span>
                        <?php endif; ?>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>