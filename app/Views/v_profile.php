<?= $this->include('components/header'); ?>
<?= $this->include('components/sidebar'); ?>

<main id="main" class="main">

    <div class="pagetitle">
        <h1>Profile</h1>
    </div>

    <section class="section">
        <div class="row">
            <div class="col-lg-6 mx-auto">

                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title">Profil Pengguna</h5>

                        <ul class="list-group list-group-flush">
                            <li class="list-group-item">
                                <b>Username:</b> <?= $username ?>
                            </li>
                            <li class="list-group-item">
                                <b>Role:</b> <?= $role ?>
                            </li>
                            <li class="list-group-item">
                                <b>Email:</b> <?= $email ?>
                            </li>
                            <li class="list-group-item">
                                <b>Waktu Login:</b> 
                                <?= date('d M Y H:i:s', strtotime($login_time)) ?>
                            </li>
                            <li class="list-group-item">
                                <b>Status Login:</b> 
                                <span class="badge bg-success"><?= $status ?></span>
                            </li>
                        </ul>

                    </div>
                </div>

            </div>
        </div>
    </section>

</main>

<?= $this->include('components/footer'); ?>