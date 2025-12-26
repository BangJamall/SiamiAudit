<?= $this->extend('layout/template') ?>

<?= $this->section('content') ?>

<div class="main-content">
    <!-- Flash message -->
    <?php if (session()->getFlashdata('success')): ?>
        <div class="alert alert-success">
            <?= session()->getFlashdata('success') ?>
        </div>
    <?php endif; ?>

    <?php if (session('errors')): ?>
        <div class="alert alert-danger">
            <ul class="mb-0">
                <?php foreach (session('errors') as $error): ?>
                    <li><?= esc($error) ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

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
                            <label class="form-label">Temuan</label>
                            <input type="text" name="temuan" class="form-control" placeholder="Masukkan Temuan" required autofocus>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Deskripsi</label>
                            <input type="text" name="deskripsi" class="form-control" placeholder="Masukkan Deskripsi">
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Tanggal Temuan</label>
                            <input type="date" name="tanggal_temuan" class="form-control" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Tanggal Selesai</label>
                            <input type="date" name="tgl_selesai" class="form-control" required>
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

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const modalEdit = document.getElementById('modaledit');
        modalEdit.addEventListener('show.bs.modal', function(event) {
            const button = event.relatedTarget;

            // Ambil data dari tombol
            const id = button.getAttribute('data-id');
            const temuan = button.getAttribute('data-temuan');
            const deskripsi = button.getAttribute('data-deskripsi');
            const tanggalTemuan = button.getAttribute('data-tanggal_temuan');
            const tglSelesai = button.getAttribute('data-tgl_selesai');

            // Set nilai di form modal
            modalEdit.querySelector('#edit-id').value = id;
            modalEdit.querySelector('#edit-temuan').value = temuan;
            modalEdit.querySelector('#edit-deskripsi').value = deskripsi;
            modalEdit.querySelector('#edit-tanggal-temuan').value = tanggalTemuan;
            modalEdit.querySelector('#edit-tgl-selesai').value = tglSelesai;
        });
    });

    setTimeout(function() {
        let alertBox = document.querySelector('.alert');
        if (alertBox) {
            alertBox.style.transition = "opacity 0.5s ease";
            alertBox.style.opacity = "0";

            setTimeout(function() {
                alertBox.remove();
            }, 500);
        }
    }, 2000);
</script>
<?= $this->endSection() ?>