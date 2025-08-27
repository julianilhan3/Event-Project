<?php require_once '../middleware/AuthMiddleware.php'; ?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Ganti Password</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
  <style>
    body {
      background-color: #f9f9f9;
      font-family: 'Segoe UI', sans-serif;
    }
    .card {
      border-radius: 15px;
      box-shadow: 0 10px 30px rgba(0, 0, 0, 0.05);
    }
    .form-control:focus {
      box-shadow: none;
      border-color: #3b82f6;
    }
    .btn-primary {
      background-color: #1d4ed8;
      border: none;
    }
    .btn-primary:hover {
      background-color: #2563eb;
    }
  </style>
</head>
<body class="d-flex justify-content-center align-items-center vh-100">

  <div class="card p-4" style="width: 420px;">
    <h4 class="text-center fw-semibold mb-3">Ganti Password</h4>

    <?php if (isset($_SESSION['error'])): ?>
      <div class="alert alert-danger"><?= $_SESSION['error'] ?></div>
      <?php unset($_SESSION['error']); endif; ?>

    <?php if (isset($_SESSION['success'])): ?>
      <div class="alert alert-success"><?= $_SESSION['success'] ?></div>
      <?php unset($_SESSION['success']); endif; ?>

    <form action="../controllers/PasswordController.php" method="POST">
      
      <div class="mb-3">
        <label for="old_password" class="form-label">Password Lama</label>
        <div class="input-group">
          <input type="password" name="old_password" id="old_password" class="form-control" placeholder="Masukkan Password Lama" required>
          <button class="btn btn-outline-secondary" type="button" onclick="togglePassword('old_password', 'icon-old')">
            <i class="bi bi-eye" id="icon-old"></i>
          </button>
        </div>
      </div>

      <div class="mb-3">
        <label for="new_password" class="form-label">Password Baru</label>
        <div class="input-group">
          <input type="password" name="new_password" id="new_password" class="form-control" placeholder="Masukkan Password Baru" required>
          <button class="btn btn-outline-secondary" type="button" onclick="togglePassword('new_password', 'icon-new')">
            <i class="bi bi-eye" id="icon-new"></i>
          </button>
        </div>
      </div>

      <div class="d-grid mt-4">
        <button type="submit" name="change" class="btn btn-primary">Simpan</button>
        <a href="dashboard.php" class="btn btn-secondary mt-2">Kembali</a>
      </div>
    </form>
  </div>

  <script>
    function togglePassword(inputId, iconId) {
      const input = document.getElementById(inputId);
      const icon = document.getElementById(iconId);
      if (input.type === "password") {
        input.type = "text";
        icon.classList.replace('bi-eye', 'bi-eye-slash');
      } else {
        input.type = "password";
        icon.classList.replace('bi-eye-slash', 'bi-eye');
      }
    }
  </script>

</body>
</html>
