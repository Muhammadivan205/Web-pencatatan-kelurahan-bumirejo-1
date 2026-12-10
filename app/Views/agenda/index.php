<?= $this->extend('layouts/app') ?>

<?= $this->section('styles') ?>
<style>
    .kpi-card {
        background: #ffffff;
        border: 1px solid #e5e9f2;
        border-radius: 16px;
        padding: 1.25rem 1.35rem;
        transition: transform 0.18s ease, box-shadow 0.18s ease;
    }
    .kpi-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 10px 24px -12px rgba(15, 23, 42, 0.12);
    }
    .kpi-icon {
        width: 46px;
        height: 46px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.25rem;
    }
    .filter-pill {
        padding: 0.35rem 0.85rem;
        border-radius: 50px;
        font-size: 0.8rem;
        font-weight: 600;
        text-decoration: none;
        border: 1px solid #e2e8f0;
        color: #475569;
        background: #ffffff;
        transition: all 0.15s ease;
    }
    .filter-pill:hover, .filter-pill.active {
        background: #059669;
        border-color: #059669;
        color: #ffffff;
    }
    .table-humanis thead th {
        background-color: #f8fafc;
        color: #64748b;
        font-size: 0.76rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.04em;
        padding: 0.9rem 1rem;
        border-bottom: 1px solid #e2e8f0;
    }
    .table-humanis tbody td {
        padding: 1rem;
        vertical-align: middle;
        border-bottom: 1px solid #f1f5f9;
        font-size: 0.9rem;
    }
    .table-humanis tbody tr:hover {
        background-color: #f8fafc;
    }
    .status-pill {
        padding: 0.4rem 0.85rem;
        border-radius: 50px;
        font-size: 0.78rem;
        font-weight: 600;
        border: none;
        display: inline-flex;
        align-items: center;
        gap: 0.4rem;
    }
    .status-selesai { background: #dcfce7; color: #166534; }
    .status-siap    { background: #ccfbf1; color: #115e59; }
    .status-proses  { background: #fef3c7; color: #92400e; }
    .status-rencana { background: #dbeafe; color: #1e40af; }
    .status-batal   { background: #fee2e2; color: #991b1b; }
    .reg-code {
        background: #f1f5f9;
        color: #0f172a;
        font-family: ui-monospace, SFMono-Regular, Menlo, monospace;
        font-size: 0.8rem;
        font-weight: 600;
        padding: 0.3rem 0.6rem;
        border-radius: 8px;
        border: 1px solid #e2e8f0;
    }
</style>
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<?php
    $role     = session()->get('role') ?? 'warga';
    $canEdit  = ($role === 'admin');
    $canState = in_array($role, ['admin', 'pejabat'], true);
?>

<div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
    <div>
        <h1 class="h4 fw-bold text-dark mb-1">Buku Register Pelayanan Surat Warga</h1>
        <p class="text-muted small mb-0">Catatan permohonan surat keterangan dan pengantar warga Kelurahan Bumirejo.</p>
    </div>
    <div class="d-flex flex-wrap gap-2">
        <?php if (in_array($role, ['admin', 'warga'], true)): ?>
            <a href="<?= base_url('agenda/tambah') ?>" class="btn btn-civic">
                <i class="bi bi-plus-circle"></i>
                <span><?= $role === 'warga' ? 'Ajukan Surat Baru' : 'Catat Permohonan Baru' ?></span>
            </a>
        <?php endif; ?>
        <a href="<?= base_url('agenda/print?' . http_build_query($filters ?? [])) ?>" target="_blank" class="btn btn-white bg-white border rounded-3 fw-semibold d-inline-flex align-items-center gap-2" style="min-height: 42px; font-size: 0.9rem;">
            <i class="bi bi-printer text-success"></i>
            <span>Cetak Register</span>
        </a>
    </div>
</div>

<div class="row g-3 mb-4">
    <div class="col-6 col-xl-3">
        <div class="kpi-card h-100">
            <div class="d-flex justify-content-between align-items-start mb-2">
                <div>
                    <div class="text-muted small fw-semibold">Total Surat Tercatat</div>
                    <div class="h3 fw-bold text-dark mt-1 mb-0"><?= number_format($stats['total'] ?? 0) ?></div>
                </div>
                <div class="kpi-icon" style="background: #ecfdf5; color: #059669;">
                    <i class="bi bi-folder2-open"></i>
                </div>
            </div>
            <div class="text-muted" style="font-size: 0.76rem;">Seluruh arsip register aktif</div>
        </div>
    </div>

    <div class="col-6 col-xl-3">
        <div class="kpi-card h-100">
            <div class="d-flex justify-content-between align-items-start mb-2">
                <div>
                    <div class="text-muted small fw-semibold">Masuk Hari Ini</div>
                    <div class="h3 fw-bold text-dark mt-1 mb-0"><?= number_format($stats['today'] ?? 0) ?></div>
                </div>
                <div class="kpi-icon" style="background: #eff6ff; color: #2563eb;">
                    <i class="bi bi-calendar-check"></i>
                </div>
            </div>
            <div class="text-muted" style="font-size: 0.76rem;">Tanggal <?= date('d M Y') ?></div>
        </div>
    </div>

    <div class="col-6 col-xl-3">
        <div class="kpi-card h-100">
            <div class="d-flex justify-content-between align-items-start mb-2">
                <div>
                    <div class="text-muted small fw-semibold">Perlu Tindak Lanjut</div>
                    <div class="h3 fw-bold text-dark mt-1 mb-0"><?= number_format(($stats['proses'] ?? 0) + ($stats['siapAmbil'] ?? 0)) ?></div>
                </div>
                <div class="kpi-icon" style="background: #fffbeb; color: #d97706;">
                    <i class="bi bi-hourglass-split"></i>
                </div>
            </div>
            <div class="text-muted" style="font-size: 0.76rem;">Sedang diproses / siap diambil warga</div>
        </div>
    </div>

    <div class="col-6 col-xl-3">
        <div class="kpi-card h-100">
            <div class="d-flex justify-content-between align-items-start mb-2">
                <div>
                    <div class="text-muted small fw-semibold">Selesai Diserahkan</div>
                    <div class="h3 fw-bold text-dark mt-1 mb-0"><?= number_format($stats['selesai'] ?? 0) ?></div>
                </div>
                <div class="kpi-icon" style="background: #f0fdfa; color: #0d9488;">
                    <i class="bi bi-check2-circle"></i>
                </div>
            </div>
            <div class="progress mt-2" style="height: 6px; background: #e2e8f0;">
                <div class="progress-bar bg-success" style="width: <?= (int) ($stats['percentSelesai'] ?? 0) ?>%"></div>
            </div>
            <div class="d-flex justify-content-between text-muted mt-1" style="font-size: 0.74rem;">
                <span>Penyelesaian</span>
                <span class="fw-bold text-success"><?= (int) ($stats['percentSelesai'] ?? 0) ?>%</span>
            </div>
        </div>
    </div>
</div>

<?php if (session()->getFlashdata('success')): ?>
    <div class="alert alert-success alert-dismissible fade show border-0 rounded-4 shadow-sm mb-4" role="alert">
        <i class="bi bi-check-circle-fill me-2"></i> <?= esc(session()->getFlashdata('success')) ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
    </div>
<?php endif; ?>

<?php if (session()->getFlashdata('error')): ?>
    <div class="alert alert-danger alert-dismissible fade show border-0 rounded-4 shadow-sm mb-4" role="alert">
        <i class="bi bi-exclamation-circle-fill me-2"></i> <?= esc(session()->getFlashdata('error')) ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
    </div>
<?php endif; ?>

<div class="civic-card overflow-hidden">
    <div class="p-4 border-bottom" style="border-color: #e5e9f2 !important;">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
            <div class="fw-bold text-dark"><i class="bi bi-funnel text-success me-1"></i> Cari & Saring Data Surat</div>
            <div class="d-flex flex-wrap gap-1.5">
                <a href="<?= base_url('agenda') ?>" class="filter-pill <?= empty($filters['tgl_awal']) ? 'active' : '' ?>">Semua</a>
                <a href="<?= base_url('agenda?tgl_awal=' . date('Y-m-d') . '&tgl_akhir=' . date('Y-m-d')) ?>" class="filter-pill <?= (($filters['tgl_awal'] ?? '') === date('Y-m-d')) ? 'active' : '' ?>">Hari Ini</a>
                <a href="<?= base_url('agenda?tgl_awal=' . date('Y-m-d', strtotime('-7 days')) . '&tgl_akhir=' . date('Y-m-d')) ?>" class="filter-pill">7 Hari Terakhir</a>
                <a href="<?= base_url('agenda?tgl_awal=' . date('Y-m-01') . '&tgl_akhir=' . date('Y-m-t')) ?>" class="filter-pill">Bulan Ini</a>
            </div>
        </div>

        <form action="<?= base_url('agenda') ?>" method="GET" class="row g-2">
            <div class="col-md-3">
                <input type="text" name="search" class="form-control rounded-3" placeholder="Cari nama, NIK, atau nomor surat..." value="<?= esc($filters['search'] ?? '') ?>">
            </div>
            <div class="col-md-3">
                <select name="kategori" class="form-select rounded-3">
                    <option value="">Semua Jenis Surat</option>
                    <?php foreach (($categories ?? []) as $cat): ?>
                        <option value="<?= esc($cat) ?>" <?= (($filters['kategori'] ?? '') === $cat) ? 'selected' : '' ?>><?= esc($cat) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-2">
                <select name="status" class="form-select rounded-3">
                    <option value="">Semua Status</option>
                    <option value="Dalam Proses" <?= (($filters['status'] ?? '') === 'Dalam Proses') ? 'selected' : '' ?>>Dalam Proses</option>
                    <option value="Siap Diambil" <?= (($filters['status'] ?? '') === 'Siap Diambil') ? 'selected' : '' ?>>Siap Diambil</option>
                    <option value="Selesai" <?= (($filters['status'] ?? '') === 'Selesai') ? 'selected' : '' ?>>Selesai</option>
                    <option value="Direncanakan" <?= (($filters['status'] ?? '') === 'Direncanakan') ? 'selected' : '' ?>>Direncanakan</option>
                    <option value="Dibatalkan" <?= (($filters['status'] ?? '') === 'Dibatalkan') ? 'selected' : '' ?>>Dibatalkan</option>
                </select>
            </div>
            <div class="col-md-3">
                <div class="input-group">
                    <input type="text" name="tgl_awal" class="form-control rounded-start-3 date-picker" placeholder="Dari tanggal" value="<?= esc($filters['tgl_awal'] ?? '') ?>">
                    <input type="text" name="tgl_akhir" class="form-control rounded-end-3 date-picker" placeholder="Sampai" value="<?= esc($filters['tgl_akhir'] ?? '') ?>">
                </div>
            </div>
            <div class="col-md-1 d-flex gap-1">
                <button type="submit" class="btn btn-civic w-100 justify-content-center" title="Terapkan Filter">
                    <i class="bi bi-search"></i>
                </button>
                <a href="<?= base_url('agenda') ?>" class="btn btn-light border rounded-3 d-inline-flex align-items-center justify-content-center" title="Atur Ulang">
                    <i class="bi bi-arrow-counterclockwise"></i>
                </a>
            </div>
        </form>
    </div>

    <div class="table-responsive">
        <table class="table table-humanis mb-0">
            <thead>
                <tr>
                    <th class="text-center" style="width: 50px;">No</th>
                    <th style="width: 175px;">Nomor Register</th>
                    <th style="width: 125px;">Tanggal</th>
                    <th style="width: 220px;">Pemohon</th>
                    <th style="width: 200px;">Alamat</th>
                    <th>Jenis & Keperluan Surat</th>
                    <th class="text-center" style="width: 150px;">Status</th>
                    <th class="text-center" style="width: 130px;">Tindakan</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($agenda)): ?>
                    <tr>
                        <td colspan="8" class="text-center py-5">
                            <i class="bi bi-inbox fs-1 text-muted d-block mb-2"></i>
                            <div class="fw-semibold text-dark">Belum ada catatan surat yang ditemukan</div>
                            <p class="text-muted small mb-0">Ubah kata kunci pencarian atau tambahkan permohonan surat baru.</p>
                        </td>
                    </tr>
                <?php else: ?>
                    <?php $no = 1; foreach ($agenda as $item): ?>
                        <?php
                            $w   = explode(' ', trim($item['nama']));
                            $ini = strtoupper(substr($w[0], 0, 1) . (isset($w[1]) ? substr($w[1], 0, 1) : ''));

                            $pillClass = 'status-rencana';
                            $dotIcon   = 'bi-clock';
                            if ($item['status'] === 'Selesai') {
                                $pillClass = 'status-selesai';
                                $dotIcon   = 'bi-check-circle-fill';
                            } elseif ($item['status'] === 'Siap Diambil') {
                                $pillClass = 'status-siap';
                                $dotIcon   = 'bi-bag-check-fill';
                            } elseif (in_array($item['status'], ['Dalam Proses', 'Sedang Diproses'], true)) {
                                $pillClass = 'status-proses';
                                $dotIcon   = 'bi-arrow-repeat';
                            } elseif ($item['status'] === 'Dibatalkan') {
                                $pillClass = 'status-batal';
                                $dotIcon   = 'bi-x-circle-fill';
                            }
                        ?>
                        <tr>
                            <td class="text-center text-muted fw-semibold"><?= $no++ ?></td>
                            <td><span class="reg-code"><?= esc($item['nomor_agenda'] ?? '-') ?></span></td>
                            <td>
                                <div class="fw-semibold text-dark" style="font-size: 0.85rem;"><?= date('d/m/Y', strtotime($item['tanggal'])) ?></div>
                                <div class="text-muted" style="font-size: 0.74rem;"><?= date('M Y', strtotime($item['tanggal'])) ?></div>
                            </td>
                            <td>
                                <div class="d-flex align-items-center gap-2.5">
                                    <div class="avatar-soft"><?= esc($ini) ?></div>
                                    <div>
                                        <a href="<?= base_url('agenda/detail-view/' . $item['id']) ?>" class="fw-semibold text-dark text-decoration-none d-block" style="font-size: 0.88rem;">
                                            <?= esc($item['nama']) ?>
                                        </a>
                                        <?php if (!empty($item['instansi'])): ?>
                                            <span class="text-muted" style="font-size: 0.75rem;">NIK: <?= esc($item['instansi']) ?></span>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </td>
                            <td class="text-muted" style="font-size: 0.84rem; max-width: 200px;">
                                <div class="text-truncate" title="<?= esc($item['alamat']) ?>">
                                    <i class="bi bi-geo-alt text-danger me-1"></i><?= esc($item['alamat']) ?>
                                </div>
                            </td>
                            <td>
                                <span class="badge bg-light text-success border border-success-subtle mb-1" style="font-size: 0.72rem;">
                                    <?= esc($item['kategori'] ?: 'Surat Keterangan') ?>
                                </span>
                                <div class="text-dark" style="font-size: 0.84rem;"><?= esc($item['keterangan'] ?? '-') ?></div>
                            </td>
                            <td class="text-center">
                                <?php if ($canState): ?>
                                    <button type="button" class="status-pill <?= $pillClass ?>" onclick="openStatusModal(<?= (int) $item['id'] ?>, '<?= esc($item['nama'], 'js') ?>', '<?= esc($item['status'], 'js') ?>')" title="Klik untuk memperbarui status">
                                        <i class="bi <?= $dotIcon ?>"></i> <?= esc($item['status']) ?>
                                    </button>
                                <?php else: ?>
                                    <span class="status-pill <?= $pillClass ?>">
                                        <i class="bi <?= $dotIcon ?>"></i> <?= esc($item['status']) ?>
                                    </span>
                                <?php endif; ?>
                            </td>
                            <td class="text-center">
                                <div class="d-inline-flex gap-1">
                                    <a href="<?= base_url('agenda/detail-view/' . $item['id']) ?>" class="btn btn-sm btn-light border rounded-3" title="Lihat Rincian">
                                        <i class="bi bi-eye text-primary"></i>
                                    </a>
                                    <?php if ($canEdit): ?>
                                        <a href="<?= base_url('agenda/edit/' . $item['id']) ?>" class="btn btn-sm btn-light border rounded-3" title="Ubah Data">
                                            <i class="bi bi-pencil text-warning"></i>
                                        </a>
                                        <button type="button" class="btn btn-sm btn-light border rounded-3" onclick="openDeleteModal('<?= base_url('agenda/delete/' . $item['id']) ?>', '<?= esc($item['nomor_agenda'], 'js') ?>')" title="Hapus Catatan">
                                            <i class="bi bi-trash text-danger"></i>
                                        </button>
                                    <?php endif; ?>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<div class="modal fade" id="statusModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 rounded-4 shadow">
            <div class="modal-header border-bottom-0 pb-0">
                <h5 class="modal-title fw-bold">Perbarui Status Pelayanan</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <div class="modal-body">
                <p class="text-muted small mb-3">Pemohon: <strong class="text-dark" id="statusPemohonName">-</strong></p>
                <label for="statusSelect" class="form-label small fw-semibold">Pilih Tahapan Pelayanan Terbaru</label>
                <select id="statusSelect" class="form-select rounded-3">
                    <option value="Dalam Proses">Dalam Proses (Sedang diverifikasi petugas)</option>
                    <option value="Siap Diambil">Siap Diambil (Dokumen selesai & siap di loket)</option>
                    <option value="Selesai">Selesai (Sudah diterima oleh warga)</option>
                    <option value="Direncanakan">Direncanakan (Menunggu kelengkapan berkas)</option>
                    <option value="Dibatalkan">Dibatalkan</option>
                </select>
            </div>
            <div class="modal-footer border-top-0 pt-0">
                <button type="button" class="btn btn-light border rounded-3" data-bs-dismiss="modal">Batal</button>
                <button type="button" class="btn btn-civic" id="confirmStatusBtn">Simpan Perubahan</button>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="deleteModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 rounded-4 shadow">
            <div class="modal-header border-bottom-0 pb-0">
                <h5 class="modal-title fw-bold text-danger">Hapus Catatan Register?</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <div class="modal-body">
                <p class="text-muted small mb-0">Anda akan menghapus catatan dengan nomor register <strong class="text-dark" id="deleteRegNumber">-</strong>. Tindakan ini tidak dapat dibatalkan.</p>
            </div>
            <div class="modal-footer border-top-0 pt-0">
                <button type="button" class="btn btn-light border rounded-3" data-bs-dismiss="modal">Batal</button>
                <a href="#" id="confirmDeleteLink" class="btn btn-danger rounded-3 fw-semibold">Ya, Hapus Catatan</a>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
    if (typeof flatpickr !== 'undefined') {
        flatpickr('.date-picker', {
            dateFormat: 'Y-m-d',
            allowInput: true
        });
    }

    let selectedAgendaId = null;
    const statusModalEl = document.getElementById('statusModal');
    const statusModal = statusModalEl ? new bootstrap.Modal(statusModalEl) : null;

    function openStatusModal(id, nama, currentStatus) {
        selectedAgendaId = id;
        document.getElementById('statusPemohonName').textContent = nama;
        document.getElementById('statusSelect').value = currentStatus;
        statusModal.show();
    }

    document.getElementById('confirmStatusBtn')?.addEventListener('click', function () {
        if (!selectedAgendaId) return;
        const nextStatus = document.getElementById('statusSelect').value;
        const formData = new FormData();
        formData.append('status', nextStatus);

        fetch('<?= base_url('agenda/update-status/') ?>' + selectedAgendaId, {
            method: 'POST',
            body: formData
        })
        .then(res => res.json())
        .then(data => {
            if (data.status === 'success') {
                window.location.reload();
            }
        });
    });

    const deleteModalEl = document.getElementById('deleteModal');
    const deleteModal = deleteModalEl ? new bootstrap.Modal(deleteModalEl) : null;

    function openDeleteModal(url, regNum) {
        document.getElementById('deleteRegNumber').textContent = regNum;
        document.getElementById('confirmDeleteLink').href = url;
        deleteModal.show();
    }
</script>
<?= $this->endSection() ?>
