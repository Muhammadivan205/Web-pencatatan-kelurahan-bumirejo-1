<?php
    $isLoggedIn  = (bool) session()->get('logged_in');
    $currentRole = strtolower(trim((string) (session()->get('role') ?? 'warga')));
    $currentNama = session()->get('nama') ?? 'Pengguna';
    $currentNik  = session()->get('nik') ?? '-';
    $jam = (int) date('H');
    $sapaan = ($jam >= 4 && $jam < 11) ? 'Selamat Pagi' : (($jam >= 11 && $jam < 15) ? 'Selamat Siang' : (($jam >= 15 && $jam < 18) ? 'Selamat Sore' : 'Selamat Malam'));
    $roleLabel = ['admin' => 'Perangkat Kelurahan', 'pejabat' => 'Lurah / Pimpinan', 'warga' => 'Warga Bumirejo'][$currentRole] ?? 'Pengguna';
    $words = preg_split('/\s+/', trim($currentNama));
    $initials = strtoupper(substr($words[0] ?? 'U', 0, 1) . (isset($words[1]) ? substr($words[1], 0, 1) : ''));
    $homeUrl = base_url($currentRole === 'warga' ? 'warga' : ($currentRole === 'pejabat' ? 'monitoring' : 'agenda'));
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($title ?? 'Pelayanan Surat — Kelurahan Bumirejo') ?></title>
    <link rel="icon" type="image/x-icon" href="<?= base_url('assets/images/favicon.ico') ?>">
    <link rel="stylesheet" href="<?= base_url('assets/libs/bootstrap/css/bootstrap.min.css') ?>">
    <link rel="stylesheet" href="<?= base_url('assets/libs/bootstrap-icons/bootstrap-icons.css') ?>">
    <link rel="stylesheet" href="<?= base_url('assets/libs/flatpickr/flatpickr.min.css') ?>">
    <style>
        :root { --cv-primary:#059669; --cv-primary-dark:#047857; --cv-primary-soft:#ecfdf5; --cv-bg:#f5f7fb; --cv-border:#e5e9f2; --cv-text:#1e293b; --cv-muted:#64748b; }
        body { margin:0; background:var(--cv-bg); color:var(--cv-text); font-family:system-ui,-apple-system,"Segoe UI",Roboto,Arial,sans-serif; }
        .cv-shell { display:flex; min-height:100vh; }
        .cv-aside { width:264px; background:#fff; border-right:1px solid var(--cv-border); display:flex; flex-direction:column; justify-content:space-between; position:fixed; inset:0 auto 0 0; z-index:1045; transition:transform .22s ease; }
        .cv-brand { padding:1.15rem 1.25rem; border-bottom:1px solid var(--cv-border); display:flex; align-items:center; gap:.8rem; text-decoration:none; }
        .cv-brand-icon { width:40px; height:40px; border-radius:11px; background:var(--cv-primary-soft); display:flex; align-items:center; justify-content:center; flex-shrink:0; }
        .cv-tag { font-size:.7rem; font-weight:700; text-transform:uppercase; letter-spacing:.06em; color:var(--cv-muted); padding:.9rem 1.25rem .35rem; }
        .cv-link { display:flex; align-items:center; gap:.7rem; margin:.2rem .8rem; padding:.68rem .95rem; border-radius:11px; color:#475569; font-weight:500; font-size:.91rem; text-decoration:none; min-height:44px; transition:.15s; }
        .cv-link i { font-size:1.08rem; color:#64748b; }
        .cv-link:hover { background:#f1f5f9; color:var(--cv-text); }
        .cv-link.active { background:var(--cv-primary-soft); color:var(--cv-primary-dark); font-weight:600; }
        .cv-link.active i { color:var(--cv-primary); }
        .cv-main { flex:1; margin-left:264px; display:flex; flex-direction:column; min-width:0; }
        .cv-header { height:66px; background:rgba(255,255,255,.94); backdrop-filter:blur(8px); border-bottom:1px solid var(--cv-border); padding:0 1.5rem; display:flex; align-items:center; justify-content:space-between; position:sticky; top:0; z-index:1020; }
        .cv-body { padding:1.5rem; flex:1; }
        .civic-card { background:#fff; border:1px solid var(--cv-border); border-radius:16px; box-shadow:0 2px 10px rgba(15,23,42,.03); }
        .btn-civic { background:var(--cv-primary); border-color:var(--cv-primary); color:#fff; font-weight:600; border-radius:10px; padding:.52rem 1.05rem; min-height:42px; display:inline-flex; align-items:center; gap:.45rem; }
        .btn-civic:hover { background:var(--cv-primary-dark); border-color:var(--cv-primary-dark); color:#fff; }
        .avatar-soft { width:38px; height:38px; border-radius:10px; background:var(--cv-primary-soft); color:var(--cv-primary-dark); font-weight:700; font-size:.84rem; display:inline-flex; align-items:center; justify-content:center; flex-shrink:0; }
        @media (max-width:991.98px) { .cv-aside { transform:translateX(-100%); } .cv-aside.open { transform:translateX(0); } .cv-main { margin-left:0; } .cv-overlay { display:none; position:fixed; inset:0; background:rgba(15,23,42,.42); z-index:1040; } .cv-overlay.open { display:block; } }
    </style>
    <?= $this->renderSection('styles') ?>
</head>
<body>
<div class="cv-overlay" id="cvOverlay"></div>
<div class="cv-shell">
    <aside class="cv-aside" id="cvAside">
        <div>
            <a href="<?= $homeUrl ?>" class="cv-brand">
                <div class="cv-brand-icon"><img src="<?= base_url('images/logo-magelang.svg') ?>" alt="Logo" width="28" height="28"></div>
                <div>
                    <div class="fw-bold text-dark lh-sm" style="font-size:.96rem;">Kelurahan Bumirejo</div>
                    <div class="text-muted" style="font-size:.74rem;">Kec. Mungkid • Kab. Magelang</div>
                </div>
            </a>
            <nav>
                <div class="cv-tag">Menu Pelayanan</div>
                <?php if ($currentRole === 'warga'): ?>
                    <a href="<?= base_url('warga') ?>" class="cv-link <?= url_is('warga') ? 'active' : '' ?>"><i class="bi bi-house-door"></i><span>Beranda Warga</span></a>
                    <a href="<?= base_url('agenda/tambah') ?>" class="cv-link <?= (url_is('agenda/tambah*') || url_is('agenda/create*')) ? 'active' : '' ?>"><i class="bi bi-file-earmark-plus"></i><span>Ajukan Surat Baru</span></a>
                    <a href="<?= base_url('riwayat') ?>" class="cv-link <?= url_is('riwayat*') ? 'active' : '' ?>"><i class="bi bi-clock-history"></i><span>Riwayat Permohonan</span></a>
                <?php elseif ($currentRole === 'pejabat'): ?>
                    <a href="<?= base_url('monitoring') ?>" class="cv-link <?= url_is('monitoring') ? 'active' : '' ?>"><i class="bi bi-bar-chart-line"></i><span>Ringkasan & Laporan</span></a>
                    <a href="<?= base_url('agenda') ?>" class="cv-link <?= url_is('agenda*') ? 'active' : '' ?>"><i class="bi bi-journal-text"></i><span>Buku Register Surat</span></a>
                    <a href="<?= base_url('monitoring/cetak') ?>" target="_blank" class="cv-link"><i class="bi bi-printer"></i><span>Cetak Rekap Lurah</span></a>
                <?php else: ?>
                    <a href="<?= base_url('agenda') ?>" class="cv-link <?= (url_is('agenda') || url_is('agenda/edit*') || url_is('agenda/detail*')) ? 'active' : '' ?>"><i class="bi bi-journal-bookmark"></i><span>Buku Register Surat</span></a>
                    <a href="<?= base_url('agenda/tambah') ?>" class="cv-link <?= (url_is('agenda/tambah*') || url_is('agenda/create*')) ? 'active' : '' ?>"><i class="bi bi-pencil-square"></i><span>Catat Permohonan Baru</span></a>
                    <a href="<?= base_url('agenda/print') ?>" target="_blank" class="cv-link"><i class="bi bi-printer"></i><span>Cetak Buku Register</span></a>
                <?php endif; ?>
            </nav>
        </div>
        <div class="p-3 border-top" style="border-color:var(--cv-border) !important;">
            <div class="d-flex align-items-center gap-2 p-2 rounded-3 mb-2" style="background:#f8fafc;">
                <div class="avatar-soft"><?= esc($initials) ?></div>
                <div class="min-w-0">
                    <div class="fw-semibold text-dark text-truncate" style="font-size:.84rem;"><?= esc($currentNama) ?></div>
                    <div class="text-muted text-truncate" style="font-size:.72rem;">NIK: <?= esc($currentNik) ?></div>
                </div>
            </div>
            <?php if ($isLoggedIn): ?>
                <a href="<?= base_url('logout') ?>" class="btn btn-outline-danger w-100 rounded-3 d-flex align-items-center justify-content-center gap-2" style="min-height:40px;font-size:.86rem;font-weight:600;"><i class="bi bi-box-arrow-right"></i><span>Keluar</span></a>
            <?php endif; ?>
        </div>
    </aside>
    <div class="cv-main">
        <header class="cv-header">
            <div class="d-flex align-items-center gap-3">
                <button type="button" class="btn btn-light border d-lg-none" id="cvMenuBtn" style="width:40px;height:40px;"><i class="bi bi-list fs-5"></i></button>
                <div>
                    <div class="fw-semibold text-dark" style="font-size:.94rem;"><?= $sapaan ?>, <?= esc($words[0] ?? '') ?></div>
                    <div class="text-muted d-none d-sm-block" style="font-size:.76rem;">Sistem Administrasi Pelayanan Kelurahan Bumirejo</div>
                </div>
            </div>
            <span class="badge rounded-pill px-3 py-2 fw-semibold" style="background:var(--cv-primary-soft);color:var(--cv-primary-dark);font-size:.76rem;"><i class="bi bi-person-badge me-1"></i><?= esc($roleLabel) ?></span>
        </header>
        <main class="cv-body"><?= $this->renderSection('content') ?></main>
        <footer class="px-4 py-3 border-top bg-white text-muted d-flex flex-wrap justify-content-between gap-2" style="font-size:.78rem;border-color:var(--cv-border) !important;">
            <span>&copy; <?= date('Y') ?> Pemerintah Kelurahan Bumirejo, Kec. Mungkid, Kab. Magelang</span>
            <span>Layanan Administrasi Terpadu</span>
        </footer>
    </div>
</div>
<script src="<?= base_url('assets/libs/bootstrap/js/bootstrap.bundle.min.js') ?>"></script>
<script src="<?= base_url('assets/libs/flatpickr/flatpickr.min.js') ?>"></script>
<script>
    const aside = document.getElementById('cvAside'), overlay = document.getElementById('cvOverlay');
    document.getElementById('cvMenuBtn')?.addEventListener('click', () => { aside.classList.toggle('open'); overlay.classList.toggle('open'); });
    overlay?.addEventListener('click', () => { aside.classList.remove('open'); overlay.classList.remove('open'); });
</script>
<?= $this->renderSection('scripts') ?>
</body>
</html>
