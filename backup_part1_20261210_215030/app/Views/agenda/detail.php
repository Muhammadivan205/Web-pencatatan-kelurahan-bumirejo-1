<!DOCTYPE html>
<html lang="id" data-bs-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($title) ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <style>
        :root {
            --bg-main: #f1f5f9;
            --card-bg: #ffffff;
            --card-border: #cbd5e1;
            --text-title: #0f172a;
            --text-body: #334155;
            --text-muted: #475569;
            --label-accent: #047857;
            --header-bg: #064e3b;
            --header-accent: #10b981;
            --ket-bg: #f8fafc;
        }
        [data-bs-theme="dark"] {
            --bg-main: #020617;
            --card-bg: #0f172a;
            --card-border: #334155;
            --text-title: #f8fafc;
            --text-body: #e2e8f0;
            --text-muted: #94a3b8;
            --label-accent: #6ee7b7;
            --header-bg: #022c22;
            --header-accent: #10b981;
            --ket-bg: #020617;
        }
        body {
            font-family: 'Plus Jakarta Sans', system-ui, -apple-system, sans-serif;
            background-color: var(--bg-main);
            color: var(--text-body);
            padding-bottom: 3rem;
        }
        h1, h2 {
            font-family: 'Outfit', 'Plus Jakarta Sans', system-ui, sans-serif;
        }
        a[href], button:not(:disabled) {
            cursor: pointer;
        }
        a:focus-visible, button:focus-visible {
            outline: 2px solid #059669 !important;
            outline-offset: 2px;
        }
        .header-bar {
            background-color: var(--header-bg);
            border-bottom: 3px solid var(--header-accent);
            color: #ffffff;
            padding: 1.5rem 0;
            margin-bottom: 2rem;
        }
        .detail-card {
            background: var(--card-bg);
            border-radius: 14px;
            border: 1px solid var(--card-border);
            padding: 2rem;
        }
        .field-label {
            font-size: 0.75rem;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            color: var(--label-accent);
            font-weight: 700;
            margin-bottom: 0.35rem;
        }
        .field-value {
            font-size: 1.02rem;
            color: var(--text-title);
            font-weight: 600;
        }
        .ket-box {
            background: var(--ket-bg);
            border: 1px solid var(--card-border);
            border-radius: 10px;
            padding: 1.15rem;
            font-size: 0.98rem;
            line-height: 1.6;
            color: var(--text-title);
        }
        .meta-muted {
            font-size: 0.85rem;
            color: var(--text-muted);
        }
        .btn-tap {
            min-width: 44px;
            min-height: 44px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }
        .btn-gov-primary {
            background-color: #065f46;
            color: #ffffff;
            font-weight: 600;
            border: 1px solid #065f46;
            border-radius: 10px;
            min-height: 44px;
            padding: 0.5rem 1.25rem;
        }
        .btn-gov-primary:hover, .btn-gov-primary:focus-visible {
            background-color: #047857;
            border-color: #047857;
            color: #ffffff;
        }
        .btn-edit-outline {
            background-color: #fffbeb;
            border: 1px solid #d97706;
            color: #78350f;
            font-weight: 600;
        }
        .btn-edit-outline:hover, .btn-edit-outline:focus-visible {
            background-color: #fef3c7;
            border-color: #b45309;
            color: #451a03;
        }
        [data-bs-theme="dark"] .btn-edit-outline {
            background-color: rgba(146, 64, 14, 0.35);
            border-color: #f59e0b;
            color: #fde68a;
        }
        [data-bs-theme="dark"] .btn-edit-outline:hover, [data-bs-theme="dark"] .btn-edit-outline:focus-visible {
            background-color: rgba(180, 83, 9, 0.55);
            color: #ffffff;
        }
        @media (prefers-reduced-motion: reduce) {
            *, *::before, *::after {
                animation-duration: 0.01ms !important;
                transition-duration: 0.01ms !important;
            }
        }
    </style>
