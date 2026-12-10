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
            --header-bg: #064e3b;
            --header-accent: #10b981;
        }
        [data-bs-theme="dark"] {
            --bg-main: #020617;
            --card-bg: #0f172a;
            --card-border: #334155;
            --text-title: #f8fafc;
            --text-body: #e2e8f0;
            --text-muted: #94a3b8;
            --header-bg: #022c22;
            --header-accent: #10b981;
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
        a[href], button:not(:disabled), select {
            cursor: pointer;
        }
        button:disabled {
            cursor: not-allowed;
        }
        a:focus-visible, button:focus-visible, input:focus-visible, select:focus-visible, textarea:focus-visible {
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
        .card-custom {
            background: var(--card-bg);
            border-radius: 14px;
            border: 1px solid var(--card-border);
            overflow: hidden;
        }
        .card-header-custom {
            background: var(--card-bg);
            border-bottom: 1px solid var(--card-border);
            padding: 1.25rem 1.5rem;
        }
        .form-label {
            font-weight: 600;
            font-size: 0.875rem;
            color: var(--text-title);
        }
        .form-control, .form-select, .input-group-text {
            background-color: var(--card-bg);
            color: var(--text-title);
            border-color: var(--card-border);
            min-height: 44px;
            font-size: 0.92rem;
        }
        .form-control, .form-select {
            border-radius: 10px;
            padding: 0.625rem 0.875rem;
        }
        .input-group .form-control {
            border-top-left-radius: 0;
            border-bottom-left-radius: 0;
        }
        .input-group-text {
            border-top-left-radius: 10px;
            border-bottom-left-radius: 10px;
        }
        .form-control:focus, .form-select:focus {
            background-color: var(--card-bg);
            color: var(--text-title);
            border-color: #059669;
            box-shadow: 0 0 0 3px rgba(5, 150, 105, 0.2);
        }
        .helper-text {
            font-size: 0.78rem;
            color: var(--text-muted);
        }
        .btn-update-gov {
            background-color: #065f46;
            color: #ffffff;
            font-weight: 600;
            border: 1px solid #065f46;
            border-radius: 10px;
            min-height: 44px;
            padding: 0.625rem 1.5rem;
        }
        .btn-update-gov:hover, .btn-update-gov:focus-visible {
            background-color: #047857;
            border-color: #047857;
            color: #ffffff;
        }
        .btn-tap {
            min-width: 44px;
            min-height: 44px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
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

    <header class="header-bar">
        <div class="container">
            <div class="d-flex align-items-center justify-content-between gap-3">
                <div class="d-flex align-items-center gap-3">
                    <a href="<?= base_url('agenda') ?>" class="btn btn-outline-light btn-tap rounded-3" aria-label="Kembali ke buku register" title="Kembali">
                        <i class="fa-solid fa-arrow-left" aria-hidden="true"></i>
                    </a>
                    <div class="bg-white rounded-3 p-1 d-flex align-items-center justify-content-center shrink-0" style="width: 44px; height: 44px;">
                        <img src="<?= base_url('images/logo-magelang.svg') ?>" alt="Lambang Kabupaten Magelang" width="36" height="36" style="width: 36px; height: 36px; object-fit: contain;">
                    </div>
                    <div>
                        <p class="small fw-semibold mb-0" style="color: #a7f3d0;">Pelayanan Administrasi Kelurahan Bumirejo</p>
                        <h1 class="h4 fw-bold mb-0 text-white">Edit Pencatatan Permohonan Surat</h1>
                    </div>
                </div>
                <button type="button" class="btn btn-outline-light btn-tap rounded-3" id="themeToggle" aria-label="Ganti tema tampilan terang atau gelap" aria-pressed="false">
                    <i class="fa-solid fa-moon" aria-hidden="true"></i>
                </button>
            </div>
        </div>
    </header>

    <main class="container">
        <div class="row justify-content-center">
            <div class="col-lg-10">

                <?php if (session()->getFlashdata('errors')): ?>
                    <div class="alert alert-danger alert-dismissible fade show rounded-3 mb-4" role="alert">
                        <i class="fa-solid fa-triangle-exclamation me-2" aria-hidden="true"></i>
                        <strong>Gagal Mengubah Data:</strong>
                        <ul class="mb-0 mt-1">
                            <?php foreach (session()->getFlashdata('errors') as $err): ?>
                                <li><?= esc($err) ?></li>
                            <?php endforeach; ?>
                        </ul>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup peringatan"></button>
                    </div>
                <?php endif; ?>

                <div class="card-custom">
                    <div class="card-header-custom d-flex align-items-center justify-content-between flex-wrap gap-2">
                        <h2 class="h5 fw-bold m-0" style="color: var(--text-title);">
                            <i class="fa-solid fa-pen-to-square text-success me-2" aria-hidden="true"></i>
                            Perbarui Catatan Permohonan Surat
                        </h2>
                        <span class="badge text-bg-secondary px-3 py-2 font-monospace" style="border-radius: 8px; font-size: 0.85rem;">
                            ID Register: #<?= (int) $agenda['id'] ?>
                        </span>
                    </div>

                    <form id="editForm" action="<?= base_url('agenda/update/' . $agenda['id']) ?>" method="POST" class="p-4">
                        <?= csrf_field() ?>
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label for="editNomor" class="form-label">1. Nomor Registrasi / Surat <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <span class="input-group-text border-end-0"><i class="fa-solid fa-hashtag text-success" aria-hidden="true"></i></span>
                                    <input type="text" id="editNomor" name="nomor_agenda" class="form-control border-start-0" value="<?= esc(old('nomor_agenda') ?? $agenda['nomor_agenda']) ?>" required>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <label for="editTanggal" class="form-label">2. Tanggal Permohonan <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <span class="input-group-text border-end-0"><i class="fa-regular fa-calendar text-primary" aria-hidden="true"></i></span>
                                    <input type="date" id="editTanggal" name="tanggal" class="form-control border-start-0" value="<?= esc(old('tanggal') ?? $agenda['tanggal']) ?>" required>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <label for="editNama" class="form-label">3. Nama Pemohon / Warga <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <span class="input-group-text border-end-0"><i class="fa-solid fa-user text-info" aria-hidden="true"></i></span>
                                    <input type="text" id="editNama" name="nama" class="form-control border-start-0" value="<?= esc(old('nama') ?? $agenda['nama']) ?>" required>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <label for="editKtp" class="form-label">Nomor KTP / NIK Pemohon <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <span class="input-group-text border-end-0"><i class="fa-solid fa-id-card text-success" aria-hidden="true"></i></span>
                                    <input type="text" id="editKtp" name="instansi" class="form-control border-start-0" value="<?= esc(old('instansi') ?? ($agenda['instansi'] ?? '')) ?>" inputmode="numeric" placeholder="16 digit Nomor KTP / NIK" required minlength="5" maxlength="255">
                                </div>
                                <small class="helper-text d-block mt-1">Wajib diisi sesuai identitas KTP pemohon.</small>
                            </div>

                            <div class="col-md-12">
                                <label for="editAlamat" class="form-label">4. Alamat Lengkap Pemohon <span class="text-danger">*</span></label>
                                <textarea id="editAlamat" name="alamat" class="form-control" rows="2" required><?= esc(old('alamat') ?? $agenda['alamat']) ?></textarea>
                            </div>

                            <div class="col-md-6">
                                <label for="editKategori" class="form-label">Jenis Surat Yang Diminta <span class="text-danger">*</span></label>
                                <?php $selectedKategori = old('kategori') ?? $agenda['kategori']; ?>
                                <select id="editKategori" name="kategori" class="form-select" required>
                                    <?php foreach ($categories as $cat): ?>
                                        <option value="<?= esc($cat) ?>" <?= ($selectedKategori == $cat) ? 'selected' : '' ?>><?= esc($cat) ?></option>
                                    <?php endforeach; ?>
                                    <?php if (!in_array($selectedKategori, $categories, true) && !empty($selectedKategori)): ?>
                                        <option value="<?= esc($selectedKategori) ?>" selected><?= esc($selectedKategori) ?></option>
                                    <?php endif; ?>
                                </select>
                            </div>

                            <div class="col-md-6">
                                <label for="editStatus" class="form-label">Status Pelayanan Surat <span class="text-danger">*</span></label>
                                <?php $selectedStatus = old('status') ?? $agenda['status']; ?>
                                <select id="editStatus" name="status" class="form-select" required>
                                    <option value="Dalam Proses" <?= ($selectedStatus === 'Dalam Proses' || $selectedStatus === 'Sedang Diproses') ? 'selected' : '' ?>>Dalam Proses</option>
                                    <option value="Siap Diambil" <?= ($selectedStatus === 'Siap Diambil') ? 'selected' : '' ?>>Siap Diambil</option>
                                    <option value="Selesai" <?= ($selectedStatus === 'Selesai') ? 'selected' : '' ?>>Selesai (Sudah Diberikan ke Warga)</option>
                                    <option value="Direncanakan" <?= ($selectedStatus === 'Direncanakan') ? 'selected' : '' ?>>Direncanakan</option>
                                    <option value="Dibatalkan" <?= ($selectedStatus === 'Dibatalkan') ? 'selected' : '' ?>>Dibatalkan</option>
                                </select>
                            </div>

                            <div class="col-md-12">
                                <label for="editKeterangan" class="form-label">5. Keterangan / Rincian Surat &amp; Keperluan <span class="text-danger">*</span></label>
                                <textarea id="editKeterangan" name="keterangan" class="form-control" rows="4" required><?= esc(old('keterangan') ?? $agenda['keterangan']) ?></textarea>
                            </div>
                        </div>

                        <div class="d-flex justify-content-between align-items-center mt-4 pt-3 border-top">
                            <a href="<?= base_url('agenda') ?>" class="btn btn-outline-secondary rounded-3 px-4 d-inline-flex align-items-center" style="min-height: 44px;">Batal</a>
                            <button type="submit" id="submitBtn" class="btn btn-update-gov px-4">
                                <i class="fa-solid fa-check me-1" aria-hidden="true"></i> Perbarui Catatan Surat
                            </button>
                        </div>
                    </form>
                </div>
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

            const editForm = document.getElementById('editForm');
            const submitBtn = document.getElementById('submitBtn');
            if (editForm && submitBtn) {
                editForm.addEventListener('submit', function () {
                    submitBtn.disabled = true;
                    submitBtn.textContent = 'Memperbarui data...';
                });
                window.addEventListener('pageshow', function () {
                    submitBtn.disabled = false;
                    submitBtn.innerHTML = '<i class="fa-solid fa-check me-1" aria-hidden="true"></i> Perbarui Catatan Surat';
                });
            }
        })();
    </script>
</body>
</html>
