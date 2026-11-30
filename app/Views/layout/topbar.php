<nav class="main-header navbar navbar-expand navbar-white navbar-light">
    <ul class="navbar-nav">
        <li class="nav-item">
            <a class="nav-link" data-widget="pushmenu" href="#" role="button"><i class="fas fa-bars"></i></a>
        </li>
        <li class="nav-item d-none d-sm-inline-block">
            <a href="<?= base_url('/') ?>" class="nav-link">Home</a>
        </li>
    </ul>

    <ul class="navbar-nav ml-auto">
        <li class="nav-item dropdown">
            <a class="nav-link" data-toggle="dropdown" href="#">
                <img src="<?= base_url('assets/img/user2-160x160.jpg') ?>"
                     class="img-circle" style="width:28px;height:28px" alt="User">
                <span class="d-none d-md-inline ml-1">Bagas Irwan Saputra</span>
            </a>
            <div class="dropdown-menu dropdown-menu-right">
                <a href="<?= base_url('profil') ?>" class="dropdown-item"><i class="fas fa-user mr-2"></i> Profil</a>
                <div class="dropdown-divider"></div>
                <a href="#" class="dropdown-item"><i class="fas fa-sign-out-alt mr-2"></i> Keluar</a>
            </div>
        </li>
    </ul>
</nav>
