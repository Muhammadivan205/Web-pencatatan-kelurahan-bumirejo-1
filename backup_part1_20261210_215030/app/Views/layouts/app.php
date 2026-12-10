<?php
    $isLoggedIn  = (bool) session()->get('logged_in');
    $currentRole = session()->get('role') ?? 'warga';
    $currentNama = session()->get('nama') ?? 'Pengguna';
    $currentNik  = session()->get('nik') ?? '-';

    $jam = (int) date('H');
    if ($jam >= 4 && $jam < 11) {
        $sapaan = 'Selamat Pagi';
    } elseif ($jam >= 11 && $jam < 15) {
        $sapaan = 'Selamat Siang';
    } elseif ($jam >= 15 && $jam < 18) {
        $sapaan = 'Selamat Sore';
    } else {
        $sapaan = 'Selamat Malam';
    }

    $roleLabel = [
        'admin'   => 'Perangkat Kelurahan (Admin)',
        'pejabat' => 'Pimpinan / Lurah',
        'warga'   => 'Warga Bumirejo',
    ][$currentRole] ?? ucfirst($currentRole);

    $words    = explode(' ', trim($currentNama));
    $initials = strtoupper(substr($words[0], 0, 1) . (isset($words[1]) ? substr($words[1], 0, 1) : ''));
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($title ?? 'Pelayanan Surat — Kelurahan Bumirejo') ?></title>
    <link rel="icon" type="image/x-icon" href="<?= base_url('assets/images/favicon.ico') ?>">

    <!-- Aset Lokal Spark Admin -->
    <link rel="stylesheet" href="<?= base_url('assets/libs/bootstrap/css/bootstrap.min.css') ?>">
    <link rel="stylesheet" href="<?= base_url('assets/libs/bootstrap-icons/bootstrap-icons.css') ?>">
    <link rel="stylesheet" href="<?= base_url('assets/libs/flatpickr/flatpickr.min.css') ?>">
    <link rel="stylesheet" href="<?= base_url('assets/css/main.css') ?>">
    <!-- Kompatibilitas ikon halaman lain -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">

    <style>
        :root {
            --civic-primary: #059669;
            --civic-primary-dark: #047857;
            --civic-primary-soft: #ecfdf5;
            --civic-bg: #f5f7fb;
            --civic-surface: #ffffff;
            --civic-border: #e5e9f2;
            --civic-text: #1e293b;
            --civic-muted: #64748b;
        }

        body {
            background-color: var(--civic-bg);
            color: var(--civic-text);
            font-family: system-ui, -apple-system, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif;
        }

        .civic-wrapper {
            display: flex;
            min-height: 100vh;
        }

        .civic-sidebar {
            width: 270px;
            background: var(--civic-surface);
            border-right: 1px solid var(--civic-border);
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            position: fixed;
            top: 0;
            bottom: 0;
            left: 0;
            z-index: 1040;
            transition: transform 0.25s ease;
        }

        .civic-brand {
            padding: 1.25rem 1.35rem;
            border-bottom: 1px solid var(--civic-border);
            display: flex;
            align-items: center;
            gap: 0.85rem;
            text-decoration: none;
        }

        .civic-brand-logo {
            width: 42px;
            height: 42px;
            border-radius: 12px;
            background: var(--civic-primary-soft);
            padding: 5px;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        .civic-nav-label {
            font-size: 0.72rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.06em;
            color: var(--civic-muted);
            padding: 0.75rem 1.35rem 0.35rem;
        }

        .civic-nav-link {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            margin: 0.2rem 0.85rem;
            padding: 0.7rem 1rem;
            border-radius: 12px;
            color: #475569;
            font-weight: 500;
            font-size: 0.92rem;
            text-decoration: none;
            min-height: 44px;
            transition: all 0.18s ease;
        }

        .civic-nav-link i {
            font-size: 1.1rem;
            color: #64748b;
            transition: color 0.18s ease;
        }

        .civic-nav-link:hover {
            background-color: #f1f5f9;
            color: var(--civic-text);
        }

        .civic-nav-link.active {
            background-color: var(--civic-primary-soft);
            color: var(--civic-primary-dark);
            font-weight: 600;
        }

        .civic-nav-link.active i {
            color: var(--civic-primary);
        }

        .civic-main {
            flex: 1;
            margin-left: 270px;
            display: flex;
            flex-direction: column;
            min-width: 0;
        }

        .civic-topbar {
            height: 70px;
            background: rgba(255, 255, 255, 0.92);
            backdrop-filter: blur(8px);
            border-bottom: 1px solid var(--civic-border);
            padding: 0 1.75rem;
            display: flex;
            align-items: center;
            justify-content: space-between;
            position: sticky;
            top: 0;
            z-index: 1020;
        }

        .civic-content {
            padding: 1.75rem;
            flex: 1;
        }

        .civic-card {
            background: var(--civic-surface);
            border: 1px solid var(--civic-border);
            border-radius: 16px;
            box-shadow: 0 2px 12px rgba(15, 23, 42, 0.03);
        }

        .btn-civic {
            background-color: var(--civic-primary);
            border-color: var(--civic-primary);
            color: #ffffff;
            font-weight: 600;
            border-radius: 10px;
            padding: 0.55rem 1.1rem;
            min-height: 42px;
            display: inline-flex;
            align-items: center;
            gap: 0.45rem;
        }

        .btn-civic:hover {
            background-color: var(--civic-primary-dark);
            border-color: var(--civic-primary-dark);
            color: #ffffff;
        }

        .avatar-soft {
            width: 38px;
            height: 38px;
            border-radius: 11px;
            background: var(--civic-primary-soft);
            color: var(--civic-primary-dark);
            font-weight: 700;
            font-size: 0.85rem;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        @media (max-width: 991.98px) {
            .civic-sidebar {
                transform: translateX(-100%);
            }
            .civic-sidebar.show {
                transform: translateX(0);
            }
            .civic-main {
                margin-left: 0;
            }
            .civic-backdrop {
                display: none;
                position: fixed;
                inset: 0;
                background: rgba(15, 23, 42, 0.4);
                z-index: 1035;
            }
            .civic-backdrop.show {
                display: block;
            }
        }
    </style>
    <?= $this->renderSection('styles') ?>
</head>
<body>

<div class="civic-backdrop" id="sidebarBackdrop"></div>

<div class="civic-wrapper">
    <aside class="civic-sidebar" id="civicSidebar" aria-label="Navigasi Utama">
        <div>
            <a href="<?= base_url($currentRole === 'warga' ? 'warga' : ($currentRole === 'pejabat' ? 'monitoring' : 'agenda')) ?>" class="civic-brand">
                <div class="civic-brand-logo">
                    <img src="<?= base_url('images/logo-magelang.svg') ?>" alt="Logo Kabupaten Magelang" width="30" height="30">
                </div>
                <div>
                    <div class="fw-bold text-dark lh-sm" style="font-size: 0.98rem;">Kelurahan Bumirejo</div>
                    <div class="text-muted" style="font-size: 0.75rem;">Kec. Mungkid • Kab. Magelang</div>
                </div>
            </a>

            <nav class="mt-2">
                <div class="civic-nav-label">Menu Pelayanan</div>

                <?php if ($currentRole === 'warga'): ?>
                    <a href="<?= base_url('warga') ?>" class="civic-nav-link <?= url_is('warga') ? 'active' : '' ?>">
                        <i class="bi bi-house-heart"></i>
                        <span>Beranda Warga</span>
                    </a>
                    <a href="<?= base_url('agenda/create') ?>" class="civic-nav-link <?= url_is('agenda/create*') || url_is('agenda/tambah*') ? 'active' : '' ?>">
                        <i class="bi bi-file-earmark-plus"></i>
                        <span>Ajukan Surat Baru</span>
                    </a>
                    <a href="<?= base_url('riwayat') ?>" class="civic-nav-link <?= url_is('riwayat*') ? 'active' : '' ?>">
                        <i class="bi bi-clock-history"></i>
                        <span>Riwayat Permohonan</span>
                    </a>
                <?php endif; ?>

                <?php if ($currentRole === 'pejabat'): ?>
                    <a href="<?= base_url('monitoring') ?>" class="civic-nav-link <?= url_is('monitoring') ? 'active' : '' ?>">
                        <i class="bi bi-bar-chart-line"></i>
                        <span>Ringkasan & Laporan</span>
                    </a>
                    <a href="<?= base_url('agenda') ?>" class="civic-nav-link <?= url_is('agenda*') ? 'active' : '' ?>">
                        <i class="bi bi-journal-text"></i>
                        <span>Buku Register Surat</span>
                    </a>
                    <a href="<?= base_url('monitoring/cetak') ?>" target="_blank" class="civic-nav-link">
                        <i class="bi bi-printer"></i>
                        <span>Cetak Rekap Lurah</span>
                    </a>
                <?php endif; ?>

                <?php if ($currentRole === 'admin'): ?>
                    <a href="<?= base_url('agenda') ?>" class="civic-nav-link <?= (url_is('agenda') || url_is('/')) ? 'active' : '' ?>">
                        <i class="bi bi-journal-bookmark"></i>
                        <span>Buku Register Surat</span>
                    </a>
                    <a href="<?= base_url('agenda/tambah') ?>" class="civic-nav-link <?= url_is('agenda/tambah*') || url_is('agenda/create*') ? 'active' : '' ?>">
                        <i class="bi bi-pencil-square"></i>
                        <span>Catat Permohonan Baru</span>
                    </a>
                    <a href="<?= base_url('agenda/print') ?>" target="_blank" class="civic-nav-link">
                        <i class="bi bi-printer"></i>
                        <span>Cetak Buku Register</span>
                    </a>
                <?php endif; ?>
            </nav>
        </div>

        <div class="p-3 border-top" style="border-color: var(--civic-border) !important;">
            <div class="d-flex align-items-center gap-2.5 p-2 rounded-3 mb-2" style="background: #f8fafc;">
                <div class="avatar-soft"><?= esc($initials) ?></div>
                <div class="min-w-0">
                    <div class="fw-semibold text-dark text-truncate" style="font-size: 0.85rem;"><?= esc($currentNama) ?></div>
                    <div class="text-muted text-truncate" style="font-size: 0.73rem;">NIK: <?= esc($currentNik) ?></div>
                </div>
            </div>
            <?php if ($isLoggedIn): ?>
                <a href="<?= base_url('logout') ?>" class="btn btn-outline-danger w-100 rounded-3 d-flex align-items-center justify-content-center gap-2" style="min-height: 42px; font-size: 0.88rem; font-weight: 600;">
                    <i class="bi bi-box-arrow-right"></i>
                    <span>Keluar dari Sistem</span>
                </a>
            <?php endif; ?>
        </div>
    </aside>

    <div class="civic-main">
        <header class="civic-topbar">
            <div class="d-flex align-items-center gap-3">
                <button type="button" class="btn btn-light border d-lg-none" id="toggleSidebarBtn" aria-label="Buka Menu" style="min-width: 42px; min-height: 42px;">
                    <i class="bi bi-list fs-5"></i>
                </button>
                <div>
                    <div class="fw-semibold text-dark" style="font-size: 0.95rem;"><?= $sapaan ?>, <?= esc($words[0]) ?></div>
                    <div class="text-muted d-none d-sm-block" style="font-size: 0.78rem;">Portal Administrasi & Pelayanan Warga Kelurahan Bumirejo</div>
                </div>
            </div>

            <div class="d-flex align-items-center gap-2">
                <span class="badge rounded-pill px-3 py-2 fw-semibold" style="background: var(--civic-primary-soft); color: var(--civic-primary-dark); font-size: 0.78rem;">
                    <i class="bi bi-person-badge me-1"></i> <?= esc($roleLabel) ?>
                </span>
            </div>
        </header>

        <main class="civic-content">
            <?= $this->renderSection('content') ?>
        </main>

        <footer class="px-4 py-3 border-top bg-white text-muted d-flex flex-wrap justify-content-between align-items-center gap-2" style="font-size: 0.8rem; border-color: var(--civic-border) !important;">
            <span>&copy; <?= date('Y') ?> Pemerintah Kelurahan Bumirejo, Kecamatan Mungkid, Kabupaten Magelang.</span>
            <span>Melayani warga dengan tertib, cepat, dan transparan.</span>
        </footer>
    </div>
</div>

<script src="<?= base_url('assets/libs/bootstrap/js/bootstrap.bundle.min.js') ?>"></script>
<script src="<?= base_url('assets/libs/flatpickr/flatpickr.min.js') ?>"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    const sidebar = document.getElementById('civicSidebar');
    const backdrop = document.getElementById('sidebarBackdrop');
    const toggleBtn = document.getElementById('toggleSidebarBtn');

    if (toggleBtn) {
        toggleBtn.addEventListener('click', () => {
            sidebar.classList.toggle('show');
            backdrop.classList.toggle('show');
        });
    }
    if (backdrop) {
        backdrop.addEventListener('click', () => {
            sidebar.classList.remove('show');
            backdrop.classList.remove('show');
        });
    }
</script>
<?= $this->renderSection('scripts') ?>
</body>
</html>
