<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $data['judul']; ?></title>
    <link rel="icon" type="image/x-icon" href="<?= BASEURL; ?>/favicon.ico">
    <link rel="shortcut icon" href="<?= BASEURL; ?>/favicon.ico" type="image/x-icon">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Inter', 'system-ui', 'sans-serif'],
                    },
                    colors: {
                        primary: '#F7003C', // Electric Crimson
                        secondary: '#475569', // slate-600
                        accent: '#0f172a', // slate-900 (neutral dark)
                    },
                    borderRadius: {
                        '4xl': '2rem',
                        '5xl': '2.5rem',
                    }
                }
            }
        }
    </script>
    <style>
        .glass {
            background: rgba(255, 255, 255, 0.85);
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
            border: 1px solid rgba(255, 255, 255, 0.4);
        }
        .bento-card {
            background-color: #0000FF;
            border-radius: 0.5rem;
            border: 1px solid rgba(226, 232, 240, 0.9);
            box-shadow: 0 1px 2px rgba(16, 24, 40, 0.05), 0 8px 24px rgba(16, 24, 40, 0.08);
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }
        .bento-card:hover {
            box-shadow: 0 2px 4px rgba(16, 24, 40, 0.06), 0 12px 32px rgba(16, 24, 40, 0.12);
            transform: translateY(-1px);
        }
        .bento-grid {
            display: grid;
            grid-template-columns: repeat(1, minmax(0, 1fr));
            gap: 1.5rem;
        }
        @media (min-width: 768px) {
            .bento-grid {
                grid-template-columns: repeat(3, minmax(0, 1fr));
            }
        }
        .js-hidden { display: none !important; }
        .transition-opacity-scale {
            transition-property: opacity, transform;
            transition-timing-function: cubic-bezier(0.4, 0, 0.2, 1);
        }
        .transition-transform {
            transition-property: transform;
            transition-timing-function: cubic-bezier(0.4, 0, 0.2, 1);
        }
        .mobile-menu-overlay { z-index: 9998; }
        .mobile-menu-sidebar { z-index: 9999; }
        .fade-in { animation: fadeIn 0.5s ease-out; }
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(12px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .hamburger-line { transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1); }
        .menu-open .line-1 { transform: translateY(8px) rotate(45deg); }
        .menu-open .line-2 { opacity: 0; transform: translateX(10px); }
        .menu-open .line-3 { transform: translateY(-8px) rotate(-45deg); }
        @media print {
            aside, header, .btn-print, .no-print { display: none !important; }
            main { width: 100% !important; padding: 0 !important; }
        }
    </style>
</head>
<body class="bg-[#FAFAFA] text-slate-800 font-sans antialiased">

<?php if(isset($_SESSION['user'])): ?>
<div class="h-screen flex overflow-hidden bg-[#FAFAFA]">
    <aside class="hidden md:flex md:flex-col w-64 border-r border-slate-200 bg-white no-print">
        <div class="h-16 flex items-center px-5 border-b border-slate-200">
            <a href="<?= BASEURL; ?>/dashboard" class="flex items-center gap-2">
                <img src="<?= BASEURL; ?>/logo.png" alt="SIGAP Logo" class="h-7 w-auto object-contain">
            </a>
        </div>
        <nav class="flex-1 px-3 py-4 text-sm space-y-1">
            <a href="<?= BASEURL; ?>/dashboard" class="flex items-center gap-2 px-3 py-2 text-slate-700 hover:bg-slate-50 hover:text-slate-900 transition-colors">
                <svg class="w-4 h-4 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0h6" />
                </svg>
                <span>Dashboard</span>
            </a>
            
            <?php if($_SESSION['user']['role'] === 'admin'): ?>
                <a href="<?= BASEURL; ?>/laporan" class="flex items-center gap-2 px-3 py-2 text-slate-700 hover:bg-slate-50 hover:text-slate-900 transition-colors">
                    <svg class="w-4 h-4 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                    </svg>
                    <span>Laporan Pengaduan</span>
                </a>

                <a href="<?= BASEURL; ?>/kategori" class="flex items-center gap-2 px-3 py-2 text-slate-700 hover:bg-slate-50 hover:text-slate-900 transition-colors">
                    <svg class="w-4 h-4 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 6h16M4 12h8m-8 6h16" />
                    </svg>
                    <span>Kelola Kategori</span>
                </a>

                <a href="<?= BASEURL; ?>/user" class="flex items-center gap-2 px-3 py-2 text-slate-700 hover:bg-slate-50 hover:text-slate-900 transition-colors">
                    <svg class="w-4 h-4 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                    </svg>
                    <span>Kelola User</span>
                </a>
            <?php endif; ?>

 <?php if($_SESSION['user']['role'] === 'siswa'): ?>
    <a href="<?= BASEURL; ?>/pengaduan/input" class="flex items-center gap-2 px-3 py-2 text-slate-700 hover:bg-slate-50 hover:text-slate-900 transition-colors">
        <svg class="w-4 h-4 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 4v16m8-8H4" />
        </svg>
        <span>Buat Laporan</span>
    </a>
    
    <button type="button" onclick="toggleProfileModal()" class="w-full flex items-center gap-2 px-3 py-2 text-slate-700 hover:bg-slate-50 hover:text-slate-900 transition-colors text-left">
        <svg class="w-4 h-4 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
            <path stroke-linecap="round" stroke-linejoin="round" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z" />
            <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0z" />
        </svg>
        <span>Ubah Profile</span>
    </button>
