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
            --preset-bg: #ecfdf5;
            --preset-border: #a7f3d0;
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
            --preset-bg: rgba(6, 78, 59, 0.35);
            --preset-border: #065f46;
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
        .preset-box {
            background: var(--preset-bg);
            border: 1px solid var(--preset-border);
            border-radius: 12px;
        }
        .quick-preset-btn {
            font-size: 0.8rem;
            font-weight: 600;
            min-height: 44px;
            padding: 0.45rem 0.85rem;
            border-radius: 8px;
            border: 1px solid var(--card-border);
            background: var(--card-bg);
            color: var(--text-title);
            transition: background-color 0.15s ease, border-color 0.15s ease, color 0.15s ease;
        }
        .quick-preset-btn:hover {
            background: #065f46;
            color: #ffffff;
            border-color: #065f46;
        }
        .btn-gov-primary {
            background-color: #065f46;
            color: #ffffff;
            font-weight: 600;
            border: 1px solid #065f46;
            border-radius: 10px;
            min-height: 44px;
            padding: 0.625rem 1.5rem;
        }
        .btn-gov-primary:hover, .btn-gov-primary:focus-visible {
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
                    <a href="<?= base_url(session()->get('role') === 'warga' ? 'riwayat' : 'agenda') ?>" class="btn btn-outline-light btn-tap rounded-3" aria-label="Kembali" title="Kembali">
                        <i class="fa-solid fa-arrow-left" aria-hidden="true"></i>
                    </a>
                    <div class="bg-white rounded-3 p-1 d-flex align-items-center justify-content-center shrink-0" style="width: 44px; height: 44px;">
                        <img src="<?= base_url('images/logo-magelang.svg') ?>" alt="Lambang Kabupaten Magelang" width="36" height="36" style="width: 36px; height: 36px; object-fit: contain;">
                    </div>
                    <div>
                        <p class="small fw-semibold mb-0" style="color: #a7f3d0;">Pelayanan Administrasi Kelurahan Bumirejo</p>
                        <h1 class="h4 fw-bold mb-0 text-white">Pencatatan Permohonan Surat Warga</h1>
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
                        <strong>Gagal Menyimpan Data Pencatatan:</strong>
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
                            <i class="fa-solid fa-file-pen text-success me-2" aria-hidden="true"></i>
                            Input Lembar Registrasi Permohonan Surat
                        </h2>
                        <span class="badge text-bg-success px-3 py-2 font-monospace" style="border-radius: 8px; font-size: 0.85rem;">
                            No. Otomatis: <?= esc($auto_no_agenda) ?>
                        </span>
                    </div>

                    <form id="createForm" action="<?= base_url('agenda/store') ?>" method="POST" class="p-4">
                        <?= csrf_field() ?>

                        <div class="mb-4 p-3 preset-box">
                            <p class="small fw-bold mb-2" style="color: var(--text-title);">
                                <i class="fa-solid fa-list-check me-1 text-success" aria-hidden="true"></i>
                                Pilihan Cepat Jenis Surat
                            </p>
                            <div class="d-flex flex-wrap gap-2">
                                <button type="button" class="quick-preset-btn" data-kategori="Surat Keterangan Usaha (SKU)" data-keterangan="Permohonan Surat Keterangan Usaha (SKU) toko/usaha mikro untuk pengajuan modal usaha perbankan / KUR.">
                                    <i class="fa-solid fa-store me-1" aria-hidden="true"></i> SKU (Usaha)
                                </button>
                                <button type="button" class="quick-preset-btn" data-kategori="Surat Pengantar SKCK" data-keterangan="Permohonan Surat Pengantar SKCK Polsek/Polres untuk persyaratan melamar pekerjaan.">
                                    <i class="fa-solid fa-id-badge me-1" aria-hidden="true"></i> Pengantar SKCK
                                </button>
                                <button type="button" class="quick-preset-btn" data-kategori="Surat Keterangan Domisili" data-keterangan="Permohonan Surat Keterangan Domisili tempat tinggal sementara warga / pengurusan dokumen.">
                                    <i class="fa-solid fa-house-user me-1" aria-hidden="true"></i> Domisili
                                </button>
                                <button type="button" class="quick-preset-btn" data-kategori="Surat Keterangan Tidak Mampu (SKTM)" data-keterangan="Permohonan SKTM untuk persyaratan keringanan biaya pendidikan / pengobatan di RSUD.">
                                    <i class="fa-solid fa-hand-holding-heart me-1" aria-hidden="true"></i> SKTM
                                </button>
                                <button type="button" class="quick-preset-btn" data-kategori="Surat Pengantar Nikah (N1-N4)" data-keterangan="Permohonan Surat Pengantar Nikah (Formulir N1-N4) untuk pendaftaran ke Kantor Urusan Agama (KUA).">
                                    <i class="fa-solid fa-heart me-1" aria-hidden="true"></i> Pengantar Nikah
                                </button>
                                <button type="button" class="quick-preset-btn" data-kategori="Surat Keterangan Kelahiran" data-keterangan="Permohonan Surat Keterangan Kelahiran untuk penerbitan Akta Kelahiran di Disdukcapil.">
                                    <i class="fa-solid fa-baby me-1" aria-hidden="true"></i> Kelahiran
                                </button>
                                <button type="button" class="quick-preset-btn" data-kategori="Surat Keterangan Kematian" data-keterangan="Permohonan Surat Keterangan Kematian untuk pengurusan Akta Kematian &amp; hak waris.">
                                    <i class="fa-solid fa-file-medical me-1" aria-hidden="true"></i> Kematian
                                </button>
                                <button type="button" class="quick-preset-btn" data-kategori="Surat Keterangan Pindah" data-keterangan="Permohonan Surat Keterangan Pindah Domisili antar RT/RW/Kelurahan.">
                                    <i class="fa-solid fa-truck-moving me-1" aria-hidden="true"></i> Pindah
                                </button>
                                <button type="button" class="quick-preset-btn" data-kategori="Surat Keterangan Belum Menikah" data-keterangan="Permohonan Surat Keterangan Belum Menikah untuk persyaratan kerja / administrasi bank.">
                                    <i class="fa-solid fa-user-check me-1" aria-hidden="true"></i> Belum Menikah
                                </button>
                            </div>
                        </div>

                        <div class="row g-3">
                            <div class="col-md-6">
                                <label for="fieldNomor" class="form-label">1. Nomor Registrasi / Surat <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <span class="input-group-text border-end-0"><i class="fa-solid fa-hashtag text-success" aria-hidden="true"></i></span>
                                    <input type="text" name="nomor_agenda" id="fieldNomor" class="form-control border-start-0" value="<?= esc(old('nomor_agenda') ?? $auto_no_agenda) ?>" placeholder="B / 140 / 001 / 12 / 2026" required>
                                </div>
                                <small class="helper-text d-block mt-1">Format dinas: <strong>B / 140 / No. Urut / Bulan / Tahun</strong>.</small>
                            </div>

                            <div class="col-md-6">
                                <label for="fieldTanggal" class="form-label">2. Tanggal Permohonan <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <span class="input-group-text border-end-0"><i class="fa-regular fa-calendar text-primary" aria-hidden="true"></i></span>
                                    <input type="date" name="tanggal" id="fieldTanggal" class="form-control border-start-0" value="<?= esc(old('tanggal') ?? date('Y-m-d')) ?>" required>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <label for="fieldNama" class="form-label">3. Nama Pemohon / Warga <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <span class="input-group-text border-end-0"><i class="fa-solid fa-user text-info" aria-hidden="true"></i></span>
                                    <input type="text" name="nama" id="fieldNama" class="form-control border-start-0" value="<?= esc(old('nama', session()->get('role') === 'warga' ? session()->get('nama') : '')) ?>" placeholder="Nama lengkap pemohon" required <?= session()->get('role') === 'warga' ? 'readonly' : '' ?>>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <label for="fieldKtp" class="form-label">Nomor KTP / NIK Pemohon <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <span class="input-group-text border-end-0"><i class="fa-solid fa-id-card text-success" aria-hidden="true"></i></span>
                                    <input type="text" name="instansi" id="fieldKtp" maxlength="16" minlength="16" inputmode="numeric" class="form-control border-start-0" value="<?= esc(old('instansi', session()->get('role') === 'warga' ? session()->get('nik') : '')) ?>" placeholder="16 digit Nomor KTP / NIK" required <?= session()->get('role') === 'warga' ? 'readonly' : '' ?>>
                                </div>
                                <div id="nikValidationFeedback" class="mt-2" style="display: none;"></div>
                                <small class="helper-text d-block mt-1">Sistem otomatis memvalidasi NIK warga Kelurahan Bumirejo (awalan 330809).</small>
                            </div>

                            <div class="col-md-12">
                                <label for="fieldAlamat" class="form-label">4. Alamat Lengkap Pemohon <span class="text-danger">*</span></label>
                                <textarea name="alamat" id="fieldAlamat" class="form-control" rows="2" placeholder="Jalan, nomor rumah, RT/RW, lingkungan / dusun..." required><?= esc(old('alamat') ?? '') ?></textarea>
                            </div>

                            <div class="col-md-6">
                                <label for="fieldKategori" class="form-label">Jenis Surat Yang Diminta <span class="text-danger">*</span></label>
                                <?php $selectedKategori = old('kategori') ?? ''; ?>
                                <select name="kategori" id="fieldKategori" class="form-select" required>
                                    <?php foreach ($categories as $cat): ?>
                                        <option value="<?= esc($cat) ?>" <?= ($selectedKategori === $cat) ? 'selected' : '' ?>><?= esc($cat) ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>

                            <div class="col-md-6">
                                <label for="fieldStatus" class="form-label">Status Pelayanan Surat <span class="text-danger">*</span></label>
                                <?php $selectedStatus = old('status') ?? 'Dalam Proses'; ?>
                                <select name="status" id="fieldStatus" class="form-select" required>
                                    <option value="Dalam Proses" <?= ($selectedStatus === 'Dalam Proses') ? 'selected' : '' ?>>Dalam Proses</option>
                                    <option value="Siap Diambil" <?= ($selectedStatus === 'Siap Diambil') ? 'selected' : '' ?>>Siap Diambil</option>
                                    <option value="Selesai" <?= ($selectedStatus === 'Selesai') ? 'selected' : '' ?>>Selesai (Sudah Diberikan ke Warga)</option>
                                    <option value="Direncanakan" <?= ($selectedStatus === 'Direncanakan') ? 'selected' : '' ?>>Direncanakan</option>
                                    <option value="Dibatalkan" <?= ($selectedStatus === 'Dibatalkan') ? 'selected' : '' ?>>Dibatalkan</option>
                                </select>
                            </div>

                            <div class="col-md-12">
                                <label for="fieldKeterangan" class="form-label">5. Keterangan / Rincian Surat &amp; Keperluan <span class="text-danger">*</span></label>
                                <textarea name="keterangan" id="fieldKeterangan" class="form-control" rows="4" placeholder="Tuliskan rincian surat yang diminta dan keperluannya..." required><?= esc(old('keterangan') ?? '') ?></textarea>
                            </div>
                        </div>

                        <div class="d-flex justify-content-between align-items-center mt-4 pt-3 border-top">
                            <a href="<?= base_url('agenda') ?>" class="btn btn-outline-secondary rounded-3 px-4 d-inline-flex align-items-center" style="min-height: 44px;">Batal</a>
                            <button type="submit" id="submitBtn" class="btn btn-gov-primary px-4">
                                <i class="fa-solid fa-floppy-disk me-1" aria-hidden="true"></i> Simpan Pencatatan Surat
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

            const kategoriSelect = document.getElementById('fieldKategori');
            const keteranganArea = document.getElementById('fieldKeterangan');

            document.querySelectorAll('.quick-preset-btn').forEach(function (btn) {
                btn.addEventListener('click', function () {
                    const categoryName = btn.getAttribute('data-kategori') || '';
                    const defaultDesc = btn.getAttribute('data-keterangan') || '';
                    if (!kategoriSelect || !keteranganArea) return;

                    let found = false;
                    for (let i = 0; i < kategoriSelect.options.length; i++) {
                        if (kategoriSelect.options[i].value === categoryName) {
                            kategoriSelect.selectedIndex = i;
                            found = true;
                            break;
                        }
                    }
                    if (!found && categoryName) {
                        const opt = document.createElement('option');
                        opt.value = categoryName;
                        opt.textContent = categoryName;
                        opt.selected = true;
                        kategoriSelect.appendChild(opt);
                    }

                    keteranganArea.value = defaultDesc;
                    keteranganArea.focus();
                });
            });

            const fieldTanggal = document.getElementById('fieldTanggal');
            const fieldNomor = document.getElementById('fieldNomor');
            if (fieldTanggal && fieldNomor) {
                fieldTanggal.addEventListener('change', function () {
                    const val = this.value;
                    if (!val) return;
                    const parts = val.split('-');
                    if (parts.length === 3) {
                        const year = parts[0];
                        const month = parts[1];
                        const match = fieldNomor.value.match(/^(B\s*\/\s*140\s*\/\s*\d+)\s*\/\s*\d+\s*\/\s*\d+/i);
                        if (match) {
                            fieldNomor.value = match[1] + ' / ' + month + ' / ' + year;
                        }
                    }
                });
            }

            const createForm = document.getElementById('createForm');
            const submitBtn = document.getElementById('submitBtn');
            if (createForm && submitBtn) {
                createForm.addEventListener('submit', function () {
                    submitBtn.disabled = true;
                    submitBtn.textContent = 'Menyimpan data...';
                });
                window.addEventListener('pageshow', function () {
                    submitBtn.disabled = false;
                    submitBtn.innerHTML = '<i class="fa-solid fa-floppy-disk me-1" aria-hidden="true"></i> Simpan Pencatatan Surat';
                });
            }
        })();

