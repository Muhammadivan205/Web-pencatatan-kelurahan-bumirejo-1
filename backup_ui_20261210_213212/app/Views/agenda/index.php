<?= $this->extend('layouts/app') ?>
<?= $this->section('content') ?>

<?php
$role            = session()->get('role');
$canCreate       = in_array($role, ['admin', 'warga'], true);
$canUpdateStatus = in_array($role, ['admin', 'pejabat'], true);
$isAdmin         = ($role === 'admin');

$todayStr        = date('Y-m-d');
$sevenDaysAgoStr = date('Y-m-d', strtotime('-7 days'));
$monthStartStr   = date('Y-m-01');
$monthEndStr     = date('Y-m-t');

$activeTglAwal   = $filters['tgl_awal'] ?? '';
$activeTglAkhir  = $filters['tgl_akhir'] ?? '';
$hasActiveFilter = !empty($filters['search']) || !empty($filters['kategori']) || !empty($filters['status']) || !empty($activeTglAwal) || !empty($activeTglAkhir);

$isShortcutAll   = ($activeTglAwal === '' && $activeTglAkhir === '');
$isShortcutToday = ($activeTglAwal === $todayStr && $activeTglAkhir === $todayStr);
$isShortcut7Days = ($activeTglAwal === $sevenDaysAgoStr && $activeTglAkhir === $todayStr);
$isShortcutMonth = ($activeTglAwal === $monthStartStr && $activeTglAkhir === $monthEndStr);

$dayNamesId = [
    'Sunday'    => 'Minggu',
    'Monday'    => 'Senin',
    'Tuesday'   => 'Selasa',
    'Wednesday' => 'Rabu',
    'Thursday'  => 'Kamis',
    'Friday'    => 'Jumat',
    'Saturday'  => 'Sabtu',
];

$getStatusBadgeClass = static function (string $status): string {
    return match ($status) {
        'Selesai'                         => 'bg-emerald-950/80 text-emerald-300 border-emerald-700/70',
        'Siap Diambil'                    => 'bg-teal-950/80 text-teal-300 border-teal-700/70',
        'Dalam Proses', 'Sedang Diproses' => 'bg-amber-950/80 text-amber-300 border-amber-700/70',
        'Dibatalkan'                      => 'bg-red-950/80 text-red-300 border-red-700/70',
        default                           => 'bg-slate-800 text-slate-200 border-slate-700',
    };
};

$getInitials = static function (string $name): string {
    $parts = preg_split('/\s+/', trim($name)) ?: [];
    $first = isset($parts[0]) && $parts[0] !== '' ? mb_substr($parts[0], 0, 1) : '?';
    $second = isset($parts[1]) && $parts[1] !== '' ? mb_substr($parts[1], 0, 1) : '';
    return mb_strtoupper($first . $second);
};
?>

<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
<style>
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