</head>
<body>

    <?php $isAdmin = (session()->get('role') === 'admin'); ?>

    <header class="header-bar">
        <div class="container">
            <div class="d-flex flex-wrap align-items-center justify-content-between gap-3">
                <div class="d-flex align-items-center gap-3">
                    <a href="<?= base_url('agenda') ?>" class="btn btn-outline-light btn-tap rounded-3" aria-label="Kembali ke buku register" title="Kembali">
                        <i class="fa-solid fa-arrow-left" aria-hidden="true"></i>
                    </a>
                    <div class="bg-white rounded-3 p-1 d-flex align-items-center justify-content-center shrink-0" style="width: 44px; height: 44px;">
                        <img src="<?= base_url('images/logo-magelang.svg') ?>" alt="Lambang Kabupaten Magelang" width="36" height="36" style="width: 36px; height: 36px; object-fit: contain;">
                    </div>
                    <div>
                        <p class="small fw-semibold mb-0" style="color: #a7f3d0;">Detail Permohonan Surat Warga</p>
                        <h1 class="h4 fw-bold mb-0 text-white font-monospace"><?= esc($agenda['nomor_agenda']) ?></h1>
                    </div>
                </div>
                <div class="d-flex gap-2 align-items-center">
                    <button type="button" class="btn btn-outline-light btn-tap rounded-3" id="themeToggle" aria-label="Ganti tema tampilan terang atau gelap" aria-pressed="false">
                        <i class="fa-solid fa-moon" aria-hidden="true"></i>
                    </button>
                    <?php if ($isAdmin): ?>
                        <a href="<?= base_url('agenda/edit/' . $agenda['id']) ?>" class="btn btn-warning btn-tap fw-semibold rounded-3 px-3">
                            <i class="fa-solid fa-pen-to-square me-1" aria-hidden="true"></i> Edit Data
                        </a>
                    <?php endif; ?>
                    <a href="<?= base_url('agenda') ?>" class="btn btn-light btn-tap fw-semibold rounded-3 px-3">
                        <i class="fa-solid fa-list me-1" aria-hidden="true"></i> Buku Register
                    </a>
                </div>
            </div>
        </div>
    </header>

    <main class="container">
        <div class="row justify-content-center">
            <div class="col-lg-9">
                <article class="detail-card">
                    <div class="d-flex align-items-center justify-content-between border-bottom pb-3 mb-4 flex-wrap gap-2">
                        <div class="d-flex flex-wrap gap-2 align-items-center">
                            <h2 class="h6 fw-bold mb-0 font-monospace px-3 py-2 rounded-2 text-bg-success">
                                <?= esc($agenda['nomor_agenda']) ?>
                            </h2>
                            <span class="px-3 py-2 rounded-2 fw-semibold text-bg-primary" style="font-size: 0.85rem;">
                                <?= esc($agenda['kategori']) ?>
                            </span>
                        </div>
                        <span class="px-3 py-2 rounded-2 fw-semibold text-bg-secondary" style="font-size: 0.85rem;">
                            Status: <?= esc($agenda['status']) ?>
                        </span>
                    </div>

                    <div class="row g-4">
                        <div class="col-md-6">
                            <div class="field-label">1. Nomor Register / Surat</div>
                            <div class="field-value fs-5 font-monospace"><?= esc($agenda['nomor_agenda']) ?></div>
                        </div>

                        <div class="col-md-6">
                            <div class="field-label">2. Tanggal Permohonan</div>
                            <div class="field-value"><?= date('d F Y', strtotime($agenda['tanggal'])) ?></div>
                        </div>

                        <div class="col-md-7">
                            <div class="field-label">3. Nama Pemohon / Warga</div>
                            <div class="field-value fs-4"><?= esc($agenda['nama']) ?></div>
                        </div>

                        <div class="col-md-5">
                            <div class="field-label">Nomor KTP / NIK Pemohon</div>
                            <div class="field-value font-monospace"><?= esc($agenda['instansi'] ?: '-') ?></div>
                        </div>

                        <div class="col-md-12">
                            <div class="field-label">4. Alamat Lengkap Warga</div>
                            <div class="field-value"><?= esc($agenda['alamat']) ?></div>
                        </div>

                        <div class="col-md-12">
                            <div class="field-label">5. Keterangan / Surat Yang Diminta &amp; Keperluan</div>
                            <div class="ket-box">
                                <?= nl2br(esc($agenda['keterangan'] ?: '-')) ?>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="field-label">Waktu Dicatat Sistem</div>
                            <div class="meta-muted"><?= $agenda['created_at'] ? date('d/m/Y H:i', strtotime($agenda['created_at'])) . ' WIB' : '-' ?></div>
                        </div>
                        <div class="col-md-6 text-md-end">
                            <div class="field-label">Terakhir Diubah</div>
                            <div class="meta-muted"><?= $agenda['updated_at'] ? date('d/m/Y H:i', strtotime($agenda['updated_at'])) . ' WIB' : '-' ?></div>
                        </div>
                    </div>

                    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mt-5 pt-3 border-top">
                        <a href="<?= base_url('agenda') ?>" class="btn btn-outline-secondary btn-tap rounded-3 px-4">
                            <i class="fa-solid fa-arrow-left me-1" aria-hidden="true"></i> Kembali
                        </a>
                        <div class="d-flex flex-wrap gap-2">
                            <?php if ($isAdmin): ?>
                                <a href="<?= base_url('agenda/edit/' . $agenda['id']) ?>" class="btn btn-edit-outline btn-tap rounded-3 px-3">
                                    <i class="fa-solid fa-pen me-1" aria-hidden="true"></i> Edit
                                </a>
                            <?php endif; ?>
                            <a href="<?= base_url('agenda/print?search=' . urlencode($agenda['nomor_agenda'])) ?>" target="_blank" rel="noopener" class="btn btn-gov-primary btn-tap">
                                <i class="fa-solid fa-print me-1" aria-hidden="true"></i> Cetak Tanda Bukti / Register
                            </a>
                        </div>
                    </div>
                </article>
            </div>
        </div>
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        (function () {
            const themeToggleBtn = document.getElementById('themeToggle');
            const applyTheme = function (theme) {
                document.documentElement.setAttribute('data-bs-theme', theme);
                localStorage.setItem('theme', theme);
                if (themeToggleBtn) {
                    const isDark = theme === 'dark';
                    themeToggleBtn.setAttribute('aria-pressed', String(isDark));
                    themeToggleBtn.innerHTML = isDark
                        ? '<i class="fa-solid fa-sun text-warning" aria-hidden="true"></i>'
                        : '<i class="fa-solid fa-moon" aria-hidden="true"></i>';
                }
            };

            applyTheme(localStorage.getItem('theme') || 'light');

            if (themeToggleBtn) {
                themeToggleBtn.addEventListener('click', function () {
                    const current = document.documentElement.getAttribute('data-bs-theme');
                    applyTheme(current === 'dark' ? 'light' : 'dark');
                });
            }
        })();
    </script>
</body>
</html>
