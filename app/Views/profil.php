<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>

<div class="row">
    <div class="col-md-4">
        <div class="card card-primary card-outline">
            <div class="card-body box-profile">
                <div class="text-center">
                    <img class="profile-user-img img-fluid img-circle"
                         src="<?= base_url('assets/img/avatar.svg') ?>"
                         alt="Foto profil">
                </div>
                <h3 class="profile-username text-center"><?= esc($mhs['nama']) ?></h3>
                <p class="text-muted text-center"><?= esc($mhs['nim']) ?> &middot; <?= esc($mhs['kelas']) ?></p>

                <ul class="list-group list-group-unbordered mb-3">
                    <li class="list-group-item">
                        <b>Program Studi</b> <span class="float-right"><?= esc($mhs['prodi']) ?></span>
                    </li>
                    <li class="list-group-item">
                        <b>Angkatan</b> <span class="float-right"><?= esc($mhs['angkatan']) ?></span>
                    </li>
                    <li class="list-group-item">
                        <b>Status</b> <span class="float-right"><?= esc($mhs['status']) ?></span>
                    </li>
                </ul>
            </div>
        </div>
    </div>

    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Data Mahasiswa</h3>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                <table class="table table-bordered">
                    <tbody>
                        <tr>
                            <th>Nama Lengkap</th>
                            <td><?= esc($mhs['nama']) ?></td>
                        </tr>
                        <tr>
                            <th>NIM</th>
                            <td><?= esc($mhs['nim']) ?></td>
                        </tr>
                        <tr>
                            <th>Kelas</th>
                            <td><?= esc($mhs['kelas']) ?></td>
                        </tr>
                        <tr>
                            <th>Program Studi</th>
                            <td><?= esc($mhs['prodi']) ?></td>
                        </tr>
                        <tr>
                            <th>Fakultas</th>
                            <td><?= esc($mhs['fakultas']) ?></td>
                        </tr>
                        <tr>
                            <th>Perguruan Tinggi</th>
                            <td class="text-break"><?= esc($mhs['kampus']) ?></td>
                        </tr>
                        <tr>
                            <th>Email</th>
                            <td class="text-break"><?= esc($mhs['email']) ?></td>
                        </tr>
                        <tr>
                            <th>Alamat</th>
                            <td><?= esc($mhs['alamat']) ?></td>
                        </tr>
                    </tbody>
                </table>
                </div>

                <a href="<?= base_url('dashboard') ?>" class="btn btn-default">
                    <i class="fas fa-arrow-left mr-1"></i> Kembali ke Dashboard
                </a>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>