<div class="space-y-6">

    <!-- Header Register Instansi -->
    <section aria-labelledby="page-heading" class="bg-slate-900 border border-slate-800 border-l-4 border-l-emerald-500 rounded-xl p-5 sm:p-6 flex flex-col lg:flex-row lg:items-center justify-between gap-4">
        <div class="flex items-start sm:items-center gap-4">
            <div class="w-12 h-12 bg-white rounded-lg p-1.5 flex items-center justify-center shrink-0">
                <img src="<?= base_url('images/logo-magelang.svg') ?>" alt="Lambang Kabupaten Magelang" width="40" height="40" class="w-10 h-10 object-contain">
            </div>
            <div>
                <p class="text-xs font-medium text-emerald-300">
                    Pemerintah Kabupaten Magelang, Kec. Mungkid, Kel. Bumirejo
                </p>
                <h1 id="page-heading" class="text-xl sm:text-2xl font-bold text-white mt-0.5 leading-snug">
                    Buku Pencatatan Pelayanan Surat Warga
                </h1>
            </div>
        </div>

        <div class="flex flex-wrap items-center gap-2.5">
            <div class="bg-slate-950 border border-slate-800 rounded-lg px-3.5 min-h-[44px] text-xs font-medium text-slate-200 flex items-center gap-2 tabular-nums">
                <i class="fa-regular fa-clock text-emerald-400" aria-hidden="true"></i>
                <span id="liveClock">Memuat waktu...</span>
            </div>
            <?php if ($canCreate): ?>
                <a href="<?= base_url('agenda/tambah') ?>" class="min-h-[44px] bg-emerald-500 hover:bg-emerald-400 text-slate-950 font-bold text-xs px-4 py-2.5 rounded-lg transition-colors flex items-center gap-2 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-emerald-300">
                    <i class="fa-solid fa-plus" aria-hidden="true"></i>
                    <span>Catat Surat Baru</span>
                </a>
            <?php endif; ?>
            <a href="<?= base_url('agenda/print?' . http_build_query($filters ?? [])) ?>" target="_blank" rel="noopener" class="min-h-[44px] bg-slate-800 hover:bg-slate-700 text-slate-100 border border-slate-700 font-semibold text-xs px-4 py-2.5 rounded-lg transition-colors flex items-center gap-2 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-emerald-400">
                <i class="fa-solid fa-print text-emerald-400" aria-hidden="true"></i>
                <span>Cetak Register</span>
            </a>
        </div>
    </section>

    <!-- Ringkasan Statistik (Asimetris: Fokus Penyelesaian + Rincian Status) -->
    <section aria-label="Ringkasan statistik pelayanan surat" class="grid grid-cols-1 lg:grid-cols-12 gap-4">
        <div class="lg:col-span-5 bg-slate-900 border border-slate-800 rounded-xl p-5 flex flex-col justify-between">
            <div class="flex items-start justify-between gap-4">
                <div>
                    <p class="text-xs font-semibold uppercase tracking-wide text-slate-300">Total Register Tercatat</p>
                    <p class="text-3xl font-bold text-white mt-1 tabular-nums"><?= number_format($stats['total'] ?? 0) ?></p>
                </div>
                <div class="text-right">
                    <p class="text-xs font-medium text-slate-300">Selesai Diserahkan</p>
                    <p class="text-xl font-bold text-emerald-400 mt-0.5 tabular-nums"><?= number_format($stats['selesai'] ?? 0) ?></p>
                </div>
            </div>

            <div class="mt-4 pt-3.5 border-t border-slate-800">
                <div class="flex justify-between text-xs text-slate-300 mb-1.5">
                    <span>Tingkat Penyelesaian (Selesai + Siap Diambil)</span>
                    <span class="font-bold text-emerald-300 tabular-nums"><?= (int) ($stats['percentSelesai'] ?? 0) ?>%</span>
                </div>
                <div class="w-full bg-slate-800 rounded-full h-2 overflow-hidden" role="progressbar" aria-valuenow="<?= (int) ($stats['percentSelesai'] ?? 0) ?>" aria-valuemin="0" aria-valuemax="100" aria-label="Persentase penyelesaian surat">
                    <div class="bg-emerald-500 h-2 rounded-full" style="width: <?= (int) ($stats['percentSelesai'] ?? 0) ?>%"></div>
                </div>
            </div>
        </div>

        <div class="lg:col-span-7 bg-slate-900 border border-slate-800 rounded-xl grid grid-cols-1 sm:grid-cols-3 divide-y sm:divide-y-0 sm:divide-x divide-slate-800">
            <div class="p-5 flex flex-col justify-between">
                <p class="text-xs font-semibold uppercase tracking-wide text-slate-300">Permohonan Hari Ini</p>
                <p class="text-2xl font-bold text-white mt-2 tabular-nums"><?= number_format($stats['today'] ?? 0) ?></p>
                <p class="text-xs text-slate-400 mt-2">Tanggal <?= date('d/m/Y') ?></p>
            </div>
            <div class="p-5 flex flex-col justify-between">
                <p class="text-xs font-semibold uppercase tracking-wide text-slate-300">Dalam Proses</p>
                <p class="text-2xl font-bold text-amber-300 mt-2 tabular-nums"><?= number_format($stats['proses'] ?? 0) ?></p>
                <p class="text-xs text-slate-400 mt-2">Berkas sedang dikerjakan</p>
            </div>
            <div class="p-5 flex flex-col justify-between">
                <p class="text-xs font-semibold uppercase tracking-wide text-slate-300">Siap Diambil</p>
                <p class="text-2xl font-bold text-teal-300 mt-2 tabular-nums"><?= number_format($stats['siapAmbil'] ?? 0) ?></p>
                <p class="text-xs text-slate-400 mt-2">Menunggu pengambilan warga</p>
            </div>
        </div>
    </section>

    <!-- Notifikasi Feedback -->
    <?php if (session()->getFlashdata('success')): ?>
        <div role="status" class="bg-emerald-950/70 border border-emerald-700 text-emerald-200 px-4 py-3 rounded-xl text-sm flex items-center gap-2.5">
            <i class="fa-solid fa-circle-check text-emerald-400" aria-hidden="true"></i>
            <span><strong class="font-semibold">Berhasil:</strong> <?= session()->getFlashdata('success') ?></span>
        </div>
    <?php endif; ?>

    <?php if (session()->getFlashdata('error')): ?>
        <div role="alert" class="bg-red-950/70 border border-red-700 text-red-200 px-4 py-3 rounded-xl text-sm flex items-center gap-2.5">
            <i class="fa-solid fa-triangle-exclamation text-red-400" aria-hidden="true"></i>
            <span><strong class="font-semibold">Perhatian:</strong> <?= session()->getFlashdata('error') ?></span>
        </div>
    <?php endif; ?>

    <!-- Panel Filter & Tabel Register -->
    <section aria-labelledby="register-section-title" class="bg-slate-900 border border-slate-800 rounded-xl overflow-hidden">
        <div class="p-5 border-b border-slate-800 space-y-4">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                <div>
                    <h2 id="register-section-title" class="font-bold text-white text-base">Daftar Registrasi Permohonan Surat</h2>
                    <p class="text-xs text-slate-400 mt-0.5">Menampilkan <?= count($agenda) ?> data pencatatan.</p>
                </div>

                <div class="flex flex-wrap items-center gap-1.5 text-xs" role="group" aria-label="Pintasan rentang waktu">
                    <a href="<?= base_url('agenda') ?>" class="px-3 py-1.5 rounded-lg border font-medium transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-emerald-400 <?= $isShortcutAll ? 'bg-emerald-700 border-emerald-500 text-white' : 'bg-slate-800 border-slate-700 text-slate-200 hover:bg-slate-700' ?>">Semua</a>
                    <a href="<?= base_url('agenda?tgl_awal=' . $todayStr . '&tgl_akhir=' . $todayStr) ?>" class="px-3 py-1.5 rounded-lg border font-medium transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-emerald-400 <?= $isShortcutToday ? 'bg-emerald-700 border-emerald-500 text-white' : 'bg-slate-800 border-slate-700 text-slate-200 hover:bg-slate-700' ?>">Hari Ini</a>
                    <a href="<?= base_url('agenda?tgl_awal=' . $sevenDaysAgoStr . '&tgl_akhir=' . $todayStr) ?>" class="px-3 py-1.5 rounded-lg border font-medium transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-emerald-400 <?= $isShortcut7Days ? 'bg-emerald-700 border-emerald-500 text-white' : 'bg-slate-800 border-slate-700 text-slate-200 hover:bg-slate-700' ?>">7 Hari Terakhir</a>
                    <a href="<?= base_url('agenda?tgl_awal=' . $monthStartStr . '&tgl_akhir=' . $monthEndStr) ?>" class="px-3 py-1.5 rounded-lg border font-medium transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-emerald-400 <?= $isShortcutMonth ? 'bg-emerald-700 border-emerald-500 text-white' : 'bg-slate-800 border-slate-700 text-slate-200 hover:bg-slate-700' ?>">Bulan Ini</a>
                </div>
            </div>

            <form action="<?= base_url('agenda') ?>" method="GET" class="grid grid-cols-1 md:grid-cols-12 gap-3 items-end">
                <div class="md:col-span-3">
                    <label for="filter-search" class="block text-[11px] font-semibold text-slate-300 mb-1">Kata Kunci</label>
                    <input id="filter-search" type="text" name="search" placeholder="Nomor, NIK, nama, alamat..." value="<?= esc($filters['search'] ?? '') ?>" class="w-full min-h-[44px] bg-slate-950 border border-slate-700 rounded-lg px-3 py-2 text-xs text-white placeholder-slate-400 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-emerald-400">
                </div>

                <div class="md:col-span-3">
                    <label for="filter-kategori" class="block text-[11px] font-semibold text-slate-300 mb-1">Jenis Surat</label>
                    <select id="filter-kategori" name="kategori" class="w-full min-h-[44px] bg-slate-950 border border-slate-700 rounded-lg px-3 py-2 text-xs text-white focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-emerald-400">
                        <option value="">Semua Jenis Surat</option>
                        <?php foreach (($categories ?? []) as $cat): ?>
                            <option value="<?= esc($cat) ?>" <?= (($filters['kategori'] ?? '') == $cat) ? 'selected' : '' ?>><?= esc($cat) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="md:col-span-2">
                    <label for="filter-status" class="block text-[11px] font-semibold text-slate-300 mb-1">Status</label>
                    <select id="filter-status" name="status" class="w-full min-h-[44px] bg-slate-950 border border-slate-700 rounded-lg px-3 py-2 text-xs text-white focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-emerald-400">
                        <option value="">Semua Status</option>
                        <option value="Selesai" <?= (($filters['status'] ?? '') == 'Selesai') ? 'selected' : '' ?>>Selesai</option>
                        <option value="Siap Diambil" <?= (($filters['status'] ?? '') == 'Siap Diambil') ? 'selected' : '' ?>>Siap Diambil</option>
                        <option value="Dalam Proses" <?= (($filters['status'] ?? '') == 'Dalam Proses') ? 'selected' : '' ?>>Dalam Proses</option>
                        <option value="Direncanakan" <?= (($filters['status'] ?? '') == 'Direncanakan') ? 'selected' : '' ?>>Direncanakan</option>
                        <option value="Dibatalkan" <?= (($filters['status'] ?? '') == 'Dibatalkan') ? 'selected' : '' ?>>Dibatalkan</option>
                    </select>
                </div>

                <div class="md:col-span-3 grid grid-cols-2 gap-1.5">
                    <div>
                        <label for="filter-tgl-awal" class="block text-[11px] font-semibold text-slate-300 mb-1">Dari Tanggal</label>
                        <input id="filter-tgl-awal" type="date" name="tgl_awal" value="<?= esc($activeTglAwal) ?>" class="w-full min-h-[44px] bg-slate-950 border border-slate-700 rounded-lg px-2.5 py-2 text-xs text-white focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-emerald-400">
                    </div>
                    <div>
                        <label for="filter-tgl-akhir" class="block text-[11px] font-semibold text-slate-300 mb-1">Sampai Tanggal</label>
                        <input id="filter-tgl-akhir" type="date" name="tgl_akhir" value="<?= esc($activeTglAkhir) ?>" class="w-full min-h-[44px] bg-slate-950 border border-slate-700 rounded-lg px-2.5 py-2 text-xs text-white focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-emerald-400">
                    </div>
                </div>

                <div class="md:col-span-1 flex gap-1.5">
                    <button type="submit" aria-label="Terapkan filter pencarian" title="Terapkan Filter" class="flex-1 min-h-[44px] bg-emerald-500 hover:bg-emerald-400 text-slate-950 rounded-lg px-3 py-2 text-xs font-bold transition-colors flex items-center justify-center focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-emerald-300">
                        <i class="fa-solid fa-filter" aria-hidden="true"></i>
                    </button>
                    <a href="<?= base_url('agenda') ?>" aria-label="Reset semua filter" title="Reset Filter" class="min-w-[44px] min-h-[44px] bg-slate-800 hover:bg-slate-700 text-slate-200 border border-slate-700 rounded-lg px-3 py-2 text-xs flex items-center justify-center transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-emerald-400">
                        <i class="fa-solid fa-rotate-left" aria-hidden="true"></i>
                    </a>
                </div>
            </form>
        </div>

        <?php if (empty($agenda)): ?>
            <div class="py-12 px-6 text-center">
                <p class="text-sm font-semibold text-slate-200">
                    <?= $hasActiveFilter ? 'Tidak ada data pencatatan surat yang cocok dengan filter.' : 'Belum ada data pencatatan permohonan surat.' ?>
                </p>
                <p class="text-xs text-slate-400 mt-1">
                    <?php if ($hasActiveFilter): ?>
                        Ubah kata kunci atau reset filter untuk melihat seluruh data.
                    <?php elseif ($canCreate): ?>
                        Mulai pencatatan dengan menekan tombol Catat Surat Baru.
                    <?php else: ?>
                        Belum ada permohonan surat yang tercatat di buku register.
                    <?php endif; ?>
                </p>
                <div class="mt-4 flex justify-center gap-2">
                    <?php if ($hasActiveFilter): ?>
                        <a href="<?= base_url('agenda') ?>" class="min-h-[44px] inline-flex items-center px-4 py-2 rounded-lg bg-slate-800 hover:bg-slate-700 border border-slate-700 text-xs font-semibold text-white">
                            Reset Filter
                        </a>
                    <?php elseif ($canCreate): ?>
                        <a href="<?= base_url('agenda/tambah') ?>" class="min-h-[44px] inline-flex items-center px-4 py-2 rounded-lg bg-emerald-500 hover:bg-emerald-400 text-xs font-bold text-slate-950">
                            Catat Surat Baru
                        </a>
                    <?php endif; ?>
                </div>
            </div>
        <?php else: ?>
            <!-- Tampilan Mobile (< md): Kartu Terstruktur Tanpa Scroll Horizontal -->
            <div class="md:hidden divide-y divide-slate-800">
                <?php $noMobile = 1; foreach ($agenda as $item): ?>
                    <?php
                    $statusText  = (string) ($item['status'] ?? 'Dalam Proses');
                    $statusBadge = $getStatusBadgeClass($statusText);
                    $dayEn       = date('l', strtotime($item['tanggal']));
                    $dayId       = $dayNamesId[$dayEn] ?? $dayEn;
                    ?>
                    <article class="p-4 space-y-3">
                        <div class="flex items-start justify-between gap-3">
                            <div>
                                <span class="text-[11px] font-semibold text-slate-400">#<?= $noMobile++ ?></span>
                                <p class="font-mono text-xs font-bold text-emerald-300 mt-0.5"><?= esc($item['nomor_agenda'] ?? '-') ?></p>
                            </div>
                            <?php if ($canUpdateStatus): ?>
                                <button
                                    type="button"
                                    class="js-toggle-status min-h-[36px] px-3 py-1 rounded-md text-xs font-semibold border <?= $statusBadge ?> hover:brightness-110 transition focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-emerald-400"
                                    data-id="<?= (int) $item['id'] ?>"
                                    data-status="<?= esc($statusText) ?>"
                                    data-nomor="<?= esc($item['nomor_agenda'] ?? '-') ?>"
                                    aria-label="Ubah status surat <?= esc($item['nomor_agenda'] ?? '') ?> (saat ini <?= esc($statusText) ?>)"
                                >
                                    <?= esc($statusText) ?>
                                </button>
                            <?php else: ?>
                                <span class="px-3 py-1 rounded-md text-xs font-semibold border <?= $statusBadge ?>">
                                    <?= esc($statusText) ?>
                                </span>
                            <?php endif; ?>
                        </div>

                        <div>
                            <a href="<?= base_url('agenda/detail-view/' . $item['id']) ?>" class="text-sm font-bold text-white hover:text-emerald-300">
                                <?= esc($item['nama']) ?>
                            </a>
                            <?php if (!empty($item['instansi'])): ?>
                                <p class="text-xs text-slate-400 tabular-nums">NIK: <?= esc($item['instansi']) ?></p>
                            <?php endif; ?>
                            <p class="text-xs text-slate-300 mt-1"><?= esc($item['alamat']) ?></p>
                        </div>

                        <div class="bg-slate-950 border border-slate-800 rounded-lg p-3 space-y-1">
                            <p class="text-[11px] font-semibold text-emerald-300"><?= esc($item['kategori'] ?: 'Surat Keterangan') ?></p>
                            <p class="text-xs text-slate-300"><?= esc($item['keterangan'] ?? '-') ?></p>
                            <p class="text-[11px] text-slate-400 pt-1"><?= esc($dayId) ?>, <?= date('d/m/Y', strtotime($item['tanggal'])) ?></p>
                        </div>

                        <div class="flex flex-wrap gap-2 pt-1">
                            <a href="<?= base_url('agenda/detail-view/' . $item['id']) ?>" class="flex-1 min-h-[44px] bg-slate-800 hover:bg-slate-700 border border-slate-700 text-slate-100 rounded-lg text-xs font-semibold flex items-center justify-center gap-1.5">
                                <i class="fa-solid fa-eye text-blue-400" aria-hidden="true"></i>
                                <span>Detail</span>
                            </a>
                            <?php if ($isAdmin): ?>
                                <a href="<?= base_url('agenda/edit/' . $item['id']) ?>" class="flex-1 min-h-[44px] bg-slate-800 hover:bg-slate-700 border border-slate-700 text-amber-300 rounded-lg text-xs font-semibold flex items-center justify-center gap-1.5">
                                    <i class="fa-solid fa-pen-to-square" aria-hidden="true"></i>
                                    <span>Edit</span>
                                </a>
                                <button
                                    type="button"
                                    class="js-delete-agenda min-w-[44px] min-h-[44px] px-3 bg-red-950/60 hover:bg-red-900/70 border border-red-800 text-red-300 rounded-lg text-xs font-semibold flex items-center justify-center gap-1.5"
                                    data-url="<?= base_url('agenda/delete/' . $item['id']) ?>"
                                    data-nomor="<?= esc($item['nomor_agenda'] ?? '') ?>"
                                    aria-label="Hapus pencatatan surat <?= esc($item['nomor_agenda'] ?? '') ?>"
                                >
                                    <i class="fa-solid fa-trash-can" aria-hidden="true"></i>
                                    <span>Hapus</span>
                                </button>
                            <?php endif; ?>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>

            <!-- Tampilan Desktop (>= md): Tabel Register -->
            <div class="hidden md:block overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-slate-950/80 border-b border-slate-800 text-[11px] uppercase tracking-wider text-slate-300">
                            <th scope="col" class="py-3.5 px-4 text-center w-12">No</th>
                            <th scope="col" class="py-3.5 px-4 w-48">Nomor Register</th>
                            <th scope="col" class="py-3.5 px-4 w-32">Tanggal</th>
                            <th scope="col" class="py-3.5 px-4 w-56">Pemohon</th>
                            <th scope="col" class="py-3.5 px-4 w-52">Alamat</th>
                            <th scope="col" class="py-3.5 px-4">Jenis &amp; Keterangan</th>
                            <th scope="col" class="py-3.5 px-4 text-center w-36">Status</th>
                            <th scope="col" class="py-3.5 px-4 text-center w-32">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-800/80 text-sm">
                        <?php $no = 1; foreach ($agenda as $item): ?>
                            <?php
                            $statusText  = (string) ($item['status'] ?? 'Dalam Proses');
                            $statusBadge = $getStatusBadgeClass($statusText);
                            $initials    = $getInitials((string) ($item['nama'] ?? ''));
                            $dayEn       = date('l', strtotime($item['tanggal']));
                            $dayId       = $dayNamesId[$dayEn] ?? $dayEn;
                            ?>
                            <tr class="hover:bg-slate-800/40 transition-colors">
                                <td class="py-3.5 px-4 text-center text-slate-400 font-semibold text-xs tabular-nums"><?= $no++ ?></td>
                                <td class="py-3.5 px-4">
                                    <span class="inline-block bg-slate-950 text-emerald-300 border border-slate-700 px-2.5 py-1 rounded-md font-mono text-xs font-semibold tabular-nums">
                                        <?= esc($item['nomor_agenda'] ?? '-') ?>
                                    </span>
                                </td>
                                <td class="py-3.5 px-4">
                                    <div class="font-semibold text-slate-100 text-xs tabular-nums"><?= date('d/m/Y', strtotime($item['tanggal'])) ?></div>
                                    <div class="text-[11px] text-slate-400"><?= esc($dayId) ?></div>
                                </td>
                                <td class="py-3.5 px-4">
                                    <div class="flex items-center gap-2.5">
                                        <div aria-hidden="true" class="w-9 h-9 rounded-lg bg-emerald-950 border border-emerald-800 text-emerald-300 font-bold text-xs flex items-center justify-center shrink-0">
                                            <?= esc($initials) ?>
                                        </div>
                                        <div class="min-w-0">
                                            <a href="<?= base_url('agenda/detail-view/' . $item['id']) ?>" class="font-semibold text-white hover:text-emerald-300 transition-colors text-xs block truncate focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-emerald-400 rounded">
                                                <?= esc($item['nama']) ?>
                                            </a>
                                            <?php if (!empty($item['instansi'])): ?>
                                                <span class="text-[11px] text-slate-400 tabular-nums">NIK: <?= esc($item['instansi']) ?></span>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                </td>
                                <td class="py-3.5 px-4 text-xs text-slate-300 max-w-[220px] truncate" title="<?= esc($item['alamat']) ?>">
                                    <?= esc($item['alamat']) ?>
                                </td>
                                <td class="py-3.5 px-4">
                                    <span class="inline-block bg-slate-800 text-emerald-300 text-[11px] font-semibold px-2 py-0.5 rounded mb-1">
                                        <?= esc($item['kategori'] ?: 'Surat Keterangan') ?>
                                    </span>
                                    <p class="text-xs text-slate-300 line-clamp-2"><?= esc($item['keterangan'] ?? '-') ?></p>
                                </td>
                                <td class="py-3.5 px-4 text-center">
                                    <?php if ($canUpdateStatus): ?>
                                        <button
                                            type="button"
                                            class="js-toggle-status px-3 py-1.5 rounded-md text-xs font-semibold border <?= $statusBadge ?> hover:brightness-110 transition focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-emerald-400"
                                            data-id="<?= (int) $item['id'] ?>"
                                            data-status="<?= esc($statusText) ?>"
                                            data-nomor="<?= esc($item['nomor_agenda'] ?? '-') ?>"
                                            title="Klik untuk ubah status"
                                            aria-label="Ubah status surat <?= esc($item['nomor_agenda'] ?? '') ?> (saat ini <?= esc($statusText) ?>)"
                                        >
                                            <?= esc($statusText) ?>
                                        </button>
                                    <?php else: ?>
                                        <span class="inline-block px-3 py-1.5 rounded-md text-xs font-semibold border <?= $statusBadge ?>">
                                            <?= esc($statusText) ?>
                                        </span>
                                    <?php endif; ?>
                                </td>
                                <td class="py-3.5 px-4 text-center">
                                    <div class="inline-flex items-center gap-1.5">
                                        <a href="<?= base_url('agenda/detail-view/' . $item['id']) ?>" aria-label="Lihat detail surat <?= esc($item['nomor_agenda'] ?? '') ?>" title="Detail" class="w-9 h-9 rounded-lg bg-slate-800 text-blue-300 hover:bg-blue-600 hover:text-white flex items-center justify-center transition-colors text-xs focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-emerald-400">
                                            <i class="fa-solid fa-eye" aria-hidden="true"></i>
                                        </a>
                                        <?php if ($isAdmin): ?>
                                            <a href="<?= base_url('agenda/edit/' . $item['id']) ?>" aria-label="Edit surat <?= esc($item['nomor_agenda'] ?? '') ?>" title="Edit" class="w-9 h-9 rounded-lg bg-slate-800 text-amber-300 hover:bg-amber-600 hover:text-white flex items-center justify-center transition-colors text-xs focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-emerald-400">
                                                <i class="fa-solid fa-pen-to-square" aria-hidden="true"></i>
                                            </a>
                                            <button
                                                type="button"
                                                class="js-delete-agenda w-9 h-9 rounded-lg bg-slate-800 text-red-300 hover:bg-red-600 hover:text-white flex items-center justify-center transition-colors text-xs focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-emerald-400"
                                                data-url="<?= base_url('agenda/delete/' . $item['id']) ?>"
                                                data-nomor="<?= esc($item['nomor_agenda'] ?? '') ?>"
                                                aria-label="Hapus surat <?= esc($item['nomor_agenda'] ?? '') ?>"
                                                title="Hapus"
                                            >
                                                <i class="fa-solid fa-trash-can" aria-hidden="true"></i>
                                            </button>
                                        <?php endif; ?>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </section>
