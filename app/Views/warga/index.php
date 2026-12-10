<?= $this->extend('layouts/app') ?><?= $this->section('content') ?>
<?php
    $list = $riwayat ?? $agenda ?? $permohonan ?? [];
    $total = count($list); $proses = 0; $siap = 0; $selesai = 0;
    foreach ($list as $r) {
        $st = $r['status'] ?? '';
        if ($st === 'Selesai') $selesai++; elseif ($st === 'Siap Diambil') $siap++; else $proses++;
    }
?>
<div class="civic-card p-4 mb-4" style="background:linear-gradient(120deg,#ecfdf5 0%,#ffffff 75%);">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
        <div>
            <span class="badge bg-success-subtle text-success rounded-pill px-3 py-1 mb-2 fw-semibold">Portal Mandiri Warga</span>
            <h1 class="h4 fw-bold text-dark mb-1">Halo, <?= esc(session()->get('nama') ?? 'Warga') ?></h1>
            <p class="text-muted small mb-0">NIK: <span class="font-monospace fw-semibold text-dark"><?= esc(session()->get('nik') ?? '-') ?></span> • Ajukan dan pantau surat Anda dari rumah.</p>
        </div>
        <a href="<?= base_url('agenda/tambah') ?>" class="btn btn-civic"><i class="bi bi-file-earmark-plus"></i><span>Ajukan Surat Baru</span></a>
    </div>
</div>
<?php if (session()->getFlashdata('success')): ?><div class="alert alert-success border-0 rounded-4 mb-4"><?= esc(session()->getFlashdata('success')) ?></div><?php endif; ?>
<div class="row g-3 mb-4">
    <div class="col-6 col-md-3"><div class="civic-card p-3"><div class="text-muted small">Total Pengajuan</div><div class="h3 fw-bold mb-0 mt-1"><?= $total ?></div></div></div>
    <div class="col-6 col-md-3"><div class="civic-card p-3"><div class="text-muted small">Sedang Diproses</div><div class="h3 fw-bold text-warning mb-0 mt-1"><?= $proses ?></div></div></div>
    <div class="col-6 col-md-3"><div class="civic-card p-3"><div class="text-muted small">Siap Diambil</div><div class="h3 fw-bold text-info mb-0 mt-1"><?= $siap ?></div></div></div>
    <div class="col-6 col-md-3"><div class="civic-card p-3"><div class="text-muted small">Selesai</div><div class="h3 fw-bold text-success mb-0 mt-1"><?= $selesai ?></div></div></div>
</div>
<div class="civic-card overflow-hidden">
    <div class="p-3 px-4 border-bottom d-flex justify-content-between align-items-center"><span class="fw-bold small">Pengajuan Terakhir</span><a href="<?= base_url('riwayat') ?>" class="small text-success fw-semibold text-decoration-none">Lihat Semua &rarr;</a></div>
    <div class="table-responsive"><table class="table align-middle mb-0"><thead class="table-light"><tr style="font-size:.76rem;"><th class="ps-4">No. Register</th><th>Tanggal</th><th>Jenis Surat</th><th>Status</th><th class="text-end pe-4">Bukti</th></tr></thead><tbody>
    <?php if (empty($list)): ?><tr><td colspan="5" class="text-center py-4 text-muted small">Belum ada pengajuan surat.</td></tr><?php else: foreach (array_slice($list, 0, 5) as $r): ?>
        <tr><td class="ps-4 font-monospace small fw-semibold"><?= esc($r['nomor_agenda'] ?? '-') ?></td><td class="small"><?= !empty($r['tanggal']) ? date('d/m/Y', strtotime($r['tanggal'])) : '-' ?></td><td class="small"><?= esc($r['kategori'] ?? '-') ?></td><td><span class="badge rounded-pill bg-success-subtle text-success px-3 py-1"><?= esc($r['status'] ?? '-') ?></span></td><td class="text-end pe-4"><?php if (!empty($r['id'])): ?><a href="<?= base_url('warga/cetak-bukti/' . $r['id']) ?>" target="_blank" class="btn btn-sm btn-light border rounded-3"><i class="bi bi-printer text-success"></i></a><?php endif; ?></td></tr>
    <?php endforeach; endif; ?>
    </tbody></table></div>
</div><?= $this->endSection() ?>