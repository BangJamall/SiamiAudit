<?= $this->extend('layout/template') ?>
<?= $this->section('content') ?>

<div class="main-content">

  <?php if (session()->getFlashdata('errors')): ?>
    <div class="alert alert-danger mt-1 position-relative">
      <ul>
        <?php foreach (session()->getFlashdata('errors') as $error): ?>
          <li><?= esc($error) ?></li>
        <?php endforeach; ?>
      </ul>
    </div>
  <?php endif; ?>

  <div class="d-flex justify-content-between align-items-center mb-3">
    <h3 class="mb-0">Standar Audit</h3>
    <button type="button" class="btn btn-outline-primary" data-bs-toggle="modal" data-bs-target="#modalTes">
      Tambah Standar(+)
    </button>
  </div>

  <!-- Modal Standar-->
  <div class="modal fade" id="modalTes" tabindex="-1">
    <div class="modal-dialog slide-down">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title">Tambah Standar</h5>
          <button class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">
          <form action="<?= base_url('checklist/createstandar'); ?>" method="post">
            <?= csrf_field(); ?>
            <input type="text" class="form-control mb-3" placeholder="Masukkan Standar" name="standar" autofocus>
            <button type="submit" class="btn btn-navy w-100">Tambahkan</button>
          </form>
        </div>
        <div class="modal-footer">
          <button class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
        </div>
      </div>
    </div>
  </div>
  <?php
  usort($standarList, function ($a, $b) {
    $numA = (int) filter_var($a['standar'], FILTER_SANITIZE_NUMBER_INT);
    $numB = (int) filter_var($b['standar'], FILTER_SANITIZE_NUMBER_INT);
    return $numA <=> $numB;
  });
  ?>

  <?php foreach ($standarList as $i => $item): ?>
    <?php
    $bgClasses = ['bg-light', 'bg-secondary', 'bg-info', 'bg-success', 'bg-danger'];
    $bgClass = $bgClasses[$i % count($bgClasses)];
    $collapseId = 'collapseDetail' . $item['id'];
    ?>
    <div class="accordion-item mb-1 <?= $bgClass ?> rounded-3">
      <div class="accordion-header d-flex justify-content-between align-items-center p-2">
        <span><?= esc($item['standar']) ?></span>
        <div>
          <button class="btn btn-sm btn-primary toggle-btn" type="button" data-bs-toggle="collapse" data-bs-target="#<?= $collapseId ?>" aria-expanded="false" aria-controls="<?= $collapseId ?>">
            <i class="bi bi-chevron-right"></i>
          </button>

          <form action="/checklist/deletestandar/<?= $item['id']; ?>" method="post" class="d-inline">
            <?= csrf_field(); ?>
            <input type="hidden" name="_method" value="DELETE">
            <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Apakah Anda yakin?')"><i class="bi bi-trash"></i></button>
          </form>
        </div>
      </div>

      <!-- MULAI DETAIL ITEM & MODAL -->
      <div id="<?= $collapseId ?>" class="collapse">
        <div class="card card-body">

          <!-- Tombol tambah item -->
          <button class="btn btn-sm btn btn-outline-primary mb-2" type="button" data-bs-toggle="modal" data-bs-target="#modalTambahItem<?= $item['id'] ?>">Tambah Item</button>

          <!-- Modal Tambah Item -->
          <div class="modal fade" id="modalTambahItem<?= $item['id'] ?>" tabindex="-1" aria-labelledby="modalTambahItemLabel<?= $item['id'] ?>" aria-hidden="true">
            <div class="modal-dialog">
              <div class="modal-content">
                <form action="<?= base_url('checklist/createitem'); ?>" method="post" enctype="multipart/form-data">
                  <?= csrf_field() ?>
                  <input type="hidden" name="standar_id" value="<?= $item['id'] ?>" readonly hidden>
                  <div class="modal-header">
                    <h5 class="modal-title" id="modalTambahItemLabel<?= $item['id'] ?>">Tambah Item</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                  </div>
                  <div class="modal-body">

                    <div class="mb-2">
                      <label>Item</label>
                      <textarea name="item" class="form-control" required></textarea>
                    </div>
                    <div class="mb-2">

                      <label>Skor</label><br>
                      <?php
                      $deskripsiSkor = [
                        1 => 'Memenuhi Satu Prosedur',
                        2 => 'Memenuhi Dua Prosedur',
                        3 => 'Memenuhi Tiga Prosedur',
                        4 => 'Memenuhi Empat Prosedur'
                      ];
                      for ($s = 1; $s <= 4; $s++): ?>
                        <input type="radio" name="skor" value="<?= $s ?>">
                        <?= $s ?> - <?= $deskripsiSkor[$s] ?><br>
                      <?php endfor; ?>
                    </div>

                    <div class="mb-2">
                      <label>Catatan</label>
                      <textarea name="catatan" class="form-control"></textarea>
                    </div>

                    <div class="mb-2">
                      <label>Bukti</label>
                      <input type="url" name="bukti_file" class="form-control">
                    </div>

                  </div>
                  <div class="modal-footer">
                    <button type="submit" class="btn btn-navy">Simpan</button>
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                  </div>
                </form>
              </div>
            </div>
          </div>

          <!-- Modal Daftar Item -->
          <?php foreach ($itemList as $index => $data): ?>
            <?php if ($data['standar_id'] == $item['id']): ?>
              <?php
              $deskripsiSkor = [
                1 => 'Memenuhi Satu Prosedur',
                2 => 'Memenuhi Dua Prosedur',
                3 => 'Memenuhi Tiga Prosedur',
                4 => 'Memenuhi Empat Prosedur'
              ];
              ?>
              <div class="row align-items-stretch mb-3 p-2 border rounded shadow-sm" style="background-color: #fff;">
                <!-- Nomor -->
                <div class="col-auto p-0 d-flex align-items-center justify-content-center" style="min-width: 50px;">
                  <div class="bg-navy text-white text-center px-4 py-5 fw-bold h-100 rounded">
                    <?= $index + 1 ?>
                  </div>
                </div>

                <!-- Deskripsi -->
                <div class="col">
                  <div class="fw-semibold"><?= esc($data['item']) ?></div>
                  <small class="text-muted border rounded bg-light">Catatan: <?= esc($data['catatan']) ?></small>
                </div>

                <!-- Skor dan Tombol -->
                <div class="col-auto d-flex flex-column justify-content-between text-center">
                  <div class="mb-2">
                    <label class="fw-bold">Skor:</label><br>
                    <?php for ($i = 0; $i <= 4; $i++): ?>
                      <div class="form-check form-check-inline me-1">
                        <input class="form-check-input custom-checkbox" type="checkbox" <?= ($data['skor'] == $i ? 'checked' : '') ?> disabled>
                        <label class="form-check-label"><?= $i ?></label>
                      </div>
                    <?php endfor; ?>
                  </div>
                  <div class="mb-2">
                    <input type="text" class="form-control form-control-sm text-center text-primary" value="<?= esc($deskripsiSkor[$data['skor']] ?? 'Tidak Memenuhi') ?>" readonly>
                  </div>
                  <div>
                    <button type="button" class="btn btn-sm btn-outline-secondary"
                      data-bs-toggle="modal"
                      data-bs-target="#detailModal"
                      data-id="<?= esc($data['id']) ?>"
                      data-standar-id="<?= $data['standar_id'] ?>"
                      data-item="<?= esc($data['item']) ?>"
                      data-skor="<?= esc($data['skor']) ?>"
                      data-catatan="<?= esc($data['catatan']) ?>"
                      data-bukti="<?= esc($data['bukti_file']) ?>">
                      Detail
                    </button>
                    <form action="/checklist/deleteitem/<?= esc($data['id']) ?>" method="post" class="d-inline">
                      <?= csrf_field() ?>
                      <input type="hidden" name="_method" value="DELETE">
                      <button type="submit" class="btn btn-sm btn-outline-danger" onclick="return confirm('Apakah Anda yakin?')">
                        <i class="bi bi-trash"></i>
                      </button>
                    </form>
                  </div>
                </div>
              </div>
            <?php endif; ?>
          <?php endforeach; ?>
        </div> <!-- end card -->
      </div> <!-- end collapse -->
    </div> <!-- end accordion-item -->
  <?php endforeach; ?>

  <!-- Modal Detail Item -->
  <div class="modal fade" id="detailModal" tabindex="-1" aria-labelledby="detailModalLabel" aria-hidden="true">
    <div class="modal-dialog">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="detailModalLabel">Detail Item</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
        </div>
        <div class="modal-body">
          <div class="mb-2">
            <label><strong>Item:</strong></label>
            <p id="detail-item" class="form-control-plaintext"></p>
          </div>

          <div class="mb-2">
            <label><strong>Skor:</strong></label>
            <p id="detail-skor-text" class="form-control-plaintext"></p>
          </div>

          <div class="mb-2">
            <label><strong>Catatan:</strong></label>
            <div id="detail-catatan" class="border rounded p-2 bg-light"></div>
          </div>

          <div class="mb-2">
            <label><strong>Bukti:</strong></label><br>
            <a id="detail-bukti-link" href="#" target="_blank" style="display: none;">Lihat Bukti</a>
            <span id="detail-bukti-none" style="display: none;">Tidak ada bukti</span>
          </div>
        </div>
        <div class="modal-footer">
          <!-- Tombol Edit akan mengarah ke URL edit atau membuka modal edit lainnya -->
          <button type="button" class="btn" style="background-color: #0c2c4b; color: white;" id="btn-edit-detail" data-bs-toggle="modal" data-bs-target="#modalEditItem"><i class="bi bi-pencil-square"></i> Edit</button>

          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
        </div>
      </div>
    </div>
  </div>

  <!-- Modal Edit Item -->
  <div class="modal fade" id="modalEditItem" tabindex="-1" aria-labelledby="modalEditItemLabel" aria-hidden="true">
    <div class="modal-dialog">
      <div class="modal-content">
        <form id="form-edit-item" method="post" enctype="multipart/form-data">

          <?= csrf_field(); ?>

          <input type="hidden" name="id" id="edit-id">
          <input type="hidden" name="standar_id" id="edit-standar_id">

          <div class="modal-header">
            <h5 class="modal-title" id="modalEditItemLabel">Edit Item</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
          </div>
          <div class="modal-body">
            <div class="mb-2">
              <label>Item</label>
              <textarea name="item" class="form-control" id="edit-item" required></textarea>
            </div>
            <div class="mb-2">
              <label>Skor</label><br>
              <?php
              $deskripsiSkor = [
                1 => 'Memenuhi Satu Prosedur',
                2 => 'Memenuhi Dua Prosedur',
                3 => 'Memenuhi Tiga Prosedur',
                4 => 'Memnuhi Empat Prosedur'
              ];
              for ($s = 1; $s <= 4; $s++): ?>
                <input type="radio" name="skor" value="<?= $s ?>" id="skor-<?= $s ?>"> <?= $s ?> - <?= $deskripsiSkor[$s] ?><br>
              <?php endfor; ?>
            </div>

            <div class="mb-2">
              <label>Catatan</label>
              <textarea name="catatan" class="form-control" id="edit-catatan"></textarea>
            </div>

            <div class="mb-2">
              <label for="edit-bukti" class="form-label">Link Bukti (Google Drive)</label>
              <input type="url" class="form-control" id="edit-bukti" name="bukti_file">
            </div>
          </div>

          <div class="modal-footer">
            <button type="submit" class="btn" style="background-color: #0c2c4b; color: white;">Simpan Perubahan</button>
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
          </div>
        </form>
      </div>
    </div>
  </div>

  <div class="toast-container position-fixed top-0 end-0 p-3" style="z-index: 1100;">

    <?php if (session()->getFlashdata('success')): ?>
      <div class="toast align-items-center text-white bg-success border-0" role="alert" aria-live="assertive" aria-atomic="true" data-bs-delay="3000">
        <div class="d-flex">
          <div class="toast-body">
            <i class="bi bi-check-circle me-2"></i> <?= session()->getFlashdata('success') ?>
          </div>
          <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>
        </div>
      </div>
    <?php endif; ?>

    <?php if (session()->getFlashdata('pesan') || session()->getFlashdata('errors')): ?>
      <div class="toast align-items-center text-white bg-danger border-0"
        role="alert"
        aria-live="assertive"
        aria-atomic="true"
        data-bs-delay="3000">
        <div class="d-flex">
          <div class="toast-body">
            <i class="bi bi-exclamation-triangle me-2"></i>
            <?php if (session()->getFlashdata('pesan')): ?>
              <?= session()->getFlashdata('pesan') ?>
            <?php endif; ?>

            <?php if (session()->getFlashdata('errors')): ?>
              <ul class="mb-0 mt-1 small">
                <?php foreach (session()->getFlashdata('errors') as $error): ?>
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
    // modal tambah standar
    $('#formStandar').submit(function(e) {
      e.preventDefault();
      $.ajax({
        url: "<?= base_url('checklist/createstandar') ?>",
        type: "POST",
        data: $(this).serialize(),
        success: function(res) {
          if (res.status === 'success') {
            alert('Data berhasil ditambahkan!');
            $('#modalTambah').modal('hide');
            $('#formStandar')[0].reset();
          }
        }
      });
    });

    document.addEventListener('DOMContentLoaded', function() {
      // DETAIL MODAL
      var detailModal = document.getElementById('detailModal');
      detailModal.addEventListener('show.bs.modal', function(event) {
        var button = event.relatedTarget;

        var id = button.getAttribute('data-id');
        var item = button.getAttribute('data-item');
        var skor = button.getAttribute('data-skor');
        var catatan = button.getAttribute('data-catatan');
        var bukti = button.getAttribute('data-bukti');

        document.getElementById('detail-item').textContent = item;
        document.getElementById('detail-skor-text').textContent = skor;
        document.getElementById('detail-catatan').textContent = catatan;

        var buktiLink = document.getElementById('detail-bukti-link');
        var noBuktiText = document.getElementById('detail-bukti-none');

        if (bukti && bukti.trim() !== '') {
          buktiLink.href = bukti;
          buktiLink.textContent = 'Lihat Bukti'; // teks link
          buktiLink.style.display = 'inline-block';
          noBuktiText.style.display = 'none';
        } else {
          buktiLink.style.display = 'none';
          noBuktiText.style.display = 'inline';
        }

        // Tombol edit diarahkan ke modal edit
        var editButton = document.getElementById('btn-edit-detail');
        editButton.setAttribute('data-bs-toggle', 'modal');
        editButton.setAttribute('data-bs-target', '#modalEditItem');
        editButton.setAttribute('data-id', id);
        editButton.setAttribute('data-standar-id', button.getAttribute('data-standar-id'));
        editButton.setAttribute('data-item', item);
        editButton.setAttribute('data-skor', skor);
        editButton.setAttribute('data-catatan', catatan);
        editButton.setAttribute('data-bukti', bukti);
      });

      // EDIT MODAL
      var editModal = document.getElementById('modalEditItem');
      editModal.addEventListener('show.bs.modal', function(event) {
        var button = event.relatedTarget;

        var id = button.getAttribute('data-id');
        var item = button.getAttribute('data-item');
        var skor = button.getAttribute('data-skor');
        var catatan = button.getAttribute('data-catatan');
        var bukti = button.getAttribute('data-bukti');
        var standar_id = button.getAttribute('data-standar-id');

        document.getElementById('edit-id').value = id;
        document.getElementById('edit-standar_id').value = standar_id;
        document.getElementById('edit-item').value = item;
        document.getElementById('edit-catatan').value = catatan;
        document.getElementById('edit-bukti').value = bukti; // <--- Tambahkan baris ini

        var skorRadio = document.getElementById('skor-' + skor);
        if (skorRadio) {
          skorRadio.checked = true;
        }

        document.getElementById('form-edit-item').action = '/checklist/editItem/' + id;
      });

    });
    //tombol dropdown standar
    document.querySelectorAll('.toggle-btn').forEach(function(button) {
      const icon = button.querySelector('i');
      const targetSelector = button.getAttribute('data-bs-target');
      const collapseEl = document.querySelector(targetSelector);

      collapseEl.addEventListener('show.bs.collapse', function() {
        icon.classList.remove('bi-chevron-right');
        icon.classList.add('bi-chevron-down');
      });

      collapseEl.addEventListener('hide.bs.collapse', function() {
        icon.classList.remove('bi-chevron-down');
        icon.classList.add('bi-chevron-right');
      });
    });

    //Getflash
    document.addEventListener('DOMContentLoaded', function() {
      // Inisialisasi semua toast yang ada di halaman
      var toastElList = [].slice.call(document.querySelectorAll('.toast'))
      var toastList = toastElList.map(function(toastEl) {
        var toast = new bootstrap.Toast(toastEl);
        toast.show();
        return toast;
      });
    });
  </script>

  <?= $this->endSection() ?>