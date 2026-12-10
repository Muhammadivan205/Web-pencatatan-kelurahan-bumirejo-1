<!DOCTYPE html>
<html lang="id"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Daftar Akun Warga — Kelurahan Bumirejo</title>
<link rel="stylesheet" href="<?= base_url('assets/libs/bootstrap/css/bootstrap.min.css') ?>">
<style>body{background:linear-gradient(135deg,#f0fdf4,#f5f7fb);min-height:100vh;display:flex;align-items:center}.reg-card{background:#fff;border:1px solid #e2e8f0;border-radius:20px;box-shadow:0 20px 45px -15px rgba(15,23,42,.08)}.btn-civic{background:#059669;color:#fff;font-weight:600;min-height:46px;border-radius:11px}.btn-civic:hover{background:#047857;color:#fff}</style>
</head><body><div class="container py-4"><div class="row justify-content-center"><div class="col-md-7 col-lg-5"><div class="reg-card p-4 p-md-5">
<div class="d-flex align-items-center gap-3 mb-4"><div class="rounded-3 p-2" style="background:#ecfdf5;"><img src="<?= base_url('images/logo-magelang.svg') ?>" width="34" height="34"></div><div><h1 class="h5 fw-bold mb-0">Aktivasi Akun Warga</h1><div class="text-muted small">Kelurahan Bumirejo, Kec. Mungkid</div></div></div>
<?php if (session()->getFlashdata('error')): ?><div class="alert alert-danger border-0 rounded-3 small"><?= esc(session()->getFlashdata('error')) ?></div><?php endif; ?>
<form action="<?= base_url('register/process') ?>" method="POST" class="d-grid gap-3"><?= csrf_field() ?>
<div><label class="form-label small fw-semibold">NIK (16 Digit Warga Bumirejo)</label><input type="text" name="nik" maxlength="16" minlength="16" inputmode="numeric" class="form-control rounded-3" style="min-height:46px;" value="<?= esc(old('nik')) ?>" required></div>
<div><label class="form-label small fw-semibold">Nama Lengkap Sesuai KTP</label><input type="text" name="nama" class="form-control rounded-3" style="min-height:46px;" value="<?= esc(old('nama')) ?>" required></div>
<div><label class="form-label small fw-semibold">Kata Sandi</label><input type="password" name="password" minlength="6" class="form-control rounded-3" style="min-height:46px;" required></div>
<div><label class="form-label small fw-semibold">Ulangi Kata Sandi</label><input type="password" name="password_confirm" minlength="6" class="form-control rounded-3" style="min-height:46px;" required></div>
<button type="submit" class="btn btn-civic w-100">Daftarkan Akun Warga</button>
</form><div class="text-center mt-3 small text-muted">Sudah punya akun? <a href="<?= base_url('login') ?>" class="fw-semibold text-success text-decoration-none">Masuk di sini</a></div>
</div></div></div></div></body></html>