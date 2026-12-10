<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk Sistem — Pelayanan Surat Kelurahan Bumirejo</title>
    <link rel="icon" type="image/x-icon" href="<?= base_url('assets/images/favicon.ico') ?>">
    <link rel="stylesheet" href="<?= base_url('assets/libs/bootstrap/css/bootstrap.min.css') ?>">
    <link rel="stylesheet" href="<?= base_url('assets/libs/bootstrap-icons/bootstrap-icons.css') ?>">
    <link rel="stylesheet" href="<?= base_url('assets/css/main.css') ?>">
    <style>
        body {
            background: linear-gradient(135deg, #f0fdf4 0%, #f5f7fb 55%, #ecfeff 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            color: #1e293b;
        }
        .login-shell {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 20px;
            box-shadow: 0 20px 45px -15px rgba(15, 23, 42, 0.08);
            overflow: hidden;
        }
        .login-aside {
            background: linear-gradient(155deg, #065f46 0%, #059669 60%, #0d9488 100%);
            color: #ffffff;
            padding: 2.5rem;
        }
        .step-pill {
            background: rgba(255, 255, 255, 0.14);
            border: 1px solid rgba(255, 255, 255, 0.22);
            border-radius: 14px;
            padding: 0.85rem 1rem;
        }
        .form-control-lg-civic {
            min-height: 48px;
            border-radius: 12px;
            border: 1px solid #cbd5e1;
            font-size: 0.95rem;
        }
        .form-control-lg-civic:focus {
            border-color: #059669;
            box-shadow: 0 0 0 4px rgba(5, 150, 105, 0.12);
        }
        .btn-civic-login {
            background: #059669;
            border: none;
            color: #fff;
            font-weight: 600;
            min-height: 48px;
            border-radius: 12px;
        }
        .btn-civic-login:hover {
            background: #047857;
            color: #fff;
        }
        .demo-chip {
            border: 1px solid #e2e8f0;
            background: #f8fafc;
            border-radius: 10px;
            padding: 0.45rem 0.7rem;
            font-size: 0.78rem;
            cursor: pointer;
            transition: all 0.15s ease;
        }
        .demo-chip:hover {
            border-color: #059669;
            background: #ecfdf5;
            color: #047857;
        }
    </style>
</head>
<body>
<div class="container py-4">
    <div class="row justify-content-center">
        <div class="col-lg-10 col-xl-9">
            <div class="login-shell">
                <div class="row g-0">
                    <div class="col-md-5 login-aside d-flex flex-column justify-content-between">
                        <div>
                            <div class="d-flex align-items-center gap-3 mb-4">
                                <div class="bg-white rounded-3 p-2 d-flex align-items-center justify-content-center" style="width: 48px; height: 48px;">
                                    <img src="<?= base_url('images/logo-magelang.svg') ?>" alt="Logo Kabupaten Magelang" width="34" height="34">
                                </div>
                                <div>
                                    <div class="small text-white-50 fw-semibold">Pemerintah Kab. Magelang</div>
                                    <div class="fw-bold fs-6">Kelurahan Bumirejo</div>
                                </div>
                            </div>

                            <h2 class="h4 fw-bold mb-2">Layanan Administrasi Surat Warga</h2>
                            <p class="small text-white-50 mb-4">Ajukan surat keterangan dan pantau status penyelesaiannya secara transparan tanpa harus bolak-balik ke kantor kelurahan.</p>

                            <div class="d-grid gap-2.5">
                                <div class="step-pill">
                                    <div class="fw-semibold small"><i class="bi bi-1-circle me-1"></i> Masuk dengan NIK</div>
                                    <div class="text-white-50" style="font-size: 0.78rem;">Gunakan 16 digit NIK yang terdaftar di Kelurahan Bumirejo.</div>
                                </div>
                                <div class="step-pill">
                                    <div class="fw-semibold small"><i class="bi bi-2-circle me-1"></i> Isi Keperluan Surat</div>
                                    <div class="text-white-50" style="font-size: 0.78rem;">Pilih jenis surat (SKU, Domisili, SKTM, Pengantar SKCK, dll).</div>
                                </div>
                                <div class="step-pill">
                                    <div class="fw-semibold small"><i class="bi bi-3-circle me-1"></i> Ambil Saat Siap</div>
                                    <div class="text-white-50" style="font-size: 0.78rem;">Datang ke loket ketika status berubah menjadi <strong>Siap Diambil</strong>.</div>
                                </div>
                            </div>
                        </div>

                        <div class="mt-4 pt-3 border-top border-white border-opacity-25 small text-white-50">
                            Jam Pelayanan Loket: Senin – Jumat, 08.00 – 15.30 WIB
                        </div>
                    </div>

                    <div class="col-md-7 p-4 p-md-5 d-flex flex-column justify-content-center">
                        <div class="mb-4">
                            <h1 class="h4 fw-bold text-dark mb-1">Selamat Datang Kembali</h1>
                            <p class="text-muted small mb-0">Silakan masukkan NIK dan kata sandi Anda untuk melanjutkan.</p>
                        </div>

                        <?php if (session()->getFlashdata('success')): ?>
                            <div class="alert alert-success border-0 rounded-3 small py-2.5">
                                <i class="bi bi-check-circle-fill me-1"></i> <?= esc(session()->getFlashdata('success')) ?>
                            </div>
                        <?php endif; ?>

                        <?php if (session()->getFlashdata('error')): ?>
                            <div class="alert alert-danger border-0 rounded-3 small py-2.5">
                                <i class="bi bi-exclamation-triangle-fill me-1"></i> <?= esc(session()->getFlashdata('error')) ?>
                            </div>
                        <?php endif; ?>

                        <form action="<?= base_url('login/process') ?>" method="POST" class="d-grid gap-3">
                            <?= csrf_field() ?>
                            <div>
                                <label for="nikInput" class="form-label fw-semibold small">Nomor Induk Kependudukan (NIK)</label>
                                <input type="text" name="nik" id="nikInput" inputmode="numeric" maxlength="16" class="form-control form-control-lg-civic" placeholder="Contoh: 3308092408990001" required autofocus>
                            </div>

                            <div>
                                <label for="passInput" class="form-label fw-semibold small">Kata Sandi</label>
                                <div class="input-group">
                                    <input type="password" name="password" id="passInput" class="form-control form-control-lg-civic border-end-0" placeholder="Masukkan kata sandi" required>
                                    <button type="button" class="btn btn-outline-secondary border-start-0" id="togglePass" style="border-color: #cbd5e1; border-radius: 0 12px 12px 0;" aria-label="Tampilkan kata sandi">
                                        <i class="bi bi-eye"></i>
                                    </button>
                                </div>
                            </div>

                            <button type="submit" class="btn btn-civic-login w-100 mt-1">
                                <i class="bi bi-box-arrow-in-right me-1"></i> Masuk ke Portal Pelayanan
                            </button>
                        </form>

                        <div class="text-center mt-3 small text-muted">
                            Belum punya akun warga? <a href="<?= base_url('register') ?>" class="fw-semibold text-success text-decoration-none">Daftar Mandiri dengan NIK</a>
                        </div>

                        <div class="mt-4 pt-3 border-top">
                            <div class="text-muted mb-2" style="font-size: 0.75rem; font-weight: 600;">Isi Otomatis Akun Demo (Klik untuk mencoba):</div>
                            <div class="d-flex flex-wrap gap-2">
                                <button type="button" class="demo-chip" onclick="fillDemo('3308090101010001', 'admin123')">
                                    <i class="bi bi-shield-check text-success me-1"></i> Admin Kelurahan
                                </button>
                                <button type="button" class="demo-chip" onclick="fillDemo('3308090202020002', 'pejabat123')">
                                    <i class="bi bi-person-workspace text-primary me-1"></i> Lurah / Pejabat
                                </button>
                                <button type="button" class="demo-chip" onclick="fillDemo('3308092408990001', 'warga123')">
                                    <i class="bi bi-person text-info me-1"></i> Warga Bumirejo
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    function fillDemo(nik, pass) {
        document.getElementById('nikInput').value = nik;
        document.getElementById('passInput').value = pass;
    }

    document.getElementById('togglePass').addEventListener('click', function () {
        const input = document.getElementById('passInput');
        const isPass = input.type === 'password';
        input.type = isPass ? 'text' : 'password';
        this.innerHTML = isPass ? '<i class="bi bi-eye-slash"></i>' : '<i class="bi bi-eye"></i>';
    });
</script>
</body>
</html>
