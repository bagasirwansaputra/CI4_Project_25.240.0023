<?php $uri = service('uri')->getSegment(1); ?>
<aside class="main-sidebar sidebar-dark-primary elevation-4">
    <a href="<?= base_url('/') ?>" class="brand-link">
        <img src="<?= base_url('assets/img/AdminLTELogo.png') ?>" class="brand-image img-circle elevation-3" alt="Logo">
        <span class="brand-text font-weight-light">CI4 AdminLTE</span>
    </a>

    <div class="sidebar">
        <div class="user-panel mt-3 pb-3 mb-3 d-flex">
            <div class="image">
                <img src="<?= base_url('assets/img/user2-160x160.jpg') ?>" class="img-circle elevation-2" alt="User">
            </div>
            <div class="info"><a href="#" class="d-block">Bagas Irwan Saputra</a></div>
        </div>

        <nav class="mt-2">
            <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu">
                <li class="nav-item">
                    <a href="<?= base_url('/') ?>"
                       class="nav-link <?= ($uri === '' || $uri === 'dashboard') ? 'active' : '' ?>">
                        <i class="nav-icon fas fa-tachometer-alt"></i><p>Dashboard</p>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="<?= base_url('profil') ?>"
                       class="nav-link <?= $uri === 'profil' ? 'active' : '' ?>">
                        <i class="nav-icon fas fa-user-graduate"></i><p>Profil Mahasiswa</p>
                    </a>
                </li>
            </ul>
        </nav>
    </div>
</aside>
