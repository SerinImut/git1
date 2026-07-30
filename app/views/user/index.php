<div class="mb-8 flex flex-col md:flex-row md:items-end justify-between gap-4">
    <div>
        <h1 class="text-3xl font-bold text-slate-800">Kelola User</h1>
        <p class="text-slate-500 mt-1">Manajemen data akun pengguna sistem SIGAP.</p>
    </div>
</div>

<?php if(isset($_SESSION['flash'])): ?>
    <div class="mb-6 bg-emerald-50 border-l-4 border-emerald-500 p-4 shadow-sm no-print">
        <div class="flex items-center">
            <div class="flex-shrink-0">
                <svg class="h-5 w-5 text-emerald-400" viewBox="0 0 20 20" fill="currentColor">
                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                </svg>
            </div>
            <div class="ml-3">
                <p class="text-sm text-emerald-700 font-medium"><?= $_SESSION['flash']; unset($_SESSION['flash']); ?></p>
            </div>
        </div>
    </div>
<?php endif; ?>

<div class="bento-card p-6 border-0">
    <div class="flex justify-between items-center mb-4">
        <h2 class="text-lg font-bold text-slate-800 cursor-default">Daftar Pengguna Sistem</h2>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-slate-50 border-y border-slate-200 text-sm p-4 text-slate-600">
                    <th class="p-4 font-semibold rounded-tl-xl whitespace-nowrap w-16 text-center">No</th>
                    <th class="p-4 font-semibold whitespace-nowrap">Nama Lengkap</th>
                    <th class="p-4 font-semibold whitespace-nowrap">Username</th>
                    <th class="p-4 font-semibold whitespace-nowrap">Role Akses</th>
                    <th class="p-4 font-semibold rounded-tr-xl whitespace-nowrap text-right w-32">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php $no = 1; foreach($data['list_user'] as $usr): ?>
                    <tr class="border-b border-slate-100 hover:bg-slate-50/50 transition-colors">
                        <td class="p-4 text-sm text-slate-500 text-center"><?= $no++; ?></td>
                        <td class="p-4 text-sm font-semibold text-slate-800 whitespace-nowrap"><?= $usr['nama']; ?></td>
                        <td class="p-4 text-sm text-slate-600 whitespace-nowrap"><?= $usr['username']; ?></td>
                        <td class="p-4 text-sm whitespace-nowrap">
                            <span class="px-2.5 py-1 rounded-full text-xs font-semibold <?= $usr['role'] == 'admin' ? 'bg-indigo-100 text-indigo-700 border border-indigo-200' : 'bg-sky-100 text-sky-700 border border-sky-200'; ?>">
                                <?= ucfirst($usr['role']); ?>
                            </span>
                        </td>
                        <td class="p-4 text-right whitespace-nowrap">
                            <div class="flex justify-end gap-2">
                                <button type="button" 
                                        onclick="openEditNamaModal('<?= $usr['id']; ?>', '<?= htmlspecialchars($usr['nama'], ENT_QUOTES); ?>')"
                                        class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-white border border-slate-200 hover:border-slate-300 hover:bg-slate-50 rounded-lg text-sm font-medium text-slate-700 transition-colors shadow-sm">
                                    <svg class="w-4 h-4 text-slate-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                    </svg>
                                    Edit Nama
                                </button>

                                <a href="<?= BASEURL; ?>/user/hapus/<?= $usr['id']; ?>" 
                                   class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-white border border-rose-200 hover:border-rose-300 hover:bg-rose-50 rounded-lg text-sm font-medium text-rose-600 transition-colors shadow-sm"
                                   onclick="return confirm('Apakah Anda yakin ingin menghapus user ini?');">
                                    Hapus
                                </a>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<div id="editNamaModal" class="hidden fixed inset-0 z-50 flex items-center justify-center bg-slate-900/50 backdrop-blur-sm p-4">
    <div class="bg-white border border-slate-200 w-full max-w-md shadow-xl p-6 relative rounded-xl">
        <div class="flex justify-between items-center mb-5 pb-3 border-b border-slate-100">
            <h3 class="text-lg font-bold text-slate-800 flex items-center gap-2">
                <svg class="w-5 h-5 text-primary" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                </svg>
                Ubah Nama Lengkap User
            </h3>
            <button onclick="closeEditNamaModal()" class="text-slate-400 hover:text-slate-600 text-2xl font-semibold transition-colors">&times;</button>
        </div>

        <form id="formEditNama" action="" method="POST" class="space-y-4">
            <div>
                <label for="inputNamaLengkap" class="block text-xs font-semibold text-slate-500 uppercase tracking-wider mb-1">Nama Lengkap Baru</label>
                <input type="text" id="inputNamaLengkap" name="nama" required 
                       class="w-full border border-slate-300 focus:border-primary focus:ring-1 focus:ring-primary rounded-lg px-3 py-2.5 text-sm transition-all outline-none text-slate-800 font-medium">
                <p class="text-[11px] text-slate-400 mt-1">* Mengubah nama tampilan user tanpa merubah data login (username/password).</p>
            </div>

            <div class="pt-3 flex justify-end gap-3 border-t border-slate-100 mt-5">
                <button type="button" onclick="closeEditNamaModal()" class="px-4 py-2 bg-slate-100 hover:bg-slate-200 text-slate-600 text-sm font-medium transition-colors rounded-lg">Batal</button>
                <button type="submit" class="px-4 py-2 bg-primary hover:opacity-90 text-white text-sm font-medium transition-colors shadow-sm rounded-lg">Simpan Perubahan</button>
            </div>
        </form>
    </div>
</div>

<script>
function openEditNamaModal(id, namaSekarang) {
    const modal = document.getElementById('editNamaModal');
    const form = document.getElementById('formEditNama');
    const inputNama = document.getElementById('inputNamaLengkap');
    
    form.action = "<?= BASEURL; ?>/user/ubah_nama/" + id;
    inputNama.value = namaSekarang;
    modal.classList.remove('hidden');
}

function closeEditNamaModal() {
    const modal = document.getElementById('editNamaModal');
    modal.classList.add('hidden');
}

window.addEventListener('click', function(event) {
    const modal = document.getElementById('editNamaModal');
    if (event.target == modal) {
        modal.classList.add('hidden');
    }
});
</script>