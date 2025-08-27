<?php session_start(); ?>
<!DOCTYPE html>
<html>
<head>
  <title>Registrasi Mahasiswa</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5 d-flex justify-content-center">
  <div class="card shadow p-4" style="width: 100%; max-width: 500px;">
    <h3 class="text-center mb-4">Form Registrasi</h3>

    <?php if (isset($_SESSION['error'])): ?>
      <div class="alert alert-danger"><?= $_SESSION['error'] ?></div>
      <?php unset($_SESSION['error']); endif; ?>

    <?php if (isset($_SESSION['success'])): ?>
      <div class="alert alert-success"><?= $_SESSION['success'] ?></div>
      <?php unset($_SESSION['success']); endif; ?>

    <form action="../controllers/RegisterController.php" method="post" enctype="multipart/form-data">

      <div class="mb-3">
        <label for="foto" class="form-label">Upload Foto</label>
        <input type="file" name="foto" accept="img/*" class="form-control" id="foto">
      </div>

      <div class="mb-3">
        <label for="nim" class="form-label">NIM</label>
        <input type="text" name="nim" class="form-control" id="nim" required>
      </div>

      <div class="mb-3">
        <label for="username" class="form-label">Nama Pengguna</label>
        <input type="text" name="username" class="form-control" id="username" required>
      </div>

      <div class="mb-3">
        <label for="password" class="form-label">Password</label>
        <div class="input-group">
          <input type="password" name="password" id="password" class="form-control" required>
          <button type="button" class="btn btn-outline-secondary" onclick="togglePassword()">
            <i class="bi bi-eye" id="icon-eye"></i>
          </button>
        </div>
      </div>

      <div class="d-grid">
        <button type="submit" name="register" class="btn btn-success">Daftar</button>
      </div>
      <div class="mt-3 text-center">
        <a href="login.php" class="btn btn-link">Sudah punya akun? Login</a>
      </div>
    </form>
  </div>
</div>

<script>
function togglePassword() {
  const input = document.getElementById('password');
  const icon = document.getElementById('icon-eye');
  if (input.type === 'password') {
    input.type = 'text';
    icon.classList.remove('bi-eye');
    icon.classList.add('bi-eye-slash');
  } else {
    input.type = 'password';
    icon.classList.remove('bi-eye-slash');
    icon.classList.add('bi-eye');
  }
}
</script>

</body>
</html>
