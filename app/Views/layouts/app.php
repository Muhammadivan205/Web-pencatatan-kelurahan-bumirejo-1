<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($title ?? 'Kelurahan Bumirejo') ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <style>
        body {
            font-family: 'Plus Jakarta Sans', system-ui, -apple-system, sans-serif;
        }
        h1, h2 {
            font-family: 'Outfit', 'Plus Jakarta Sans', system-ui, sans-serif;
        }
        a[href], button:not(:disabled), select {
            cursor: pointer;
        }
        button:disabled {
            cursor: not-allowed;
        }
        @media (prefers-reduced-motion: reduce) {
            *, *::before, *::after {
                animation-duration: 0.01ms !important;
                transition-duration: 0.01ms !important;
            }
        }
    </style>
</head>
<body class="bg-slate-950 text-slate-100 antialiased">

    <?php
    $isLoggedIn  = (bool) session()->get('logged_in');
    $currentRole = (string) (session()->get('role') ?? '');
    $currentNama = (string) (session()->get('nama') ?? 'Pengguna');
    $currentNik  = (string) (session()->get('nik') ?? '-');
    $currentUri  = trim(uri_string(), '/');

    $isAgendaIndex  = ($currentUri === '' || $currentUri === 'agenda' || $currentUri === 'surat');
    $isAgendaCreate = ($currentUri === 'agenda/tambah' || $currentUri === 'surat/tambah');
    ?>

    <div class="flex min-h-screen md:h-screen md:overflow-hidden">

        <!-- Backdrop Menu Mobile -->
        <div id="sidebarBackdrop" class="fixed inset-0 bg-slate-950/75 z-30 hidden md:hidden" aria-hidden="true"></div>

        <!-- Sidebar Navigasi -->
        <aside id="appSidebar" aria-label="Navigasi utama" class="fixed inset-y-0 left-0 z-40 w-64 bg-slate-900 border-r border-slate-800 flex flex-col justify-between transform -translate-x-full transition-transform duration-200 md:static md:translate-x-0 md:shrink-0">
            <div>
                <div class="h-16 flex items-center justify-between px-5 border-b border-slate-800">
                    <a href="<?= base_url('agenda') ?>" class="flex items-center gap-3 rounded-lg focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-emerald-400">
                        <div class="w-9 h-9 bg-white rounded-md p-1 flex items-center justify-center shrink-0">
                            <img src="<?= base_url('images/logo-magelang.svg') ?>" alt="Lambang Kabupaten Magelang" width="28" height="28" class="w-7 h-7 object-contain">
                        </div>
                        <div>
                            <p class="text-sm font-bold tracking-wide text-white leading-tight">Kel. Bumirejo</p>
                            <p class="text-[11px] text-slate-300 uppercase tracking-wider"><?= $isLoggedIn ? esc($currentRole) : 'Tamu' ?></p>
                        </div>
                    </a>
                    <button type="button" id="closeSidebarBtn" aria-label="Tutup menu navigasi" class="md:hidden min-w-[44px] min-h-[44px] flex items-center justify-center rounded-lg text-slate-300 hover:bg-slate-800 hover:text-white focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-emerald-400">
                        <i class="fa-solid fa-xmark" aria-hidden="true"></i>
                    </button>
                </div>

                <nav aria-label="Menu aplikasi" class="p-4 space-y-1">
                    <p class="px-3 text-xs font-semibold text-slate-400 uppercase tracking-wider mb-2">Menu Utama</p>

                    <?php if ($currentRole !== 'warga'): ?>
                        <a href="<?= base_url('agenda') ?>" class="min-h-[44px] flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-emerald-400 <?= $isAgendaIndex ? 'bg-emerald-950/90 text-emerald-300 border border-emerald-800/80' : 'text-slate-200 hover:bg-slate-800 hover:text-white' ?>">
                            <i class="fa-solid fa-book-open w-5 text-center" aria-hidden="true"></i>
                            <span>Buku Register Surat</span>
                        </a>
                    <?php endif; ?>

                    <?php if ($currentRole === 'warga'): ?>
                        <a href="<?= base_url('riwayat') ?>" class="min-h-[44px] flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-emerald-400 <?= url_is('riwayat*') ? 'bg-emerald-950/90 text-emerald-300 border border-emerald-800/80' : 'text-slate-200 hover:bg-slate-800 hover:text-white' ?>">
                            <i class="fa-solid fa-clock-rotate-left w-5 text-center" aria-hidden="true"></i>
                            <span>Riwayat Permohonan</span>
                        </a>
                    <?php endif; ?>

                    <?php if (in_array($currentRole, ['admin', 'warga'], true)): ?>
                        <a href="<?= base_url('agenda/create') ?>" class="min-h-[44px] flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-emerald-400 <?= url_is('agenda/create*') ? 'bg-emerald-950/90 text-emerald-300 border border-emerald-800/80' : 'text-slate-200 hover:bg-slate-800 hover:text-white' ?>">
                            <i class="fa-solid fa-file-pen w-5 text-center" aria-hidden="true"></i>
                            <span><?= $currentRole === 'warga' ? 'Ajukan Surat Baru' : 'Input Register Baru' ?></span>
                        </a>
                    <?php endif; ?>

                    <?php if ($currentRole !== 'warga'): ?>
                        <a href="<?= base_url('agenda/print') ?>" target="_blank" rel="noopener" class="min-h-[44px] flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium text-slate-200 hover:bg-slate-800 hover:text-white transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-emerald-400">
                            <i class="fa-solid fa-print w-5 text-center" aria-hidden="true"></i>
                            <span>Cetak Register</span>
                        </a>
                    <?php endif; ?>
                </nav>
            </div>

            <div class="p-4 border-t border-slate-800">
                <?php if ($isLoggedIn): ?>
                    <div class="mb-3 px-2">
                        <p class="text-xs font-semibold text-white truncate"><?= esc($currentNama) ?></p>
                        <p class="text-[11px] text-slate-400 truncate">NIK: <?= esc($currentNik) ?></p>
                    </div>
                    <a href="<?= base_url('logout') ?>" class="min-h-[44px] flex items-center justify-center gap-2 w-full bg-red-950/70 hover:bg-red-900/80 text-red-200 border border-red-800/80 text-sm font-semibold py-2 rounded-lg transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-red-400">
                        <i class="fa-solid fa-right-from-bracket" aria-hidden="true"></i>
                        <span>Keluar Sistem</span>
                    </a>
                <?php else: ?>
                    <a href="<?= base_url('login') ?>" class="min-h-[44px] flex items-center justify-center gap-2 w-full bg-emerald-500 hover:bg-emerald-400 text-slate-950 text-sm font-bold py-2 rounded-lg transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-emerald-300">
                        <i class="fa-solid fa-right-to-bracket" aria-hidden="true"></i>
                        <span>Masuk Sistem</span>
                    </a>
                <?php endif; ?>

            </div>
        </aside>

        <!-- Konten Utama -->
        <div class="flex-1 flex flex-col min-w-0 md:overflow-hidden">
            <header class="h-16 bg-slate-900 border-b border-slate-800 flex items-center justify-between px-4 sm:px-6 shrink-0">
                <div class="flex items-center gap-2 md:hidden">
                    <button type="button" id="openSidebarBtn" aria-label="Buka menu navigasi" aria-controls="appSidebar" aria-expanded="false" class="min-w-[44px] min-h-[44px] flex items-center justify-center rounded-lg bg-slate-800 border border-slate-700 text-slate-100 hover:bg-slate-700 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-emerald-400">
                        <i class="fa-solid fa-bars" aria-hidden="true"></i>
                    </button>
                    <span class="font-bold text-sm text-white">Kelurahan Bumirejo</span>
                </div>

                <div class="hidden md:block text-xs text-slate-400">
                    Sistem Pencatatan Pelayanan Surat Warga
                </div>

                <div class="flex items-center gap-2.5">
                    <?php if ($isLoggedIn): ?>
                        <span class="text-xs bg-slate-800 text-slate-200 border border-slate-700 px-3 py-1.5 rounded-md font-medium">
                            Peran: <span class="uppercase font-bold text-emerald-300"><?= esc($currentRole) ?></span>
                        </span>
                    <?php else: ?>
                        <a href="<?= base_url('login') ?>" class="min-h-[44px] inline-flex items-center px-3.5 py-1.5 rounded-lg bg-slate-800 hover:bg-slate-700 border border-slate-700 text-xs font-semibold text-white">
                            Masuk
                        </a>
                    <?php endif; ?>
                </div>
            </header>

            <main class="flex-1 overflow-x-hidden overflow-y-auto bg-slate-950 p-4 sm:p-6">
                <?= $this->renderSection('content') ?>
            </main>
        </div>

    </div>

    <script>
        (function () {
            const sidebar = document.getElementById('appSidebar');
            const backdrop = document.getElementById('sidebarBackdrop');
            const openBtn = document.getElementById('openSidebarBtn');
            const closeBtn = document.getElementById('closeSidebarBtn');

            if (!sidebar || !backdrop || !openBtn || !closeBtn) return;

            const setOpen = function (open) {
                sidebar.classList.toggle('-translate-x-full', !open);
                backdrop.classList.toggle('hidden', !open);
                openBtn.setAttribute('aria-expanded', String(open));
                if (open) {
                    closeBtn.focus();
                } else {
                    openBtn.focus();
                }
            };

            openBtn.addEventListener('click', function () { setOpen(true); });
            closeBtn.addEventListener('click', function () { setOpen(false); });
            backdrop.addEventListener('click', function () { setOpen(false); });
            document.addEventListener('keydown', function (e) {
                if (e.key === 'Escape' && !backdrop.classList.contains('hidden')) {
                    setOpen(false);
                }
            });
        })();
    </script>
</body>
</html>
