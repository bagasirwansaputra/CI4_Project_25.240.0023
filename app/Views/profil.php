<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<div class="row">
    <div class="col-12 col-md-4">
        <div class="card card-primary card-outline">
            <div class="card-body box-profile text-center">
                <img class="profile-user-img img-fluid img-circle"
                     src="<?= base_url('assets/img/user2-160x160.jpg') ?>" alt="Foto">
                <h3 class="profile-username"><?= esc($mhs['nama']) ?></h3>
                <p class="text-muted"><?= esc($mhs['prodi']) ?></p>
                <span class="badge badge-primary">NIM: <?= esc($mhs['nim']) ?></span>
            </div>
        </div>
    </div>

    <div class="col-12 col-md-8">
        <div class="card">
            <div class="card-header"><h3 class="card-title">Data Mahasiswa</h3></div>
            <div class="card-body p-0">
                <table class="table table-striped mb-0">
                    <?php foreach ($mhs as $k => $v): ?>
                    <tr>
                        <th style="width:35%"><?= esc(ucfirst($k)) ?></th>
                        <td><?= esc($v) ?></td>
                    </tr>
                    <?php endforeach; ?>
                </table>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
