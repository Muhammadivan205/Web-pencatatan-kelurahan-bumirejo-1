<?= $this->extend('layouts/app') ?>

<?= $this->section('styles') ?>
<style>
    .sec-label { font-size:.76rem; font-weight:700; text-transform:uppercase; letter-spacing:.05em; color:#64748b; padding-bottom:.5rem; border-bottom:1px solid #f1f5f9; margin-bottom:1rem; }
    .civic-input { min-height:44px; border-radius:10px; border:1px solid #cbd5e1; font-size:.92rem; }
    .civic-input:focus { border-color:#059669; box-shadow:0 0 0 3px rgba(5,150,105,.12); }
    .civic-input[readonly] { background:#f8fafc; color:#475569; }
    .preset-chip { border:1px solid #e2e8f0; background:#f8fafc; color:#334155; border-radius:8px; padding:.35rem .75rem; font-size:.8rem; font-weight:500; transition:.15s; }
    .preset-chip:hover, .preset-chip.active { background:#ecfdf5; border-color:#059669; color:#047857; }
</style>
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<?php
    $role    = session()->get('role') ?? 'warga';
    $isWarga = ($role === 'warga');
    $backUrl = base_url($isWarga ? 'riwayat' : 'agenda');
?>

<div class="d-flex align-items-center gap-3 mb-4">
    <a href="<?= $backUrl ?>" class="btn btn-light border rounded-3 d-inline-flex align-items-center justify-content-center" style="width:42px;height:42px;" title="Kembali">
        <i class="bi bi-arrow-left"></i>
    </a>
    <div>
        <h1 class="h4 fw-bold text-dark mb-0"><?= $isWarga ? 'Ajukan Permohonan Surat' : 'Catat Permohonan Surat Baru' ?></h1>
        <p class="text-muted small mb-0"><?= $isWarga ? 'Lengkapi jenis dan keperluan surat Anda untuk diproses petugas.' : 'Input data pemohon ke dalam buku register pelayanan Kelurahan Bumirejo.' ?></p>
    </div>
</div>

<?php if (session()->getFlashdata('error')): ?>
    <div class="alert alert-danger border-0 rounded-4 shadow-sm mb-4"><i class="bi bi-exclamation-circle-fill me-2"></i><?= esc(session()->getFlashdata('error')) ?></div>
<?php endif; ?>

<?php if (session()->getFlashdata('errors')): ?>
    <div class="alert alert-danger border-0 rounded-4 shadow-sm mb-4">
        <ul class="mb-0 small ps-3"><?php foreach (session()->getFlashdata('errors') as $e): ?><li><?= esc($e) ?></li><?php endforeach; ?></ul>
    </div>
<?php endif; ?>

<div class="row g-4">
    <div class="col-lg-8">
        <div class="civic-card p-4">
            <form action="<?= base_url('agenda/store') ?>" method="POST" id="createAgendaForm">
                <?= csrf_field() ?>

                <div class="sec-label">1. Nomor Register & Tanggal</div>
                <div class="row g-3 mb-4">
                    <div class="col-md-6">
                        <label for="fieldNomor" class="form-label small fw-semibold">Nomor Register Surat <span class="text-danger">*</span></label>
                        <input type="text" name="nomor_agenda" id="fieldNomor" class="form-control civic-input font-monospace" value="<?= esc(old('nomor_agenda') ?? $auto_no_agenda) ?>" required <?= $isWarga ? 'readonly' : '' ?>>
                    </div>
                    <div class="col-md-6">
                        <label for="fieldTanggal" class="form-label small fw-semibold">Tanggal Pengajuan <span class="text-danger">*</span></label>
                        <input type="text" name="tanggal" id="fieldTanggal" class="form-control civic-input date-picker" value="<?= esc(old('tanggal') ?? date('Y-m-d')) ?>" required>
                    </div>
                </div>

                <div class="sec-label">2. Identitas Pemohon</div>
                <div class="row g-3 mb-4">
                    <div class="col-md-6">
                        <label for="fieldKtp" class="form-label small fw-semibold">NIK Pemohon (16 Digit) <span class="text-danger">*</span></label>
                        <input type="text" name="instansi" id="fieldKtp" maxlength="16" minlength="16" inputmode="numeric" class="form-control civic-input" value="<?= esc(old('instansi', $isWarga ? session()->get('nik') : '')) ?>" placeholder="330809xxxxxxxxxx" required <?= $isWarga ? 'readonly' : '' ?>>
                        <div id="nikValidationFeedback" class="mt-1 small" style="display:none;"></div>
                    </div>
                    <div class="col-md-6">
                        <label for="fieldNama" class="form-label small fw-semibold">Nama Lengkap Pemohon <span class="text-danger">*</span></label>
                        <input type="text" name="nama" id="fieldNama" class="form-control civic-input" value="<?= esc(old('nama', $isWarga ? session()->get('nama') : '')) ?>" placeholder="Sesuai KTP elektronik" required <?= $isWarga ? 'readonly' : '' ?>>
                    </div>
                    <div class="col-12">
                        <label for="fieldAlamat" class="form-label small fw-semibold">Alamat Lengkap <span class="text-danger">*</span></label>
                        <textarea name="alamat" id="fieldAlamat" rows="2" class="form-control rounded-3" style="border-color:#cbd5e1;" placeholder="Dusun / Lingkungan, RT / RW, Kelurahan Bumirejo" required><?= esc(old('alamat') ?? '') ?></textarea>
                    </div>
                </div>

                <div class="sec-label">3. Jenis & Keperluan Surat</div>
                <div class="row g-3 mb-4">
                    <div class="col-12">
                        <label class="form-label small fw-semibold d-block">Pilih Cepat Jenis Surat</label>
                        <div class="d-flex flex-wrap gap-1.5">
                            <button type="button" class="preset-chip" data-kat="Surat Keterangan Usaha (SKU)" data-desc="Permohonan Surat Keterangan Usaha (SKU) untuk keperluan administrasi usaha.">SKU</button>
                            <button type="button" class="preset-chip" data-kat="Surat Keterangan Domisili" data-desc="Permohonan Surat Keterangan Domisili tempat tinggal di Kelurahan Bumirejo.">Domisili</button>
                            <button type="button" class="preset-chip" data-kat="Surat Keterangan Tidak Mampu (SKTM)" data-desc="Permohonan Surat Keterangan Tidak Mampu (SKTM) untuk keperluan pendidikan / kesehatan.">SKTM</button>
                            <button type="button" class="preset-chip" data-kat="Surat Pengantar SKCK" data-desc="Permohonan Surat Pengantar pembuatan SKCK ke Polsek Mungkid / Polres Magelang.">Pengantar SKCK</button>
                            <button type="button" class="preset-chip" data-kat="Surat Pengantar Nikah" data-desc="Permohonan Surat Pengantar Numpang Nikah / N1-N4 ke KUA Kecamatan Mungkid.">Pengantar Nikah</button>
                            <button type="button" class="preset-chip" data-kat="Surat Keterangan Kelahiran" data-desc="Permohonan Surat Keterangan Kelahiran untuk pengurusan Akta Kelahiran.">Kelahiran</button>
                            <button type="button" class="preset-chip" data-kat="Surat Keterangan Kematian" data-desc="Permohonan Surat Keterangan Kematian untuk administrasi kependudukan.">Kematian</button>
                        </div>
                    </div>

                    <div class="col-md-<?= $isWarga ? '12' : '7' ?>">
                        <label for="fieldKategori" class="form-label small fw-semibold">Kategori / Jenis Surat <span class="text-danger">*</span></label>
                        <select name="kategori" id="fieldKategori" class="form-select civic-input" required>
                            <option value="">Pilih jenis surat...</option>
                            <?php
                                $defaults = ['Surat Keterangan Usaha (SKU)','Surat Keterangan Domisili','Surat Keterangan Tidak Mampu (SKTM)','Surat Pengantar SKCK','Surat Pengantar Nikah','Surat Keterangan Kelahiran','Surat Keterangan Kematian','Surat Keterangan Umum'];
                                $cats = !empty($categories) ? array_unique(array_merge($defaults, $categories)) : $defaults;
                            ?>
                            <?php foreach ($cats as $c): ?>
                                <option value="<?= esc($c) ?>" <?= old('kategori') === $c ? 'selected' : '' ?>><?= esc($c) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <?php if (!$isWarga): ?>
                        <div class="col-md-5">
                            <label for="fieldStatus" class="form-label small fw-semibold">Status Awal Pelayanan</label>
                            <select name="status" id="fieldStatus" class="form-select civic-input"><option value="Dalam Proses" <?= ($selectedStatus === 'Dalam Proses') ? 'selected' : '' ?>>Dalam Proses</option>
                                    <option value="Siap Diambil" <?= ($selectedStatus === 'Siap Diambil') ? 'selected' : '' ?>>Siap Diambil</option>
                                    <option value="Selesai" <?= ($selectedStatus === 'Selesai') ? 'selected' : '' ?>>Selesai (Sudah Diberikan ke Warga)</option>
                                    <option value="Direncanakan" <?= ($selectedStatus === 'Direncanakan') ? 'selected' : '' ?>>Direncanakan</option>
                                    <option value="Dibatalkan" <?= ($selectedStatus === 'Dibatalkan') ? 'selected' : '' ?>>Dibatalkan</option></select>
                        </div>
                    <?php else: ?>
                        <input type="hidden" name="status" value="Dalam Proses">
                    <?php endif; ?>

                    <div class="col-12">
                        <label for="fieldKeterangan" class="form-label small fw-semibold">Keterangan / Keperluan Detail <span class="text-danger">*</span></label>
                        <textarea name="keterangan" id="fieldKeterangan" rows="3" class="form-control rounded-3" style="border-color:#cbd5e1;" placeholder="Tuliskan tujuan penggunaan surat" required><?= esc(old('keterangan') ?? '') ?></textarea>
                    </div>
                </div>

                <div class="d-flex justify-content-end gap-2 pt-3 border-top" style="border-color:#f1f5f9 !important;">
                    <a href="<?= $backUrl ?>" class="btn btn-light border rounded-3 px-4" style="min-height:44px;display:inline-flex;align-items:center;">Batal</a>
                    <button type="submit" id="submitBtn" class="btn btn-civic px-4" style="min-height:44px;">
                        <i class="bi bi-check2-circle"></i> <span><?= $isWarga ? 'Kirim Permohonan' : 'Simpan ke Register' ?></span>
                    </button>
                </div>
            </form>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="civic-card p-4">
            <h2 class="h6 fw-bold text-dark mb-3"><i class="bi bi-info-circle text-success me-1"></i> Panduan Pengisian</h2>
            <ul class="list-unstyled d-grid gap-2 small text-muted mb-0">
                <li class="d-flex gap-2"><i class="bi bi-check2 text-success fw-bold"></i><span>Pastikan <strong>16 digit NIK</strong> sesuai KTP warga Kelurahan Bumirejo.</span></li>
                <li class="d-flex gap-2"><i class="bi bi-check2 text-success fw-bold"></i><span>Cantumkan <strong>RT/RW dan nama dusun</strong> pada kolom alamat.</span></li>
                <li class="d-flex gap-2"><i class="bi bi-check2 text-success fw-bold"></i><span>Gunakan tombol <strong>Pilih Cepat</strong> untuk mengisi keterangan standar.</span></li>
                <li class="d-flex gap-2"><i class="bi bi-check2 text-success fw-bold"></i><span>Ambil dokumen di loket saat status berubah menjadi <strong>Siap Diambil</strong>.</span></li>
            </ul>
        </div>
    </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
(function () {
    if (typeof flatpickr !== 'undefined') flatpickr('.date-picker', { dateFormat: 'Y-m-d', allowInput: true });

    const katSel = document.getElementById('fieldKategori');
    const ketArea = document.getElementById('fieldKeterangan');

    document.querySelectorAll('.preset-chip').forEach(btn => {
        btn.addEventListener('click', function () {
            document.querySelectorAll('.preset-chip').forEach(b => b.classList.remove('active'));
            this.classList.add('active');
            const kat = this.dataset.kat, desc = this.dataset.desc;
            let ok = false;
            for (const o of katSel.options) { if (o.value === kat) { o.selected = true; ok = true; break; } }
            if (!ok) katSel.add(new Option(kat, kat, true, true));
            if (!ketArea.value.trim() || ketArea.dataset.auto === '1') { ketArea.value = desc; ketArea.dataset.auto = '1'; }
        });
    });
    ketArea?.addEventListener('input', function () { this.dataset.auto = '0'; });

    const fTgl = document.getElementById('fieldTanggal'), fNom = document.getElementById('fieldNomor');
    fTgl?.addEventListener('change', function () {
        if (!this.value || !fNom || fNom.readOnly) return;
        const p = this.value.split('-');
        if (p.length === 3) fNom.value = fNom.value.replace(/\/\d{2}\/\d{4}$/, '/' + p[1] + '/' + p[0]);
    });

    const fKtp = document.getElementById('fieldKtp'), fb = document.getElementById('nikValidationFeedback');
    const fNama = document.getElementById('fieldNama'), fAlm = document.getElementById('fieldAlamat');
    if (fKtp && fb) {
        fKtp.addEventListener('input', function () {
            const nik = this.value.replace(/\D/g, '');
            this.value = nik;
            if (nik.length < 16) { fb.style.display = 'none'; return; }
            fetch('<?= base_url('api/cek-nik/') ?>' + nik).then(r => r.ok ? r.json() : null).then(res => {
                if (!res) return;
                fb.style.display = 'block';
                if (res.valid || res.found || res.status === 'success') {
                    const d = res.data || res.penduduk || res;
                    fb.className = 'mt-1 small text-success fw-semibold';
                    fb.innerHTML = '<i class="bi bi-check-circle-fill me-1"></i> NIK terdaftar sebagai warga Kelurahan Bumirejo.';
                    if (d.nama && fNama && !fNama.value.trim()) fNama.value = d.nama;
                    if (d.alamat && fAlm && !fAlm.value.trim()) fAlm.value = d.alamat;
                } else {
                    fb.className = 'mt-1 small text-warning fw-semibold';
                    fb.innerHTML = '<i class="bi bi-exclamation-circle me-1"></i> ' + (res.message || 'NIK belum tercatat di master penduduk.');
                }
            }).catch(() => {});
        });
        if (fKtp.value.trim().length === 16) fKtp.dispatchEvent(new Event('input'));
    }

    const form = document.getElementById('createAgendaForm'), sub = document.getElementById('submitBtn');
    form?.addEventListener('submit', function () {
        if (sub) { sub.disabled = true; sub.innerHTML = '<span class="spinner-border spinner-border-sm me-1"></span> Menyimpan...'; }
    });
})();
</script>
<?= $this->endSection() ?>
