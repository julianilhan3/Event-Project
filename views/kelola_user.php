<?php
require_once '../middleware/AuthMiddleware.php';
require_once '../config/Database.php';
require_once '../models/User.php';

if ($_SESSION['user']['role'] !== 'admin') {
  die("Akses hanya untuk Admin!");
}

$db = new Database();
$conn = $db->getConnection();
$user = new User($conn);
$data = $user->getAll();
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Kelola Pengguna</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
  <style>
    img.rounded-circle {
      object-fit: cover;
    }
    #sidebar {
      width: 250px;
      min-height: 100vh;
      transition: all 0.3s ease;
      background-color : blue;
    }
    #mainContent {
      transition: all 0.3s ease;
      margin-left: 20px;
      padding: 30px;
    }
    #sidebar a {
      text-decoration: none;
    }
  </style>
</head>
<body>

<!-- Navbar -->
<nav class="navbar navbar-light bg-light shadow-sm px-3">
  <button class="btn btn-outline-secondary" id="toggleSidebar">
    <i class="bi bi-list"></i>
  </button>
  <span class="ms-3 fw-bold">Kelola Pengguna</span>
</nav>

<!-- Layout -->
<div class="d-flex">
  <!-- Sidebar -->
  <div id="sidebar" class=" text-white p-3">
    <h5 class="text-center border-bottom pb-2 mb-3">Admin Panel</h5>
    <a href="dashboard_admin.php" class="text-white d-block py-2"><i class="bi bi-house-door me-2"></i>Dashboard</a>
    <a href="kelola_user.php" class="text-white d-block py-2"><i class="bi bi-people me-2"></i>Kelola Pengguna</a>
    <a href="statistik.php" class="text-white d-block py-2"><i class="bi bi-bar-chart me-2"></i>Statistik Event</a>
    <a href="ganti_password.php" class="text-white d-block py-2"><i class="bi bi-key me-2"></i>Ganti Password</a>
    <a href="../logout.php" class="text-white d-block py-2" onclick="return confirm('Keluar dari aplikasi?')"><i class="bi bi-box-arrow-right me-2"></i>Logout</a>
  </div>

  <!-- Main Content -->
  <div id="mainContent" class="w-100">
    <h3 class="mb-4">Kelola Pengguna</h3>

    <table class="table table-hover align-middle">
      <thead class="table-light">
        <tr>
          <th>Foto</th>
          <th>NIM</th>
          <th>Username</th>
          <th>Role</th>
          <th>Aksi</th>
        </tr>
      </thead>
      <tbody>
        <?php while ($row = $data->fetch_assoc()): ?>
          <tr>
            <td>
              <?php
                $foto = !empty($row['foto']) && file_exists("../uploads/{$row['foto']}") 
                  ? "../uploads/{$row['foto']}" 
                  : "https://via.placeholder.com/40x40?text=👤";
              ?>
              <img src="<?= $foto ?>" class="rounded-circle" width="40" height="40" alt="avatar" />
            </td>
            <td><?= htmlspecialchars($row['nim']) ?></td>
            <td><?= htmlspecialchars($row['username']) ?></td>
            <td><?= htmlspecialchars($row['role']) ?></td>
            <td>
              <?php if ($row['role'] !== 'admin'): ?>
                <a href="../controllers/UserController.php?delete=<?= $row['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Hapus user ini?')">Hapus</a>
              <?php endif; ?>
            </td>
          </tr>
        <?php endwhile; ?>
      </tbody>
    </table>
  </div>
</div>

<!-- Toggle Sidebar Script -->
<script>
  const toggleBtn = document.getElementById('toggleSidebar');
  const sidebar = document.getElementById('sidebar');
  const mainContent = document.getElementById('mainContent');

  toggleBtn.addEventListener('click', () => {
    if (sidebar.style.display === 'none') {
      sidebar.style.display = 'block';
      mainContent.style.marginLeft = '20px';
    } else {
      sidebar.style.display = 'none';
      mainContent.style.marginLeft = '0';
    }
  });
</script>
</body>
</html>