</div>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    (function () {
        const clockEl = document.getElementById('liveClock');
        const updateClock = function () {
            if (!clockEl) return;
            const now = new Date();
            const options = {
                weekday: 'short',
                year: 'numeric',
                month: 'short',
                day: 'numeric',
                hour: '2-digit',
                minute: '2-digit',
                second: '2-digit'
            };
            clockEl.textContent = now.toLocaleDateString('id-ID', options) + ' WIB';
        };
        updateClock();
        setInterval(updateClock, 1000);

        document.querySelectorAll('.js-delete-agenda').forEach(function (btn) {
            btn.addEventListener('click', function () {
                const deleteUrl = btn.getAttribute('data-url');
                const noAgenda = btn.getAttribute('data-nomor') || '-';

                Swal.fire({
                    title: 'Hapus Pencatatan Surat?',
                    text: 'Data surat nomor ' + noAgenda + ' akan dihapus permanen.',
                    icon: 'warning',
                    background: '#0f172a',
                    color: '#f8fafc',
                    showCancelButton: true,
                    confirmButtonColor: '#dc2626',
                    cancelButtonColor: '#475569',
                    confirmButtonText: 'Ya, Hapus',
                    cancelButtonText: 'Batal'
                }).then(function (result) {
                    if (result.isConfirmed && deleteUrl) {
                        window.location.href = deleteUrl;
                    }
                });
            });
        });

        const nextStatusMap = {
            'Dalam Proses': 'Siap Diambil',
            'Siap Diambil': 'Selesai',
            'Selesai': 'Dalam Proses',
            'Direncanakan': 'Dalam Proses',
            'Dibatalkan': 'Dalam Proses'
        };

        document.querySelectorAll('.js-toggle-status').forEach(function (btn) {
            btn.addEventListener('click', function () {
                const id = btn.getAttribute('data-id');
                const currentStatus = btn.getAttribute('data-status') || 'Dalam Proses';
                const noAgenda = btn.getAttribute('data-nomor') || '';
                const nextStatus = nextStatusMap[currentStatus] || 'Dalam Proses';

                Swal.fire({
                    title: 'Ubah Status Pelayanan',
                    text: 'Ubah status surat ' + noAgenda + ' dari "' + currentStatus + '" menjadi "' + nextStatus + '"?',
                    icon: 'question',
                    background: '#0f172a',
                    color: '#f8fafc',
                    showCancelButton: true,
                    confirmButtonColor: '#059669',
                    cancelButtonColor: '#475569',
                    confirmButtonText: 'Ubah ke ' + nextStatus,
                    cancelButtonText: 'Batal',
                    showLoaderOnConfirm: true,
                    allowOutsideClick: function () { return !Swal.isLoading(); },
                    preConfirm: function () {
                        const formData = new FormData();
                        formData.append('status', nextStatus);
                        formData.append('<?= csrf_token() ?>', '<?= csrf_hash() ?>');

                        return fetch('<?= base_url('agenda/update-status/') ?>' + id, {
                            method: 'POST',
                            headers: {
                                'X-Requested-With': 'XMLHttpRequest',
                                'X-CSRF-TOKEN': '<?= csrf_hash() ?>'
                            },
                            body: formData
                        })
                        .then(function (response) {
                            if (!response.ok) {
                                throw new Error('Server mengembalikan status ' + response.status);
                            }
                            return response.json();
                        })
                        .then(function (res) {
                            if (!res || res.status !== 'success') {
                                throw new Error((res && res.message) ? res.message : 'Gagal memperbarui status.');
                            }
                            return res;
                        })
                        .catch(function (err) {
                            Swal.showValidationMessage(err.message || 'Terjadi kesalahan jaringan.');
                        });
                    }
                }).then(function (result) {
                    if (result.isConfirmed && result.value) {
                        Swal.fire({
                            icon: 'success',
                            title: 'Status Diperbarui',
                            text: result.value.message,
                            background: '#0f172a',
                            color: '#f8fafc',
                            timer: 1200,
                            showConfirmButton: false
                        }).then(function () {
                            window.location.reload();
                        });
                    }
                });
            });
        });
    })();
</script>

<?= $this->endSection() ?>