// Validasi Otomatis Keaslian Warga Bumirejo via NIK
        const fieldKtp = document.getElementById('fieldKtp');
        const feedbackEl = document.getElementById('nikValidationFeedback');
        const fieldNama = document.getElementById('fieldNama');
        const fieldAlamat = document.getElementById('fieldAlamat');

        if (fieldKtp) {
            fieldKtp.addEventListener('input', function() {
                const nik = this.value.trim().replace(/\D/g, '');
                this.value = nik; // Pastikan hanya angka

                if (nik.length === 16) {
                    feedbackEl.style.display = 'block';
                    feedbackEl.innerHTML = '<div class="text-muted small"><i class="fa-solid fa-spinner fa-spin me-1"></i> Memvalidasi data kependudukan Bumirejo...</div>';

                    fetch('<?= base_url('api/cek-nik/') ?>' + nik)
                        .then(res => res.json())
                        .then(data => {
                            if (data.valid) {
                                feedbackEl.innerHTML = `
                                    <div class="alert alert-success py-2 px-3 rounded-3 small mb-0 d-flex align-items-center gap-2">
                                        <i class="fa-solid fa-circle-check text-success fs-5"></i>
                                        <div>
                                            <strong class="d-block text-success">Warga Sah Kelurahan Bumirejo Terverifikasi!</strong>
                                            <span>${data.data.nama} — RT ${data.data.rt} / RW ${data.data.rw}, Dusun ${data.data.dusun}</span>
                                        </div>
                                    </div>
                                `;
                                if (!fieldNama.value) fieldNama.value = data.data.nama;
                                if (!fieldAlamat.value) fieldAlamat.value = `RT ${data.data.rt} / RW ${data.data.rw}, Dusun ${data.data.dusun}, Kel. Bumirejo`;
                            } else {
                                feedbackEl.innerHTML = `
                                    <div class="alert alert-danger py-2 px-3 rounded-3 small mb-0 d-flex align-items-center gap-2">
                                        <i class="fa-solid fa-triangle-exclamation text-danger fs-5"></i>
                                        <div>
                                            <strong class="d-block text-danger">PERMOHONAN AKAN DITOLAK:</strong>
                                            <span>${data.alasan}</span>
                                        </div>
                                    </div>
                                `;
                            }
                        })
                        .catch(() => {
                            feedbackEl.style.display = 'none';
                        });
                } else if (nik.length > 0 && nik.length < 16) {
                    feedbackEl.style.display = 'block';
                    feedbackEl.innerHTML = `<span class="text-muted small">Masukkan 16 digit NIK (${nik.length}/16 digit)</span>`;
                } else {
                    feedbackEl.style.display = 'none';
                }
            });

            // Trigger otomatis jika sudah terisi (misal role warga)
            if (fieldKtp.value.trim().length === 16) {
                fieldKtp.dispatchEvent(new Event('input'));
            }
        }
    </script>
</body>
</html>
