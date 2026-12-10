<?= $this->extend('layouts/app') ?>
<?= $this->section('styles') ?>
<style>
.kpi-card{background:#fff;border:1px solid #e5e9f2;border-radius:16px;padding:1.1rem 1.25rem}
.tbl-cv thead th{background:#f8fafc;color:#64748b;font-size:.74rem;font-weight:700;text-transform:uppercase;padding:.8rem 1rem;border-bottom:1px solid #e2e8f0}
.tbl-cv tbody td{padding:.85rem 1rem;vertical-align:middle;border-bottom:1px solid #f1f5f9;font-size:.88rem}
.tbl-cv tbody tr:hover{background:#f8fafc}
.st-pill{padding:.34rem .78rem;border-radius:50px;font-size:.75rem;font-weight:600;border:none;cursor:pointer}
.st-selesai{background:#dcfce7;color:#166534}.st-siap{background:#ccfbf1;color:#115e59}.st-proses{background:#fef3c7;color:#92400e}.st-batal{background:#fee2e2;color:#991b1b}.st-rencana{background:#dbeafe;color:#1e40af}
</style>
<?= $this->endSection() ?>
<?= $this->section('content') ?>
<?php
$role = strtolower(trim((string)(session()->get('role') ?? 'warga')));
$canEdit = ($role === 'admin');
$canState = in_array($role, ['admin', 'pejabat'], true);
?>
<div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
  <div><h1 class="h4 fw-bold text-dark mb-1">Buku Register Pelayanan Surat</h1><p class="text-muted small mb-0">Kelurahan Bumirejo, Kecamatan Mungkid</p></div>
  <div class="d-flex gap-2">
    <?php if (in_array($role, ['admin', 'warga'], true)): ?>
      <a href="<?= base_url('agenda/tambah') ?>" class="btn btn-civic"><i class="bi bi-plus-circle"></i><span>Tambah Permohonan</span></a>
    <?php endif; ?>
    <a href="<?= base_url('agenda/print?' . http_build_query($filters ?? [])) ?>" target="_blank" class="btn bg-white border rounded-3 fw-semibold d-inline-flex align-items-center gap-2"><i class="bi bi-printer text-success"></i><span>Cetak</span></a>
  </div>
</div>
<?php if (session()->getFlashdata('success')): ?><div class="alert alert-success border-0 rounded-4 mb-3"><?= esc(session()->getFlashdata('success')) ?></div><?php endif; ?>
<?php if (session()->getFlashdata('error')): ?><div class="alert alert-danger border-0 rounded-4 mb-3"><?= esc(session()->getFlashdata('error')) ?></div><?php endif; ?>
<div class="civic-card overflow-hidden">
  <div class="p-3 border-bottom">
    <form action="<?= base_url('agenda') ?>" method="GET" class="row g-2">
      <div class="col-md-4"><input type="text" name="search" class="form-control rounded-3" placeholder="Cari nama, NIK, nomor..." value="<?= esc($filters['search'] ?? '') ?>"></div>
      <div class="col-md-3"><select name="kategori" class="form-select rounded-3"><option value="">Semua Jenis Surat</option><?php foreach (($categories ?? []) as $c): ?><option value="<?= esc($c) ?>" <?= (($filters['kategori'] ?? '') === $c) ? 'selected' : '' ?>><?= esc($c) ?></option><?php endforeach; ?></select></div>
      <div class="col-md-3"><select name="status" class="form-select rounded-3"><option value="">Semua Status</option><?php foreach (['Dalam Proses','Siap Diambil','Selesai','Direncanakan','Dibatalkan'] as $s): ?><option value="<?= $s ?>" <?= (($filters['status'] ?? '') === $s) ? 'selected' : '' ?>><?= $s ?></option><?php endforeach; ?></select></div>
      <div class="col-md-2 d-flex gap-1"><button type="submit" class="btn btn-civic w-100 justify-content-center"><i class="bi bi-search"></i></button><a href="<?= base_url('agenda') ?>" class="btn btn-light border rounded-3 d-inline-flex align-items-center justify-content-center"><i class="bi bi-arrow-counterclockwise"></i></a></div>
    </form>
  </div>
  <div class="table-responsive"><table class="table tbl-cv mb-0"><thead><tr><th class="text-center" style="width:46px;">No</th><th>No. Register</th><th>Tanggal</th><th>Pemohon</th><th>Jenis & Keperluan</th><th class="text-center">Status</th><th class="text-center">Tindakan</th></tr></thead><tbody>
<?php if (empty($agenda)): ?>
  <tr><td colspan="7" class="text-center py-5 text-muted small">Belum ada catatan surat.</td></tr>
<?php else: $no = 1; foreach ($agenda as $item):
  $id = (int)($item['id'] ?? 0);
  $st = $item['status'] ?? '';
  $pill = $st === 'Selesai' ? 'st-selesai' : ($st === 'Siap Diambil' ? 'st-siap' : (in_array($st, ['Dalam Proses', 'Sedang Diproses'], true) ? 'st-proses' : ($st === 'Dibatalkan' ? 'st-batal' : 'st-rencana')));
?>
  <tr data-id="<?= $id ?>">
    <td class="text-center text-muted"><?= $no++ ?></td>
    <td class="font-monospace small fw-semibold"><?= esc($item['nomor_agenda'] ?? '-') ?></td>
    <td class="small"><?= !empty($item['tanggal']) ? date('d/m/Y', strtotime($item['tanggal'])) : '-' ?></td>
    <td><a href="#detail" class="js-detail fw-semibold text-dark text-decoration-none d-block" data-id="<?= $id ?>"><?= esc($item['nama'] ?? '-') ?></a><span class="text-muted" style="font-size:.74rem;">NIK: <?= esc($item['instansi'] ?? '-') ?></span></td>
    <td><span class="badge bg-light text-success border mb-1"><?= esc($item['kategori'] ?? '-') ?></span><div class="text-muted text-truncate" style="max-width:250px;font-size:.82rem;"><?= esc($item['keterangan'] ?? '-') ?></div></td>
    <td class="text-center"><?php if ($canState): ?><button type="button" class="js-status st-pill <?= $pill ?>" data-id="<?= $id ?>"><?= esc($st) ?></button><?php else: ?><span class="st-pill <?= $pill ?>"><?= esc($st) ?></span><?php endif; ?></td>
    <td class="text-center"><div class="d-inline-flex gap-1">
      <button type="button" class="js-detail btn btn-sm btn-light border rounded-3" data-id="<?= $id ?>" title="Lihat"><i class="bi bi-eye text-primary"></i></button>
      <?php if ($canEdit): ?>
        <button type="button" class="js-edit btn btn-sm btn-light border rounded-3" data-id="<?= $id ?>" title="Edit"><i class="bi bi-pencil text-warning"></i></button>
        <a href="<?= base_url('agenda/delete/' . $id) ?>" onclick="return confirm('Hapus catatan ini?')" class="btn btn-sm btn-light border rounded-3" title="Hapus"><i class="bi bi-trash text-danger"></i></a>
      <?php endif; ?>
    </div></td>
  </tr>
<?php endforeach; endif; ?>
</tbody></table></div></div>

<div class="modal fade" id="detM" tabindex="-1"><div class="modal-dialog modal-dialog-centered"><div class="modal-content border-0 rounded-4 shadow">
  <div class="modal-header"><h5 class="modal-title fw-bold">Rincian Surat</h5><button type="button" class="btn-close js-close"></button></div>
  <div class="modal-body small d-grid gap-2">
    <div><span class="text-muted">No. Register:</span> <strong class="font-monospace" id="dNom"></strong></div>
    <div><span class="text-muted">Pemohon:</span> <strong id="dNama"></strong> (NIK: <span id="dNik"></span>)</div>
    <div><span class="text-muted">Tanggal:</span> <span id="dTgl"></span> &bull; <span class="badge bg-success-subtle text-success" id="dSt"></span></div>
    <div><span class="text-muted">Alamat:</span> <div id="dAlm" class="fw-medium"></div></div>
    <div><span class="text-muted">Jenis Surat:</span> <div id="dKat" class="fw-semibold text-success"></div></div>
    <div><span class="text-muted">Keperluan:</span> <div id="dKet" class="p-2 bg-light rounded border mt-1"></div></div>
  </div>
  <div class="modal-footer"><button type="button" class="btn btn-light border rounded-3 js-close">Tutup</button><?php if ($canEdit): ?><button type="button" class="btn btn-civic" id="btnToEd">Edit Data</button><?php endif; ?></div>
</div></div></div>

<?php if ($canEdit): ?>
<div class="modal fade" id="edM" tabindex="-1"><div class="modal-dialog modal-dialog-centered"><div class="modal-content border-0 rounded-4 shadow"><form id="edForm" method="POST"><?= csrf_field() ?>
  <div class="modal-header"><h5 class="modal-title fw-bold">Ubah Catatan Register</h5><button type="button" class="btn-close js-close"></button></div>
  <div class="modal-body row g-2 small">
    <div class="col-6"><label class="form-label fw-semibold">No. Register</label><input type="text" name="nomor_agenda" id="eNom" class="form-control font-monospace" required></div>
    <div class="col-6"><label class="form-label fw-semibold">Tanggal</label><input type="date" name="tanggal" id="eTgl" class="form-control" required></div>
    <div class="col-6"><label class="form-label fw-semibold">NIK</label><input type="text" name="instansi" id="eNik" maxlength="16" class="form-control" required></div>
    <div class="col-6"><label class="form-label fw-semibold">Nama</label><input type="text" name="nama" id="eNama" class="form-control" required></div>
    <div class="col-12"><label class="form-label fw-semibold">Alamat</label><textarea name="alamat" id="eAlm" rows="2" class="form-control" required></textarea></div>
    <div class="col-7"><label class="form-label fw-semibold">Jenis Surat</label><input type="text" name="kategori" id="eKat" class="form-control" required></div>
    <div class="col-5"><label class="form-label fw-semibold">Status</label><select name="status" id="eSt" class="form-select"><option>Dalam Proses</option><option>Siap Diambil</option><option>Selesai</option><option>Direncanakan</option><option>Dibatalkan</option></select></div>
    <div class="col-12"><label class="form-label fw-semibold">Keterangan</label><textarea name="keterangan" id="eKet" rows="2" class="form-control" required></textarea></div>
  </div>
  <div class="modal-footer"><button type="button" class="btn btn-light border rounded-3 js-close">Batal</button><button type="submit" class="btn btn-civic">Simpan</button></div>
</form></div></div></div>
<?php endif; ?>

<div class="modal fade" id="stM" tabindex="-1"><div class="modal-dialog modal-dialog-centered modal-sm"><div class="modal-content border-0 rounded-4 shadow">
  <div class="modal-header border-0 pb-0"><h6 class="modal-title fw-bold">Ubah Status</h6><button type="button" class="btn-close js-close"></button></div>
  <div class="modal-body"><select id="stSel" class="form-select"><option>Dalam Proses</option><option>Siap Diambil</option><option>Selesai</option><option>Direncanakan</option><option>Dibatalkan</option></select></div>
  <div class="modal-footer border-0 pt-0"><button type="button" class="btn btn-civic w-100 justify-content-center" id="stSave">Simpan Status</button></div>
</div></div></div>

<script id="agendaStore" type="application/json"><?= json_encode($agenda ?? [], JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP | JSON_UNESCAPED_UNICODE | JSON_INVALID_UTF8_SUBSTITUTE) ?></script>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
(function(){
  const raw = JSON.parse(document.getElementById('agendaStore')?.textContent || '[]');
  const map = {}; raw.forEach(r => map[String(r.id)] = r);
  let cur = null, sid = null;
  const openM = id => { const el = document.getElementById(id); if (!el) return; if (window.bootstrap?.Modal) bootstrap.Modal.getOrCreateInstance(el).show(); else { el.classList.add('show'); el.style.display='block'; el.style.background='rgba(15,23,42,.45)'; } };
  const closeM = id => { const el = document.getElementById(id); if (!el) return; if (window.bootstrap?.Modal) bootstrap.Modal.getOrCreateInstance(el).hide(); else { el.classList.remove('show'); el.style.display='none'; } };
  const openEdit = d => {
    if (!d) return;
    document.getElementById('edForm').action = '<?= base_url('agenda/update/') ?>' + d.id;
    document.getElementById('eNom').value = d.nomor_agenda || '';
    document.getElementById('eTgl').value = d.tanggal || '';
    document.getElementById('eNik').value = d.instansi || '';
    document.getElementById('eNama').value = d.nama || '';
    document.getElementById('eAlm').value = d.alamat || '';
    document.getElementById('eKat').value = d.kategori || '';
    document.getElementById('eSt').value = d.status || 'Dalam Proses';
    document.getElementById('eKet').value = d.keterangan || '';
    openM('edM');
  };
  document.addEventListener('click', e => {
    const cl = e.target.closest('.js-close'); if (cl) { closeM(cl.closest('.modal').id); return; }
    const det = e.target.closest('.js-detail');
    if (det) {
      e.preventDefault(); cur = map[det.dataset.id]; if (!cur) return;
      document.getElementById('dNom').textContent = cur.nomor_agenda || '-';
      document.getElementById('dNama').textContent = cur.nama || '-';
      document.getElementById('dNik').textContent = cur.instansi || '-';
      document.getElementById('dTgl').textContent = cur.tanggal || '-';
      document.getElementById('dSt').textContent = cur.status || '-';
      document.getElementById('dAlm').textContent = cur.alamat || '-';
      document.getElementById('dKat').textContent = cur.kategori || '-';
      document.getElementById('dKet').textContent = cur.keterangan || '-';
      openM('detM'); return;
    }
    const ed = e.target.closest('.js-edit');
    if (ed) { e.preventDefault(); openEdit(map[ed.dataset.id]); return; }
    if (e.target.closest('#btnToEd')) { closeM('detM'); setTimeout(() => openEdit(cur), 150); return; }
    const st = e.target.closest('.js-status');
    if (st) { const d = map[st.dataset.id]; if (!d) return; sid = d.id; document.getElementById('stSel').value = d.status || 'Dalam Proses'; openM('stM'); }
  });
  document.getElementById('stSave')?.addEventListener('click', () => {
    if (!sid) return;
    const fd = new FormData(); fd.append('status', document.getElementById('stSel').value);
    fetch('<?= base_url('agenda/update-status/') ?>' + sid, { method: 'POST', body: fd }).then(() => location.reload());
  });
})();
</script>
<?= $this->endSection() ?>