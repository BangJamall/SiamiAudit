<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet" >
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <link href="<?= base_url('/CSS/style.css')?>" rel="stylesheet" >
    <link href="<?= base_url('/CSS/isi.css')?>" rel="stylesheet" >
    <link href="<?= base_url('/CSS/modalstyle.css')?>" rel="stylesheet" >
</head>
<body>
<div class="sidebar">
    <div class="logo-container">
        <img src="/img/LOGO PNUP.png" alt="Logo">
            <div class="text-container">
            <h4>SIAMI PRODI</h4>
            <p>POLITEKNIK NEGERI UJUNG PANDANG</p>
        </div>
    </div> 
        <a href="/pages/dashboard" ><i class="bi bi-house-door-fill me-2"></i>Home</a>
        <a href="/pages/checklistaudit"><i class="bi bi-check-square-fill me-2"></i>Checklist Audit</a>
        <a href="/pages/jadwalaudit"><i class="bi bi-calendar-event me-2"></i>Jadwal Audit</a>
        <a href="/pages/temuanaudit"><i class="bi bi-journal-check me-2"></i>Temuan Audit</a>
        <a href="/pages/notifikasi"><i class="bi bi-bell-fill me-2"></i>Notifikasi</a>
</div>

<div class="header">
    <div class="AMI">
        <h6>Audit Mutu Internal Prodi D4 TMJ</h6>
    </div>
    <div class="profile">
        <div class="nama">
            <i class="bi bi-person-circle fs-4"></i>
                <h6 class="nama-dosen" 
                data-bs-toggle="modal" 
                data-bs-target="#logoutModal" 
                style="cursor:pointer">
                <?= esc($user['name']) ?></h6>
        </div>
    </div>
</div>

<!-- Modal Logout -->
<div class="modal fade" id="logoutModal" tabindex="-1" aria-labelledby="logoutModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content border-0 shadow-lg rounded-4">
      <div class="modal-header bg-navy text-white rounded-top-4">
        <h5 class="modal-title" id="logoutModalLabel">
          <i class="bi bi-box-arrow-right me-2"></i>Konfirmasi Logout
        </h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Tutup"></button>
      </div>
      <div class="modal-body text-center py-4">
        <i class="bi bi-person-circle fs-1 text-navy mb-3"></i>
        <p class="mb-0 fs-5">Apakah Anda yakin ingin logout?</p>
      </div>
      <div class="modal-footer justify-content-center">
        <button type="button" class="btn btn-outline-secondary px-4" data-bs-dismiss="modal">
          <i class="bi bi-x-circle me-1"></i> Batal
        </button>
        <a href="/logout" class="btn btn-danger px-4">
          <i class="bi bi-box-arrow-right me-1"></i> Logout
        </a>
      </div>
    </div>
  </div>
</div>

<?= $this->renderSection('content')?>
</body>
</html>