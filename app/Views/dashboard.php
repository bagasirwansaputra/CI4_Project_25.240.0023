<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<div class="row">
    <?php foreach ($stats as $s): ?>
    <div class="col-12 col-sm-6 col-lg-3">
        <div class="small-box bg-<?= esc($s['color']) ?>">
            <div class="inner">
                <h3><?= esc($s['value']) ?></h3>
                <p><?= esc($s['label']) ?></p>
            </div>
            <div class="icon"><i class="fas <?= esc($s['icon']) ?>"></i></div>
        </div>
    </div>
    <?php endforeach; ?>
</div>

<div class="card">
    <div class="card-header"><h3 class="card-title">Selamat Datang</h3></div>
    <div class="card-body">
        Ini adalah halaman dashboard yang dibangun dengan CodeIgniter 4 dan template AdminLTE.
    </div>
</div>
<?= $this->endSection() ?>
