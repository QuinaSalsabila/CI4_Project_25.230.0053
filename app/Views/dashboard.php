<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>

<div class="row">
    <div class="col-lg-3 col-6">
        <div class="small-box bg-info">
            <div class="inner">
                <h3><?= $jumlahMahasiswa ?></h3>
                <p>Mahasiswa Kelas</p>
            </div>
            <div class="icon"><i class="fas fa-users"></i></div>
            <a href="<?= base_url('profil') ?>" class="small-box-footer">Lihat profil <i class="fas fa-arrow-circle-right"></i></a>
        </div>
    </div>

    <div class="col-lg-3 col-6">
        <div class="small-box bg-success">
            <div class="inner">
                <h3><?= $jumlahMatkul ?></h3>
                <p>Mata Kuliah</p>
            </div>
            <div class="icon"><i class="fas fa-book"></i></div>
            <span class="small-box-footer">Semester 3</span>
        </div>
    </div>

    <div class="col-lg-3 col-6">
        <div class="small-box bg-warning">
            <div class="inner">
                <h3><?= $jumlahTugas ?></h3>
                <p>Tugas Aktif</p>
            </div>
            <div class="icon"><i class="fas fa-tasks"></i></div>
            <span class="small-box-footer">Minggu ini</span>
        </div>
    </div>

    <div class="col-lg-3 col-6">
        <div class="small-box bg-danger">
            <div class="inner">
                <h3><?= $jumlahSelesai ?></h3>
                <p>Tugas Selesai</p>
            </div>
            <div class="icon"><i class="fas fa-check-circle"></i></div>
            <span class="small-box-footer">Dikumpulkan</span>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Jadwal Kuliah</h3>
            </div>
            <div class="card-body table-responsive p-0">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>Hari</th>
                            <th>Mata Kuliah</th>
                            <th>Ruang</th>
                            <th>Jam</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($jadwal as $j) : ?>
                            <tr>
                                <td><?= esc($j['hari']) ?></td>
                                <td><?= esc($j['matkul']) ?></td>
                                <td><?= esc($j['ruang']) ?></td>
                                <td><?= esc($j['jam']) ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>
