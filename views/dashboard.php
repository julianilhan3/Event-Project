<?php
require_once '../middleware/AuthMiddleware.php';
require_once '../config/Database.php';
require_once '../models/Event.php';

$db = new Database();
$conn = $db->getConnection();
$event = new Event($conn);

$role = $_SESSION['user']['role'];
$username = $_SESSION['user']['username'];
$nim = $_SESSION['user']['nim'];

// Pencarian & Pagination
$keyword = $_GET['keyword'] ?? '';
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$limit = 6;
$start = ($page - 1) * $limit;

// Hitung total event
if ($role === 'admin') {
  $totalQuery = $conn->prepare("SELECT COUNT(*) as total FROM events WHERE nama_event LIKE ?");
  $likeKeyword = "%$keyword%";
  $totalQuery->bind_param("s", $likeKeyword);
} else {
  $totalQuery = $conn->prepare("SELECT COUNT(*) as total FROM events WHERE nim_user = ? AND nama_event LIKE ?");
  $likeKeyword = "%$keyword%";
  $totalQuery->bind_param("ss", $nim, $likeKeyword);
}
$totalQuery->execute();
$totalResult = $totalQuery->get_result()->fetch_assoc();
$totalEvents = $totalResult['total'];
$totalPages = ceil($totalEvents / $limit);

// Ambil data event
if ($role === 'admin') {
  $stmt = $conn->prepare("SELECT * FROM events WHERE nama_event LIKE ? ORDER BY tanggal_event DESC LIMIT ?, ?");
  $stmt->bind_param("sii", $likeKeyword, $start, $limit);
} else {
  $stmt = $conn->prepare("SELECT * FROM events WHERE nim_user = ? AND nama_event LIKE ? ORDER BY tanggal_event DESC LIMIT ?, ?");
  $stmt->bind_param("ssii", $nim, $likeKeyword, $start, $limit);
}
$stmt->execute();
$data = $stmt->get_result();
?>

<!DOCTYPE html>
<html>
<head>
  <title>Dashboard <?= ucfirst($role) ?></title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
  <style>
    body {
      display: flex;
      min-height: 100vh;
    }
    .sidebar {
      width: 220px;
      background-color: #343a40;
      color: white;
      padding-top: 20px;
      position: fixed;
      top: 0;
      bottom: 0;
      left: 0;
    }
    .sidebar a {
      color: white;
      display: block;
      padding: 10px 20px;
      text-decoration: none;
    }
    .sidebar a:hover, .sidebar a.active {
      background-color: #495057;
    }
    .main-content {
      margin-left: 220px;
      padding: 20px;
      flex: 1;
    }
  </style>
</head>
<body>
  <!-- Sidebar -->
  <div class="sidebar">
    <h5 class="text-center">👋 <?= htmlspecialchars($username) ?></h5>
    <hr class="text-light">
    <?php if ($role === 'admin'): ?>
      <a href="dashboard_admin.php" class="active"><i class="bi bi-speedometer2"></i> Dashboard</a>
      <a href="kelola_user.php"><i class="bi bi-people"></i> Kelola Pengguna</a>
      <a href="statistik.php"><i class="bi bi-bar-chart"></i> Statistik Event</a>
    <?php else: ?>
      <a href="dashboard_user.php" class="active"><i class="bi bi-calendar-event"></i> Dashboard</a>
      <a href="tambah_event.php"><i class="bi bi-plus-circle"></i> Tambah Event</a>
    <?php endif; ?>
    <a href="ganti_password.php"><i class="bi bi-key"></i> Ganti Password</a>
    <a href="../logout.php"><i class="bi bi-box-arrow-right"></i> Logout</a>
  </div>

  <!-- Main Content -->
  <div class="main-content">
    <h3>Daftar Event</h3>

    <form method="get" class="mb-3">
      <input type="text" name="keyword" class="form-control" placeholder="Cari nama event..." value="<?= htmlspecialchars($keyword) ?>">
    </form>

    <div class="card shadow-sm">
      <div class="card-header bg-primary text-white">
        <h5 class="mb-0">Event Kamu</h5>
      </div>
      <div class="card-body">
        <table class="table table-bordered table-hover align-middle">
          <thead class="table-light">
            <tr>
              <th>ID</th>
              <th>Nama Event</th>
              <th>Tanggal</th>
              <th>Lokasi</th>
              <th>Deskripsi</th>
              <th>Poster</th>
              <th>Aksi</th>
            </tr>
          </thead>
          <tbody>
            <?php if ($data->num_rows > 0): ?>
              <?php while ($row = $data->fetch_assoc()): ?>
                <tr>
                  <td><?= $row['id'] ?></td>
                  <td><?= htmlspecialchars($row['nama_event']) ?></td>
                  <td><span class="badge bg-secondary"><?= date('d M Y', strtotime($row['tanggal_event'])) ?></span></td>
                  <td><?= htmlspecialchars($row['lokasi_event']) ?></td>
                  <td><?= nl2br(htmlspecialchars($row['deskripsi'])) ?></td>
                  <td>
                    <?php if ($row['poster']): ?>
                      <img src="../uploads/<?= $row['poster'] ?>" width="60" height="60" style="object-fit: cover;" class="rounded">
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
            <?php else: ?>
              <tr><td colspan="7" class="text-center text-muted">Tidak ada event ditemukan.</td></tr>
            <?php endif; ?>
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
</body>
</html>