<?php
require_once '../middleware/AuthMiddleware.php';
require_once '../config/Database.php';
require_once '../models/Event.php';
require_once '../models/User.php';


if ($_SESSION['user']['role'] !== 'admin') {
  die("Akses hanya untuk Admin.");
}

$db = new Database();
$conn = $db->getConnection();
$event = new Event($conn);
$totalEventCount = $event->countAllEvents();



$keyword = $_GET['keyword'] ?? null;
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$limit = 6;
$start = ($page - 1) * $limit;

$totalEvents = $event->countAll($keyword);
$totalPages = ceil($totalEvents / $limit);
$data = $event->getPaginated($start, $limit, $keyword);
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Dashboard Admin</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
  <style>
    body {
      overflow-x: hidden;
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
      width: 100%;
    }
     #sidebar a {
      text-decoration: none;
    }
    #sidebar  a.active {
      background-color: #003366;
    }
  </style>
</head>
<body>

<!-- Navbar -->
<nav class="navbar navbar-light bg-light shadow-sm px-3">
  <button class="btn btn-outline-secondary" id="toggleSidebar">
    <i class="bi bi-list"></i>
  </button>
  <span class="ms-3 fw-bold">Dashboard Admin</span>
</nav>

<!-- Layout Wrapper -->
<div class="d-flex">
  <!-- Sidebar -->
  <div id="sidebar" class=" text-white p-3">
    <h5 class="text-center border-bottom pb-2 mb-3">Admin Panel</h5>
    <a href="dashboard_admin.php" class="text-white d-block py-2"><i class="bi bi-house-door me-2"></i>Dashboard</a>
    <a href="kelola_user.php" class="text-white d-block py-2"><i class="bi bi-people me-2"></i>Kelola Pengguna</a>
    <a href="statistik.php" class="text-white d-block py-2"><i class="bi bi-bar-chart me-2"></i>Statistik Event</a>
    <a href="ganti_password.php" class="text-white d-block py-2"><i class="bi bi-key me-2"></i>Ganti Password</a>
    <a href="../logout.php" onclick="return confirm('Yakin keluar?')" class="text-white d-block py-2"><i class="bi bi-box-arrow-right me-2"></i>Logout</a>
  </div>

  <!-- Main Content -->
  <div id="mainContent">
    <div class="d-flex justify-content-between align-items-center mb-4">
      <h3>👋 Hai, <?= $_SESSION['user']['username'] ?> <small class="text-muted">(Admin)</small></h3>
    </div>

    <div class="mb-3">
      <form method="get">
        <input type="text" name="keyword" class="form-control" placeholder="Cari nama event..." value="<?= htmlspecialchars($keyword ?? '') ?>">
      </form>
    </div>
    <?php
    $user = new User($conn); // tambahkan ini
    $userCount = $user->countUsers(); // dan ini

    
    ?>
    <div class="row mb-4">
<div class="row mb-4">
  <div class="col-md-4">
    <div class="card bg-primary shadow-lg shadow-sm">
      <div class="card-body text-white">
        <h5 class="card-title"><i class="bi bi-people"></i> Total Pengguna</h5>
        <h3><?= $userCount ?></h3>
        <p class="card-text text-white">Jumlah pengguna yang terdaftar.</p>
      </div>
    </div>
  </div>
  
  <div class="col-md-4">
    <div class="card border-primary shadow-sm">
      <div class="card-body text-primary">
        <h5 class="card-title"><i class="bi bi-calendar-event"></i> Total Event</h5>
        <h3><?= $totalEventCount ?></h3>
        <p class="card-text text-muted">Jumlah semua event yang terdaftar.</p>
      </div>
    </div>
  </div>
</div>



    <div class="card shadow-sm">
      <div class="card-header  text-black d-flex justify-content-between align-items-center">
        <h5 class="mb-0">Daftar Semua Event</h5>
        <div>
          <a href="../report/pdf.php" class="btn btn-sm text-danger">Export PDF</a>
          <a href="../report/excel.php" class="btn btn-sm text-success">Export Excel</a>
        </div>
      </div>

      <div class="card-body">
        <table class="table table-bordered table-hover align-middle">
          <thead class="table-light">
            <tr>
              <th>ID Event</th>
              <th>Nama Event</th>
              <th>Tanggal</th>
              <th>Lokasi</th>
              <th>Deskripsi</th>
              <th>Poster</th>
              <th>Aksi</th>
            </tr>
          </thead>
          <tbody>
            <?php while ($row = $data->fetch_assoc()): ?>
              <tr>
                <td><?= $row['id'] ?></td>
                <td><?= htmlspecialchars($row['nama_event']) ?></td>
                <td><span class="badge bg-secondary"><?= date("d M Y", strtotime($row['tanggal_event'])) ?></span></td>
                <td><?= htmlspecialchars($row['lokasi_event']) ?></td>
                <td><?= nl2br(htmlspecialchars(substr($row['deskripsi'], 0, 200))) ?></td>
                <td>
                  <?php if ($row['poster']): ?>
                    <img src="../uploads/<?= $row['poster'] ?>" width="60" height="60" style="object-fit: cover;" class="rounded shadow-sm">
                  <?php else: ?>
                    <span class="text-muted">Tidak ada</span>
                  <?php endif; ?>
                </td>
                <td>
                  <a href="form_edit.php?id=<?= $row['id'] ?>" class="btn btn-warning btn-sm">Edit</a>
                  <a href="../controllers/EventController.php?delete=<?= $row['id'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Hapus event ini?')">Hapus</a>
                </td>
              </tr>
            <?php endwhile; ?>
          </tbody>
        </table>

        <!-- Pagination -->
        <nav>
          <ul class="pagination justify-content-center mt-3">
            <?php if ($page > 1): ?>
              <li class="page-item">
                <a class="page-link" href="?page=<?= $page - 1 ?>&keyword=<?= urlencode($keyword) ?>">&laquo;</a>
              </li>
            <?php endif; ?>
            <?php for ($i = 1; $i <= $totalPages; $i++): ?>
              <li class="page-item <?= $i == $page ? 'active' : '' ?>">
                <a class="page-link" href="?page=<?= $i ?>&keyword=<?= urlencode($keyword) ?>"><?= $i ?></a>
              </li>
            <?php endfor; ?>
            <?php if ($page < $totalPages): ?>
              <li class="page-item">
                <a class="page-link" href="?page=<?= $page + 1 ?>&keyword=<?= urlencode($keyword) ?>">&raquo;</a>
              </li>
            <?php endif; ?>
          </ul>
        </nav>

      </div>
    </div>
  </div>
</div>

<!-- JS Toggle Sidebar -->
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
