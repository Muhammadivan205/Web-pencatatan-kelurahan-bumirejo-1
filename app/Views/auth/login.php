<!DOCTYPE html>
<html lang="id" data-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk Sistem - Buku Register Surat Kelurahan Bumirejo</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --bg-page: #f5f4ef;
            --bg-surface: #ffffff;
            --bg-subtle: #f8fafc;
            --bg-masthead: #064e3b;
            --border-color: #cbd5e1;
            --border-strong: #94a3b8;
            --text-primary: #0f172a;
            --text-secondary: #334155;
            --text-muted: #475569;
            --accent: #065f46;
            --accent-hover: #047857;
            --accent-active: #064e3b;
            --accent-rule: #d97706;
            --accent-tint: #ecfdf5;
            --accent-tint-border: #a7f3d0;
            --accent-tint-text: #064e3b;
            --danger-bg: #fef2f2;
            --danger-border: #fecaca;
            --danger-text: #991b1b;
            --focus-ring: #047857;
        }

        [data-theme="dark"] {
            --bg-page: #020617;
            --bg-surface: #0f172a;
            --bg-subtle: #1e293b;
            --bg-masthead: #022c22;
            --border-color: #334155;
            --border-strong: #475569;
            --text-primary: #f8fafc;
            --text-secondary: #e2e8f0;
            --text-muted: #cbd5e1;
            --accent: #10b981;
            --accent-hover: #34d399;
            --accent-active: #059669;
            --accent-rule: #f59e0b;
            --accent-tint: rgba(6, 78, 59, 0.45);
            --accent-tint-border: #065f46;
            --accent-tint-text: #a7f3d0;
            --danger-bg: rgba(127, 29, 29, 0.45);
            --danger-border: #991b1b;
            --danger-text: #fecaca;
            --focus-ring: #34d399;
        }

        *, *::before, *::after {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            font-family: 'Plus Jakarta Sans', system-ui, -apple-system, sans-serif;
            background-color: var(--bg-page);
            color: var(--text-primary);
            line-height: 1.5;
            -webkit-font-smoothing: antialiased;
        }

        h1, h2, h3 {
            font-family: 'Outfit', 'Plus Jakarta Sans', system-ui, sans-serif;
            margin: 0;
        }

        p {
            margin: 0;
        }

        a[href], button:not(:disabled), summary {
            cursor: pointer;
        }

        button:disabled {
            cursor: not-allowed;
            opacity: 0.72;
        }

        :focus-visible {
            outline: 2px solid var(--focus-ring);
            outline-offset: 2px;
        }

        /* Masthead Instansi */
        .masthead {
            background-color: var(--bg-masthead);
            color: #ffffff;
            border-bottom: 3px solid var(--accent-rule);
        }

        .container {
            width: 100%;
            max-width: 980px;
            margin: 0 auto;
            padding: 0 1.25rem;
        }

        .masthead-inner {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 1rem;
            padding: 1rem 0;
        }

        .brand-wrap {
            display: flex;
            align-items: center;
            gap: 0.875rem;
            min-width: 0;
        }

        .emblem-box {
            width: 48px;
            height: 48px;
            background-color: #ffffff;
            border-radius: 8px;
            padding: 4px;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        .emblem-box img {
            width: 40px;
            height: 40px;
            object-fit: contain;
            display: block;
        }

        .brand-kicker {
            font-size: 0.75rem;
            font-weight: 600;
            color: #a7f3d0;
            letter-spacing: 0.02em;
        }

        .brand-title {
            font-size: 1.125rem;
            font-weight: 700;
            color: #ffffff;
            line-height: 1.25;
        }

        .theme-btn {
            min-height: 44px;
            padding: 0.5rem 0.875rem;
            border-radius: 8px;
            border: 1px solid rgba(255, 255, 255, 0.35);
            background-color: rgba(255, 255, 255, 0.08);
            color: #ffffff;
            font-family: inherit;
            font-size: 0.8rem;
            font-weight: 600;
            white-space: nowrap;
            transition: background-color 0.15s ease;
        }

        .theme-btn:hover {
            background-color: rgba(255, 255, 255, 0.18);
        }

        /* Konten Utama */
        .page-main {
            flex: 1;
            display: flex;
            align-items: center;
            padding: 2.25rem 0;
        }

        .portal-grid {
            display: grid;
            grid-template-columns: 1fr;
            gap: 2rem;
            align-items: start;
        }

        @media (min-width: 820px) {
            .portal-grid {
                grid-template-columns: 1.05fr 1fr;
                gap: 2.75rem;
            }
        }

        /* Kolom Informasi Layanan (Non-Card Editorial Ledger) */
        .service-brief {
            padding-top: 0.25rem;
        }

        .service-tag {
            display: inline-block;
            font-size: 0.75rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.06em;
            color: var(--accent-tint-text);
            background-color: var(--accent-tint);
            border: 1px solid var(--accent-tint-border);
            padding: 0.25rem 0.625rem;
            border-radius: 4px;
            margin-bottom: 0.875rem;
        }

        .service-title {
            font-size: clamp(1.5rem, 2.5vw, 2rem);
            font-weight: 700;
            line-height: 1.2;
            color: var(--text-primary);
        }

        .service-lead {
            margin-top: 0.75rem;
            font-size: 0.95rem;
            color: var(--text-secondary);
            max-width: 46ch;
        }

        .ledger-list {
            margin: 1.75rem 0 0 0;
            padding: 0;
            list-style: none;
            border-top: 2px solid var(--text-primary);
        }

        .ledger-item {
            display: grid;
            grid-template-columns: 100px 1fr;
            gap: 0.75rem;
            padding: 0.875rem 0;
            border-bottom: 1px solid var(--border-color);
            font-size: 0.875rem;
        }

        .ledger-role {
            font-weight: 700;
            color: var(--text-primary);
        }

        .ledger-desc {
            color: var(--text-secondary);
        }

        /* Panel Form Login */
        .login-card {
            background-color: var(--bg-surface);
            border: 1px solid var(--border-color);
            border-top: 4px solid var(--bg-masthead);
            border-radius: 10px;
            padding: 1.75rem;
        }

        @media (min-width: 640px) {
            .login-card {
                padding: 2rem;
            }
        }

        .card-title {
            font-size: 1.25rem;
            font-weight: 700;
            color: var(--text-primary);
        }

        .card-subtitle {
            margin-top: 0.25rem;
            font-size: 0.875rem;
            color: var(--text-muted);
        }

        .alert {
            margin-top: 1.25rem;
            padding: 0.75rem 0.9rem;
            border-radius: 8px;
            font-size: 0.875rem;
            border: 1px solid transparent;
        }

        .alert-error {
            background-color: var(--danger-bg);
            border-color: var(--danger-border);
            color: var(--danger-text);
        }

        .alert-success {
            background-color: var(--accent-tint);
            border-color: var(--accent-tint-border);
            color: var(--accent-tint-text);
        }

        .login-form {
            margin-top: 1.5rem;
            display: flex;
            flex-direction: column;
            gap: 1.125rem;
        }

        .field-label {
            display: block;
            font-size: 0.875rem;
            font-weight: 600;
            color: var(--text-primary);
            margin-bottom: 0.375rem;
        }

        .field-input {
            width: 100%;
            min-height: 48px;
            padding: 0.625rem 0.875rem;
            font-family: inherit;
            font-size: 0.9375rem;
            color: var(--text-primary);
            background-color: var(--bg-surface);
            border: 1px solid var(--border-strong);
            border-radius: 8px;
            transition: border-color 0.15s ease, box-shadow 0.15s ease;
        }

        .field-input::placeholder {
            color: var(--text-muted);
            opacity: 0.85;
        }

        .field-input:focus {
            outline: none;
            border-color: var(--focus-ring);
            box-shadow: 0 0 0 3px rgba(5, 150, 105, 0.22);
        }

        .field-help {
            margin-top: 0.35rem;
            font-size: 0.78rem;
            color: var(--text-muted);
        }

        .password-wrap {
            position: relative;
        }

        .password-wrap .field-input {
            padding-right: 6.75rem;
        }

        .toggle-pw-btn {
            position: absolute;
            right: 2px;
            top: 50%;
            transform: translateY(-50%);
            min-height: 44px;
            min-width: 44px;
            padding: 0.35rem 0.65rem;
            border: 0;
            border-radius: 6px;
            background: transparent;
            color: var(--text-secondary);
            font-family: inherit;
            font-size: 0.78rem;
            font-weight: 600;
        }

        .toggle-pw-btn:hover {
            background-color: var(--bg-subtle);
            color: var(--text-primary);
        }

        .submit-btn {
            width: 100%;
            min-height: 46px;
            margin-top: 0.25rem;
            padding: 0.75rem 1rem;
            border: 0;
            border-radius: 8px;
            background-color: var(--accent);
            color: #ffffff;
            font-family: inherit;
            font-size: 0.9375rem;
            font-weight: 700;
            transition: background-color 0.15s ease;
        }

        [data-theme="dark"] .submit-btn {
            color: #022c22;
        }

        .submit-btn:hover:not(:disabled) {
            background-color: var(--accent-hover);
        }

        .submit-btn:active:not(:disabled) {
            background-color: var(--accent-active);
        }

        /* Panel Akun Uji (Non-Produksi) */
        .dev-accounts {
            margin-top: 1.5rem;
            border: 1px solid var(--border-color);
            border-radius: 8px;
            background-color: var(--bg-subtle);
            padding: 0.75rem 1rem;
            font-size: 0.8rem;
        }

        .dev-accounts summary {
            font-weight: 600;
            color: var(--text-primary);
            min-height: 28px;
            display: flex;
            align-items: center;
        }

        .dev-list {
            margin: 0.75rem 0 0 0;
            padding: 0;
            display: flex;
            flex-direction: column;
            gap: 0.5rem;
        }

        .dev-row {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 0.5rem;
            padding-top: 0.5rem;
            border-top: 1px dashed var(--border-color);
        }

        .dev-cred {
            color: var(--text-secondary);
        }

        .dev-cred dt {
            display: inline;
            font-weight: 700;
            color: var(--text-primary);
        }

        .dev-cred dd {
            display: inline;
            margin: 0 0 0 0.25rem;
            font-family: ui-monospace, SFMono-Regular, Menlo, monospace;
        }

        .fill-btn {
            min-height: 44px;
            padding: 0.375rem 0.75rem;
            border-radius: 6px;
            border: 1px solid var(--border-strong);
            background-color: var(--bg-surface);
            color: var(--text-primary);
            font-family: inherit;
            font-size: 0.78rem;
            font-weight: 600;
        }

        .fill-btn:hover {
            border-color: var(--accent);
        }

        /* Footer Instansi */
        .site-footer {
            border-top: 1px solid var(--border-color);
            background-color: var(--bg-surface);
            padding: 1rem 0;
            font-size: 0.8rem;
            color: var(--text-muted);
        }

        .footer-inner {
            display: flex;
            flex-wrap: wrap;
            justify-content: space-between;
            gap: 0.5rem 1.5rem;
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

    <header class="masthead">
        <div class="container masthead-inner">
            <div class="brand-wrap">
                <div class="emblem-box">
                    <img src="<?= base_url('images/logo-magelang.svg') ?>" alt="Lambang Kabupaten Magelang" width="40" height="40">
                </div>
                <div>
                    <p class="brand-kicker">Pemerintah Kabupaten Magelang, Kec. Mungkid</p>
                    <p class="brand-title">Kelurahan Bumirejo</p>
                </div>
            </div>
            <button type="button" id="themeToggle" class="theme-btn" aria-label="Ganti tema tampilan terang atau gelap" aria-pressed="false">
                Mode Gelap
            </button>

        </div>
    </header>

    <main class="page-main">
        <div class="container">
            <div class="portal-grid">

                <section class="service-brief" aria-labelledby="portal-heading">
                    <span class="service-tag">Administrasi Pelayanan Umum</span>
                    <h1 id="portal-heading" class="service-title">
                        Buku Pencatatan &amp; Pelayanan Surat Warga
                    </h1>
                    <p class="service-lead">
                        Portal internal dan layanan warga untuk mencatat registrasi surat keterangan, memantau status berkas, serta mencetak buku register resmi Kelurahan Bumirejo.
                    </p>

                    <ul class="ledger-list" aria-label="Hak akses pengguna sistem">
                        <li class="ledger-item">
                            <span class="ledger-role">Admin</span>
                            <span class="ledger-desc">Mencatat nomor agenda surat, memperbarui data pemohon, mengubah status, dan mencetak register.</span>
                        </li>
                        <li class="ledger-item">
                            <span class="ledger-role">Pejabat</span>
                            <span class="ledger-desc">Memantau rekapitulasi permohonan harian, memperbarui status penyelesaian, dan mencetak laporan.</span>
                        </li>
                        <li class="ledger-item">
                            <span class="ledger-role">Warga</span>
                            <span class="ledger-desc">Mengajukan pencatatan permohonan surat dan memantau status proses berkas.</span>
                        </li>
                    </ul>
                </section>

                <section class="login-card" aria-labelledby="login-heading">
                    <h2 id="login-heading" class="card-title">Masuk ke Buku Register</h2>
                    <p class="card-subtitle">Masukkan 16 digit NIK dan kata sandi akun terdaftar.</p>

                    <?php if (session()->getFlashdata('error')): ?>
                        <div role="alert" class="alert alert-error">
                            <strong>Gagal masuk:</strong> <?= esc(session()->getFlashdata('error')) ?>
                        </div>
                    <?php endif; ?>

                    <?php if (session()->getFlashdata('success')): ?>
                        <div role="status" class="alert alert-success">
                            <?= esc(session()->getFlashdata('success')) ?>
                        </div>
                    <?php endif; ?>

                    <form id="loginForm" action="<?= base_url('login/process') ?>" method="post" class="login-form">
                        <?= csrf_field() ?>

                        <div>
                            <label for="nik" class="field-label">NIK (Nomor Induk Kependudukan)</label>
                            <input
                                type="text"
                                id="nik"
                                name="nik"
                                inputmode="numeric"
                                pattern="[0-9]{16}"
                                maxlength="16"
                                autocomplete="username"
                                aria-describedby="nik-help"
                                title="NIK harus terdiri dari 16 digit angka"
                                required
                                value="<?= esc(old('nik') ?? '') ?>"
                                placeholder="Contoh: 3308090101010001"
                                class="field-input"
                            >
                            <p id="nik-help" class="field-help">16 digit angka sesuai Kartu Tanda Penduduk.</p>
                        </div>

                        <div>
                            <label for="password" class="field-label">Kata Sandi</label>
                            <div class="password-wrap">
                                <input
                                    type="password"
                                    id="password"
                                    name="password"
                                    autocomplete="current-password"
                                    required
                                    placeholder="Masukkan kata sandi"
                                    class="field-input"
                                >
                                <button
                                    type="button"
                                    id="togglePassword"
                                    class="toggle-pw-btn"
                                    aria-label="Tampilkan kata sandi"
                                    aria-pressed="false"
                                >
                                    Tampilkan
                                </button>
                            </div>
                        </div>

                        <button type="submit" id="submitBtn" class="submit-btn">
                            Masuk Sistem
                        </button>
                    </form>

                    <?php if (ENVIRONMENT !== 'production'): ?>
                        <details class="dev-accounts">
                            <summary>Akun Uji Coba (Mode Pengembangan)</summary>
                            <dl class="dev-list">
                                <div class="dev-row">
                                    <div class="dev-cred">
                                        <dt>Admin:</dt>
                                        <dd>3308090101010001 / admin123</dd>
                                    </div>
                                    <button type="button" class="fill-btn js-fill-demo" data-nik="3308090101010001" data-password="admin123">Isi Form</button>
                                </div>
                                <div class="dev-row">
                                    <div class="dev-cred">
                                        <dt>Pejabat:</dt>
                                        <dd>3308090202020002 / pejabat123</dd>
                                    </div>
                                    <button type="button" class="fill-btn js-fill-demo" data-nik="3308090202020002" data-password="pejabat123">Isi Form</button>
                                </div>
                                <div class="dev-row">
                                    <div class="dev-cred">
                                        <dt>Warga:</dt>
                                        <dd>3308092408990001 / warga123</dd>
                                    </div>
                                    <button type="button" class="fill-btn js-fill-demo" data-nik="3308092408990001" data-password="warga123">Isi Form</button>
                                </div>
                            </dl>
                        </details>
                    <?php endif; ?>
                </section>

            </div>
        </div>
    </main>

    <footer class="site-footer">
        <div class="container footer-inner">
            <span>Kantor Kelurahan Bumirejo, Jl. Bumirejo, Kec. Mungkid, Kab. Magelang 56512</span>
            <span>Email: kelurahan.bumirejo@magelangkab.go.id</span>
        </div>
    </footer>

    <script>
        (function () {
            const root = document.documentElement;
            const themeToggle = document.getElementById('themeToggle');
            const nikInput = document.getElementById('nik');
            const passwordInput = document.getElementById('password');
            const toggleBtn = document.getElementById('togglePassword');
            const loginForm = document.getElementById('loginForm');
            const submitBtn = document.getElementById('submitBtn');

            const applyTheme = function (theme) {
                const mode = theme === 'dark' ? 'dark' : 'light';
                root.setAttribute('data-theme', mode);
                localStorage.setItem('theme', mode);
                if (themeToggle) {
                    const isDark = mode === 'dark';
                    themeToggle.textContent = isDark ? 'Mode Terang' : 'Mode Gelap';
                    themeToggle.setAttribute('aria-pressed', String(isDark));
                }
            };

            applyTheme(localStorage.getItem('theme') || 'light');

            if (themeToggle) {
                themeToggle.addEventListener('click', function () {
                    const current = root.getAttribute('data-theme');
                    applyTheme(current === 'dark' ? 'light' : 'dark');
                });
            }

            if (nikInput) {
                nikInput.addEventListener('input', function () {
                    const digitsOnly = nikInput.value.replace(/\D/g, '').slice(0, 16);
                    if (nikInput.value !== digitsOnly) {
                        nikInput.value = digitsOnly;
                    }
                });
            }

            if (passwordInput && toggleBtn) {
                toggleBtn.addEventListener('click', function () {
                    const isHidden = passwordInput.type === 'password';
                    passwordInput.type = isHidden ? 'text' : 'password';
                    toggleBtn.textContent = isHidden ? 'Sembunyikan' : 'Tampilkan';
                    toggleBtn.setAttribute('aria-pressed', String(isHidden));
                    toggleBtn.setAttribute('aria-label', isHidden ? 'Sembunyikan kata sandi' : 'Tampilkan kata sandi');
                });
            }

            document.querySelectorAll('.js-fill-demo').forEach(function (btn) {
                btn.addEventListener('click', function () {
                    if (nikInput) nikInput.value = btn.getAttribute('data-nik') || '';
                    if (passwordInput) passwordInput.value = btn.getAttribute('data-password') || '';
                    if (submitBtn) submitBtn.focus();
                });
            });

            if (loginForm && submitBtn) {
                loginForm.addEventListener('submit', function () {
                    submitBtn.disabled = true;
                    submitBtn.textContent = 'Memeriksa akun...';
                });

                window.addEventListener('pageshow', function () {
                    submitBtn.disabled = false;
                    submitBtn.textContent = 'Masuk Sistem';
                });
            }
        })();
    </script>
</body>
</html>
