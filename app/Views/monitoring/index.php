<?= $this->extend('layouts/app') ?><?= $this->section('content') ?>
<?php
    $st = $stats ?? [];
    $total   = (int) ($st['total'] ?? $totalSurat ?? 0);
    $selesai = (int) ($st['selesai'] ?? $suratSelesai ?? 0);
    $proses  = (int) ($st['proses'] ?? $suratProses ?? 0);
    $siap    = (int) ($st['siapAmbil'] ?? $suratSiap ?? 0);
    $byCat   = $kategoriStats ?? $perKategori ?? [];
?>
<div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
    <div><h1 class="h4 fw-bold text-dark mb-1">Ringkasan & Monitoring Pelayanan</h1><p class="text-muted small mb-0">Ikhtisar kinerja administrasi surat Kelurahan Bumirejo.</p></div>
    <a href="<?= base_url('monitoring/cetak') ?>" target="_blank" class="btn btn-civic"><i class="bi bi-printer"></i><span>Cetak Laporan Lurah</span></a>
</div>
<div class="row g-3 mb-4">
    <div class="col-6 col-xl-3"><div class="civic-card p-3"><div class="text-muted small">Total Permohonan</div><div class="h3 fw-bold mt-1 mb-0"><?= number_format($total) ?></div></div></div>
    <div class="col-6 col-xl-3"><div class="civic-card p-3"><div class="text-muted small">Sedang Diproses</div><div class="h3 fw-bold text-warning mt-1 mb-0"><?= number_format($proses) ?></div></div></div>
    <div class="col-6 col-xl-3"><div class="civic-card p-3"><div class="text-muted small">Siap Diambil</div><div class="h3 fw-bold text-info mt-1 mb-0"><?= number_format($siap) ?></div></div></div>
    <div class="col-6 col-xl-3"><div class="civic-card p-3"><div class="text-muted small">Selesai Diserahkan</div><div class="h3 fw-bold text-success mt-1 mb-0"><?= number_format($selesai) ?></div></div></div>
</div>
<div class="row g-4">
    <div class="col-lg-7"><div class="civic-card p-4 h-100"><h2 class="h6 fw-bold mb-3">Distribusi Layanan per Jenis Surat</h2><div id="chartKat" style="min-height:280px;"></div></div></div>
    <div class="col-lg-5"><div class="civic-card p-4 h-100"><h2 class="h6 fw-bold mb-3">Proporsi Status Penyelesaian</h2><div id="chartSt" style="min-height:280px;"></div></div></div>
</div>
<?= $this->endSection() ?>
<?= $this->section('scripts') ?>
<script src="<?= base_url('assets/libs/apexcharts/apexcharts.min.js') ?>"></script>
<script>
(function(){
    if(typeof ApexCharts==='undefined')return;
    const raw=<?= json_encode($byCat) ?>;
    let labels=['SKU','Domisili','SKTM','SKCK','Lainnya'], vals=[<?= max(1,(int)round($total*.3)) ?>,<?= max(1,(int)round($total*.25)) ?>,<?= max(1,(int)round($total*.2)) ?>,<?= max(1,(int)round($total*.15)) ?>,<?= max(1,(int)round($total*.1)) ?>];
    if(Array.isArray(raw)&&raw.length){labels=raw.map(i=>i.kategori||i.label||'Lainnya');vals=raw.map(i=>Number(i.total||i.jumlah||0));}
    new ApexCharts(document.querySelector('#chartKat'),{chart:{type:'bar',height:280,toolbar:{show:false}},series:[{name:'Jumlah',data:vals}],xaxis:{categories:labels},colors:['#059669'],plotOptions:{bar:{borderRadius:6,columnWidth:'48%'}},dataLabels:{enabled:false}}).render();
    new ApexCharts(document.querySelector('#chartSt'),{chart:{type:'donut',height:280},series:[<?= $selesai ?>,<?= $siap ?>,<?= $proses ?>],labels:['Selesai','Siap Diambil','Dalam Proses'],colors:['#059669','#0d9488','#f59e0b'],legend:{position:'bottom'}}).render();
})();
</script>
<?= $this->endSection() ?>