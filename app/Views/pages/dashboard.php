<?= $this->extend('layout/template') ?>
<?= $this->section('content') ?>
<div class="main-content">
    <?php
    $warna = [
        'bg-primary',
        'bg-info',
        'bg-success',
        'bg-info',
        'bg-danger',
        'bg-warning',
        'bg-danger',
        'bg-dark',
        'bg-secondary',
    ]; ?>

    <?php
    usort($checklist, function ($a, $b) {
        $numA = (int) filter_var($a['standar'], FILTER_SANITIZE_NUMBER_INT);
        $numB = (int) filter_var($b['standar'], FILTER_SANITIZE_NUMBER_INT);
        return $numA <=> $numB;
    });
    ?>

    <main>
        <div class="container-fluid px-3">
            <div class="row">
                <!-- Kolom Standar (kiri) -->
                <div class="col-lg-8">
                    <div class="row">
                        <?php foreach ($checklist as $i => $c): ?>
                            <div class="col-xl-4 col-md-6">
                                <div class="card <?= $warna[$i % count($warna)] ?> text-white mb-2">
                                    <div class="card-body">
                                        <span class="fs-5 fw-bold"><?= esc($c['standar']) ?></span><br>
                                        <small><?= esc($c['jumlah_item']) ?> item</small>
                                        <i class="bi bi-journal-check me-2  fs-1 float-end position-absolute top-0 end-0 m-3 opacity-75"></i>
                                    </div>
                                    <div class="card-footer d-flex align-items-center justify-content-between">
                                        <div class="small text-white"><i class="fas fa-angle-right"></i></div>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>

                <!-- Kolom Jadwal & Notifikasi (kanan) -->
                <div class="col-lg-4">
                    <!-- Jadwal -->
                    <div class="card mb-3">
                        <div class="card-header"><strong>Jadwal</strong></div>
                        <div class="card-body p-2">
                            <?php
                            $jumlahDitampilkan = 2;
                            $counter = 0;
                            ?>

                            <?php foreach ($jadwal as $index => $j): ?>
                                <?php if ($index < $jumlahDitampilkan): ?>
                                    <div class="mb-2 p-2 bg-light rounded shadow-sm">
                                        <strong><?= esc($j['nama_jadwal']) ?></strong><br>
                                        <small>
                                            <?= date('d M Y', strtotime($j['tanggal_mulai'])) ?>
                                            - <?= date('d M Y', strtotime($j['tanggal_berakhir'])) ?>
                                        </small><br>
                                        <small><?= esc($j['deskripsi']) ?></small>
                                    </div>
                                <?php endif; ?>
                            <?php endforeach; ?>

                            <!-- Tombol untuk toggle sisanya -->
                            <?php if (count($jadwal) > $jumlahDitampilkan): ?>
                                <button class="btn btn-sm btn-outline-secondary mb-2" type="button" data-bs-toggle="collapse" data-bs-target="#semuaJadwal" aria-expanded="false" aria-controls="semuaJadwal">
                                    Lihat Semua Jadwal
                                </button>

                                <div class="collapse" id="semuaJadwal">
                                    <?php foreach ($jadwal as $index => $j): ?>
                                        <?php if ($index >= $jumlahDitampilkan): ?>
                                            <div class="mb-2 p-2 bg-light rounded shadow-sm">
                                                <strong><?= esc($j['nama_jadwal']) ?></strong><br>
                                                <small>
                                                    <?= date('d M Y', strtotime($j['tanggal_mulai'])) ?>
                                                    - <?= date('d M Y', strtotime($j['tanggal_berakhir'])) ?>
                                                </small><br>
                                                <small><?= esc($j['deskripsi']) ?></small>
                                            </div>
                                        <?php endif; ?>
                                    <?php endforeach; ?>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                    <!-- Notifikasi -->
                    <div class="card mb-3">
                        <div class="card-header"><strong>Notifikasi</strong></div>
                        <div class="card-body p-2">
                            <?php if (!empty($notifikasi)): ?>
                                <?php $jumlahNotifikasiDitampilkan = 2; ?>

                                <?php foreach ($notifikasi as $index => $notif): ?>
                                    <?php if ($index < $jumlahNotifikasiDitampilkan): ?>
                                        <div class="mb-2 p-2 bg-success bg-opacity-10 rounded shadow-sm">
                                            <strong><i class="bi bi-bell-fill me-1"></i> Notifikasi</strong><br>
                                            <small><?= esc($notif['pesan']) ?></small><br>
                                            <small class="text-muted"><?= date('d M Y H:i', strtotime($notif['waktu'])) ?></small>
                                        </div>
                                    <?php endif; ?>
                                <?php endforeach; ?>

                                <?php if (count($notifikasi) > $jumlahNotifikasiDitampilkan): ?>
                                    <button class="btn btn-sm btn-outline-secondary mb-2" type="button" data-bs-toggle="collapse" data-bs-target="#semuaNotifikasi" aria-expanded="false" aria-controls="semuaNotifikasi">
                                        Semua Notifikasi
                                    </button>

                                    <div class="collapse" id="semuaNotifikasi">
                                        <?php foreach ($notifikasi as $index => $notif): ?>
                                            <?php if ($index >= $jumlahNotifikasiDitampilkan): ?>
                                                <div class="mb-2 p-2 bg-success bg-opacity-10 rounded shadow-sm">
                                                    <strong><i class="bi bi-bell-fill me-1"></i> Notifikasi</strong><br>
                                                    <small><?= esc($notif['pesan']) ?></small><br>
                                                    <small class="text-muted"><?= date('d M Y H:i', strtotime($notif['waktu'])) ?></small>
                                                </div>
                                            <?php endif; ?>
                                        <?php endforeach; ?>
                                    </div>
                                <?php endif; ?>
                            <?php else: ?>
                                <div class="mb-2 p-2 bg-light rounded shadow-sm text-muted">
                                    Tidak ada notifikasi.
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>

                </div>
            </div>
    </main>
</div>
<?= $this->endSection() ?>