<?php endif; ?>
        </nav>
        <div class="px-4 py-4 border-t border-slate-200">
            <div class="mb-3 text-xs text-slate-400 uppercase tracking-wide">
                <?= $_SESSION['user']['role']; ?>
            </div>
            <a href="<?= BASEURL; ?>/auth/logout" class="inline-flex items-center justify-center w-full px-3 py-2 text-sm font-medium text-rose-600 border border-rose-100 hover:bg-rose-50 hover:text-rose-700 transition-colors">
                <svg class="w-4 h-4 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a2 2 0 01-2 2H5a2 2 0 01-2-2V7a2 2 0 012-2h6a2 2 0 012 2v1" />
                </svg>
                Logout
            </a>
        </div>
    </aside>

    <div class="flex-1 flex flex-col h-screen overflow-y-auto">
        <header class="md:hidden bg-white border-b border-slate-200 no-print">
            <div class="flex items-center justify-between px-4 h-16">
                <a href="<?= BASEURL; ?>/dashboard" class="flex items-center gap-2">
                    <img src="<?= BASEURL; ?>/logo.png" alt="SIGAP Logo" class="h-7 w-auto object-contain">
                    <span class="text-base font-semibold text-slate-900 tracking-tight">SIGAP</span>
                </a>
                <button type="button" id="mobileMenuToggle" class="relative z-[10001] inline-flex items-center justify-center p-2 text-slate-600 hover:text-slate-900 focus:outline-none rounded-lg transition-colors">
                    <div class="w-6 h-5 flex flex-col justify-between">
                        <span class="hamburger-line line-1 w-full h-0.5 bg-current rounded-full"></span>
                        <span class="hamburger-line line-2 w-full h-0.5 bg-current rounded-full"></span>
                        <span class="hamburger-line line-3 w-full h-0.5 bg-current rounded-full"></span>
                    </div>
                </button>
            </div>
            
            <div id="mobileMenuContainer" class="fixed inset-0 z-[10000] md:hidden js-hidden opacity-0 scale-95 transition-opacity-scale duration-300">
                <div id="mobileMenuOverlay" class="absolute inset-0 bg-white/80 backdrop-blur-2xl"></div>
                <div class="relative h-full flex flex-col items-center justify-center px-6 text-center">
                    <nav class="space-y-8">
                        <div class="mobile-menu-item opacity-0 translate-y-4 transition-transform duration-400 delay-100">
                            <a href="<?= BASEURL; ?>/dashboard" class="text-3xl font-bold text-slate-900 hover:text-primary transition-colors block">Dashboard</a>
                        </div>
                        
                        <?php if($_SESSION['user']['role'] === 'admin'): ?>
                            <div class="mobile-menu-item opacity-0 translate-y-4 transition-transform duration-400 delay-150">
                                <a href="<?= BASEURL; ?>/laporan" class="text-3xl font-bold text-slate-900 hover:text-primary transition-colors block">Laporan Pengaduan</a>
                            </div>
                            <div class="mobile-menu-item opacity-0 translate-y-4 transition-transform duration-400 delay-200">
                                <a href="<?= BASEURL; ?>/kategori" class="text-3xl font-bold text-slate-900 hover:text-primary transition-colors block">Kelola Kategori</a>
                            </div>
                            <div class="mobile-menu-item opacity-0 translate-y-4 transition-transform duration-400 delay-250">
                                <a href="<?= BASEURL; ?>/user" class="text-3xl font-bold text-slate-900 hover:text-primary transition-colors block">Kelola User</a>
                            </div>
                        <?php endif; ?>

                        <?php if($_SESSION['user']['role'] === 'siswa'): ?>
                            <div class="mobile-menu-item opacity-0 translate-y-4 transition-transform duration-400 delay-200">
                                <a href="<?= BASEURL; ?>/pengaduan/input" class="text-3xl font-bold text-slate-900 hover:text-primary transition-colors block">Buat Laporan</a>
                            </div>
                        <?php endif; ?>
                        
                        <div class="mobile-menu-item opacity-0 translate-y-4 transition-transform duration-400 delay-300 pt-8">
                            <a href="<?= BASEURL; ?>/auth/logout" class="text-2xl font-bold text-rose-600 hover:text-rose-700 transition-colors inline-flex items-center gap-2">
                                Logout
                            </a>
                        </div>
                    </nav>
                </div>
            </div>
        </header>

        <main class="flex-1 w-full max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 fade-in">

        <?php if (isset($_SESSION['user']) && $_SESSION['user']['role'] === 'siswa'): ?>
        <div id="profileModal" class="hidden fixed inset-0 z-50 flex items-center justify-center bg-slate-900/50 backdrop-blur-sm p-4">
            <div class="bg-white border border-slate-200 w-full max-w-md shadow-xl p-6 relative">
                <div class="flex justify-between items-center mb-5 pb-3 border-b border-slate-100">
                    <h3 class="text-lg font-bold text-slate-800 flex items-center gap-2">
                        <svg class="w-5 h-5 text-primary" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                        </svg>
                        Pengaturan Akun Anda
                    </h3>
                    <button onclick="toggleProfileModal()" class="text-slate-400 hover:text-slate-600 text-2xl font-semibold transition-colors">&times;</button>
                </div>

                <form action="<?= BASEURL; ?>/dashboard/ubah_profil" method="POST" class="space-y-4">
                    <div>
                        <label class="block text-xs font-semibold text-slate-500 uppercase tracking-wider mb-1">Nama Lengkap</label>
                        <input type="text" value="<?= $_SESSION['user']['nama']; ?>" disabled class="w-full border border-slate-200 bg-slate-50 text-slate-400 px-3 py-2.5 cursor-not-allowed text-sm font-medium" title="Nama lengkap hanya bisa diubah oleh Admin">
                        <p class="text-[11px] text-slate-400 mt-1">* Hubungi admin sekolah jika ingin memperbaiki penulisan nama.</p>
                    </div>

                    <div>
                        <label for="username" class="block text-xs font-semibold text-slate-500 uppercase tracking-wider mb-1">Username Baru</label>
                        <input type="text" id="username" name="username" value="<?= $_SESSION['user']['username']; ?>" required class="w-full border border-slate-300 focus:border-primary focus:ring-1 focus:ring-primary px-3 py-2.5 text-sm transition-all outline-none text-slate-800 font-medium">
                    </div>

                    <div>
                        <label for="password_baru" class="block text-xs font-semibold text-slate-500 uppercase tracking-wider mb-1">Password Baru (Opsional)</label>
                        <input type="password" id="password_baru" name="password_baru" placeholder="••••••••" class="w-full border border-slate-300 focus:border-primary focus:ring-1 focus:ring-primary px-3 py-2.5 text-sm transition-all outline-none text-slate-800">
                        <p class="text-[11px] text-slate-400 mt-1">* Kosongkan jika Anda tidak ingin mengubah password lama.</p>
                    </div>

                    <div class="pt-3 flex justify-end gap-3 border-t border-slate-100 mt-5">
                        <button type="button" onclick="toggleProfileModal()" class="px-4 py-2 bg-slate-100 hover:bg-slate-200 text-slate-600 text-sm font-medium transition-colors">Batal</button>
                        <button type="submit" class="px-4 py-2 bg-primary hover:bg-rose-600 text-white text-sm font-medium transition-colors shadow-sm">Simpan Perubahan</button>
                    </div>
                </form>
            </div>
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

        // Menutup modal jika user mengklik area luar modal
        window.onclick = function(event) {
            const modal = document.getElementById('profileModal');
            if (event.target == modal) {
                modal.classList.add('hidden');
            }
        }
        </script>
        <?php endif; ?>
<?php else: ?>
<main class="flex min-h-screen items-center justify-center p-4 sm:p-6 fade-in relative overflow-hidden">
    <div class="absolute top-[-10%] left-[-10%] w-[40%] h-[40%] rounded-full bg-primary/20 blur-3xl filter pointer-events-none"></div>
    <div class="absolute bottom-[-10%] right-[-10%] w-[40%] h-[40%] rounded-full bg-accent/20 blur-3xl filter pointer-events-none"></div>
    <?php if(isset($_SESSION['flash'])): ?>
        <div class="absolute top-4 left-1/2 transform -translate-x-1/2 z-50 min-w-[300px]">
            <div class="bg-rose-50 border-l-4 border-rose-500 p-4 rounded shadow-md">
                <p class="text-sm text-rose-700 font-medium"><?= $_SESSION['flash']; unset($_SESSION['flash']); ?></p>
            </div>
        </div>
    <?php endif; ?>
<?php endif; ?>
