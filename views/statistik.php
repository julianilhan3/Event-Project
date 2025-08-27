<?php
require_once '../middleware/AuthMiddleware.php';
require_once '../config/Database.php';
require_once '../models/Event.php';

if ($_SESSION['user']['role'] !== 'admin') {
  die("Akses hanya untuk Admin!");
}

$db = new Database();
$conn = $db->getConnection();
$event = new Event($conn);
$stats = $event->countByUser();

$labels = $data = [];
while ($row = $stats->fetch_assoc()) {
  $labels[] = $row['id']; // ganti dengan username jika perlu
  $data[] = $row['total'];
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Statistik Event</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
  <style>
    #sidebar {
      width: 250px;
      min-height: 100vh;
      transition: all 0.3s ease;
      background-color : blue;
    }
    #mainContent {
      margin-left: 20px;
      padding: 30px;
      transition: all 0.3s ease;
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
  <span class="ms-3 fw-bold">Statistik Event</span>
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
    <div class="d-flex justify-content-between align-items-center mb-3">
      <h3 class="mb-0">📊 Statistik Event per Mahasiswa</h3>
   
    </div>

    <canvas id="eventChart" height="100"></canvas>
  </div>
</div>

<script>
  const ctx = document.getElementById('eventChart').getContext('2d');
  new Chart(ctx, {
    type: 'bar',
    data: {
      labels: <?= json_encode($labels) ?>,
      datasets: [{
        label: 'Jumlah Event',
        data: <?= json_encode($data) ?>,
        backgroundColor: 'rgba(54, 162, 235, 0.7)',
        borderRadius: 4
      }]
    },
    options: {
      responsive: true,
      plugins: {
        legend: { display: false }
      },
      scales: {
        y: { beginAtZero: true }
      }
    }
  });

  // Toggle Sidebar
  const toggleBtn = document.getElementById('toggleSidebar');
  const sidebar = document.getElementById('sidebar');
  const mainContent = document.getElementById('mainContent');

  toggleBtn.addEventListener('click', () => {
    sidebar.classList.toggle('d-none');
    if (sidebar.classList.contains('d-none')) {
      mainContent.style.marginLeft = '0';
    } else {
      mainContent.style.marginLeft = '20px';
    }
  });
</script>

</body>
</html>
