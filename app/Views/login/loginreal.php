<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - SIAMI PRODI</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="<?= base_url('CSS/login.css') ?>">
</head>

<body>
    <div class="login-container">
        <div class="login-box shadow">
            <div class="text-center mb-4">
                <img src="img/LOGO PNUP.png" alt="Logo" class="logo-img mb-2">
                <h4 class="mb-0 fw-bold">SIAMI PRODI</h4>
                <small>POLITEKNIK NEGERI UJUNG PANDANG</small>
            </div>
            <form method="post" action="<?= base_url('home/proseslogin') ?>">
                <?= csrf_field() ?>
                <div class="mb-3">
                    <input type="text" name="username" class="form-control" placeholder="Username">
                </div>
                <div class="mb-3 position-relative">
                    <input type="password" name="password" id="passwordInput" class="form-control" placeholder="Password">
                    <span class="toggle-password"><i class="bi bi-eye" id="toggleIcon"></i></span>
                </div>
                <div class="mb-3 form-check" style="margin-left: 10px;">
                    <input type="checkbox" class="form-check-input" id="rememberMe">
                    <label class="form-check-label" for="rememberMe">Remember Me</label>
                </div>
                <button type="submit" class="btn btn-primary w-100">Login</button>

                <?php if (session()->getFlashdata('error')): ?>
                    <div style="color: red;"><?= session()->getFlashdata('error') ?></div>
                <?php endif; ?>
            </form>
        </div>
    </div>

    <!-- Bootstrap icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
</body>

<script>
    const passwordInput = document.getElementById('passwordInput');
    const toggleIcon = document.getElementById('toggleIcon');

    toggleIcon.addEventListener('click', function() {
        const isPassword = passwordInput.type === 'password';
        passwordInput.type = isPassword ? 'text' : 'password';

        // Ganti ikon
        toggleIcon.classList.toggle('bi-eye');
        toggleIcon.classList.toggle('bi-eye-slash');
    });
</script>

</html>