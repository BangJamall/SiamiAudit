<?= $this->extend('layout/template') ?>

<?= $this->section('content') ?>

<div class="main-content">
    <div class="d-flex flex-column mb-3">
        <h3 class="mb-0">Temuan Audit</h3>
        <button type="button" class="btn btn-outline-primary align-self-start mt-2" data-bs-toggle="modal" data-bs-target="#modaltambah">
            Tambah Temuan(+)
        </button>
    </div>

    <!-- List Temuan -->
    <?php foreach ($temuan as $t): ?>
        <div class="card shadow-sm rounded-4 mb-4 p-3">
            <div class="d-flex justify-content-between">
                <div>
                    <small class="text-muted">
                        <?= date('l, d M Y', strtotime($t['tanggal_temuan'])) ?>
                    </small><br>
                    <strong><?= esc($t['temuan']) ?></strong>
                </div>
                <button type="button" class="btn btn-link text-dark p-0"
                    data-bs-toggle="modal"
                    data-bs-target="#modaledit"
                    data-id="<?= esc($t['id']) ?>"
                    data-temuan="<?= esc($t['temuan']) ?>"
                    data-deskripsi="<?= esc($t['deskripsi']) ?>"
                    data-tanggal_temuan="<?= date('Y-m-d', strtotime($t['tanggal_temuan'])) ?>"
                    data-tgl_selesai="<?= date('Y-m-d', strtotime($t['tanggal_selesai'])) ?>">
                    <i class="bi bi-pencil" style="font-size: 1.2rem;"></i>
                </button>
            </div>

            <div class="mt-3 border rounded p-3 bg-light">
                <p class="mb-1"><?= esc($t['deskripsi']) ?></p>
            </div>

            <div class="mt-3">
                <span class="badge bg-danger">Tenggat: <?= date('d F Y', strtotime($t['tanggal_selesai'])) ?></span>
            </div>

            <div class="mt-3">
                <form action="/temuan/deletetemuan/<?= $t['id']; ?>" method="post" class="d-inline">
                    <?= csrf_field(); ?>
                    <input type="hidden" name="_method" value="DELETE">
                    <button type="submit" class="btn btn-sm btn-outline-danger me-2" onclick="return confirm('Apakah Anda yakin?')">
                        <i class="bi bi-trash"></i> Hapus
                    </button>
                </form>
            </div>
        </div>
    <?php endforeach; ?>


    <!-- Modal Tambah Temuan -->
    <div class="modal fade" id="modaltambah" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Tambah Temuan</h5>
                    <button class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <form action="<?= base_url('/temuan/createtemuan') ?>" method="post">
                        <?= csrf_field(); ?>

                        <div class="mb-3">
                            <label class="form-label fw-bolder text-primary">Temuan</label>
                            <input type="text" name="temuan" class="form-control" placeholder="Masukkan Temuan" required autofocus>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bolder text-primary">Deskripsi</label>
                            <input type="text" name="deskripsi" class="form-control" placeholder="Masukkan Deskripsi">
                        </div>

                        <div class="mb-3 d-flex flex-row gap-4">
                            <label class="form-label fw-bolder text-primary">Tanggal Temuan
                            <input type="date" name="tanggal_temuan" class="form-control" required></label>
                            <label class="form-label fw-bolder text-primary">Tanggal Selesai
                            <input type="date" name="tgl_selesai" class="form-control" required></label>
                        </div>

                        <div class="d-flex justify-content-end gap-2 mt-3">
                            <button type="submit" class="btn" style="background-color: #0c2c4b; color: white;">Tambahkan</button>
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal edit Temuan -->
    <div class="modal fade" id="modaledit">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Edit Temuan</h5>
                    <button class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <form action="<?= base_url('/temuan/edittemuan') ?>" method="post">
                        <?= csrf_field(); ?>

                        <input type="hidden" name="id" id="edit-id">

                        <div class="mb-3">
                            <label class="form-label">Temuan</label>
                            <input type="text" name="temuan" class="form-control" id="edit-temuan" autofocus>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Deskripsi</label>
                            <input type="text" name="deskripsi" class="form-control" id="edit-deskripsi" placeholder="Masukkan Deskripsi">
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Tanggal Temuan</label>
                            <input type="date" name="tanggal_temuan" class="form-control" id="edit-tanggal-temuan">
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Tanggal Selesai</label>
                            <input type="date" name="tgl_selesai" class="form-control" id="edit-tgl-selesai">
                        </div>

                        <div class="d-flex justify-content-end gap-2 mt-3">
                            <button type="submit" class="btn" style="background-color: #0c2c4b; color: white;">Ubah</button>
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
<div class="toast-container position-fixed bottom-0 end-0 p-3" style="z-index: 1100;">
    <?php 
    // Ambil semua jenis pesan
    $pesan = session()->getFlashdata('success');
    $errors = session()->getFlashdata('errors');
    $bgClass = ($errors) ? 'bg-danger' : 'bg-success';
    
    if ($pesan || $errors): 
    ?>
        <div id="liveToast" class="toast align-items-center text-white <?= $bgClass ?> border-0" role="alert" aria-live="assertive" aria-atomic="true">
            <div class="d-flex">
                <div class="toast-body">
                    <i class="bi <?= ($errors) ? 'bi-exclamation-triangle' : 'bi-check-circle' ?> me-2"></i>
                    
                    <?php if ($pesan): ?>
                        <?= $pesan ?>
                    <?php endif; ?>

                    <?php if ($errors): ?>
                        <ul class="mb-0 mt-1 small">
                            <?php foreach ($errors as $error): ?>
                                <li><?= esc($error) ?></li>
                            <?php endforeach; ?>
                        </ul>
                    <?php endif; ?>
                </div>
                <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>
            </div>
        </div>
    <?php endif; ?>
</div>


<script>
    document.addEventListener('DOMContentLoaded', function() {

        // ===== MODAL EDIT =====
        const modalEdit = document.getElementById('modaledit');
        if (modalEdit) {
            modalEdit.addEventListener('show.bs.modal', function(event) {
                const button = event.relatedTarget;

                modalEdit.querySelector('#edit-id').value =
                    button.getAttribute('data-id');
                modalEdit.querySelector('#edit-temuan').value =
                    button.getAttribute('data-temuan');
                modalEdit.querySelector('#edit-deskripsi').value =
                    button.getAttribute('data-deskripsi');
                modalEdit.querySelector('#edit-tanggal-temuan').value =
                    button.getAttribute('data-tanggal_temuan');
                modalEdit.querySelector('#edit-tgl-selesai').value =
                    button.getAttribute('data-tgl_selesai');
            });
        }
    });

    document.addEventListener('DOMContentLoaded', function() {
        document.querySelectorAll('.toast').forEach(function(toastEl) {
            new bootstrap.Toast(toastEl).show();
        });
    });
</script>
<?= $this->endSection() ?>