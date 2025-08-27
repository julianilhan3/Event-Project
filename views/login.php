<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Login</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">

  <style>
    body {
      background: #f8f9fa;
    }
    .card {
      border-radius: 1rem;
      box-shadow: 0 8px 16px rgba(0, 0, 0, 0.1);
    }
    .btn-toggle-eye {
      border-top-left-radius: 0;
      border-bottom-left-radius: 0;
    }
  </style>
</head>
<body>
  <div class="container d-flex justify-content-center align-items-center min-vh-100">
    <div class="col-md-6">
      <div class="card p-4">
        <h4 class="text-center mb-4">Silahkan Login</h4>

        <?php session_start(); ?>
        <?php if (isset($_SESSION['error'])): ?>
          <div class="alert alert-danger"><?= $_SESSION['error'] ?></div>
          <?php unset($_SESSION['error']); endif; ?>

        <?php if (isset($_SESSION['success'])): ?>
          <div class="alert alert-success"><?= $_SESSION['success'] ?></div>
          <?php unset($_SESSION['success']); endif; ?>

        <form action="../controllers/LoginController.php" method="post">
          <div class="mb-3">
            <label for="nim" class="form-label">NIM</label>
            <input type="text" name="nim" id="nim" class="form-control" placeholder="Masukkan NIM Anda" required>
          </div>

      <div class="mb-3">
        <label for="password" class="form-label">Password</label>
        <div class="input-group">
            <input type="password" name="password" id="password" class="form-control" placeholder="Masukkan Password" required>
            <button type="button" class="btn btn-outline-secondary" onclick="togglePassword()" id="toggleBtn">
            <i class="bi bi-eye" id="icon-eye"></i>
            </button>
        </div>
        </div>


          <div class="d-grid gap-2 mb-3">
            <button type="submit" name="login" class="btn btn-primary">Login</button>
          </div>
          <p class="text-center">
            Belum punya akun? <a href="register.php">Daftar di sini</a>
          </p>
        </form>
      </div>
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

</script>
</body>
</html>
