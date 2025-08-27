<?php
session_start();
if (!isset($_SESSION['user'])) header('Location: login.php');

require_once '../config/Database.php';
require_once '../models/Event.php';

$db = new Database();
$conn = $db->getConnection();
$event = new Event($conn);

$data = $event->find($_GET['id']);
?>
<!DOCTYPE html>
<html>
<head>
  <title>Edit Event</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-5">
  <h3>Edit Event</h3>
  <form method="post" action="../controllers/EventController.php" enctype="multipart/form-data">
    <input type="hidden" name="id" value="<?= $data['id'] ?>">
    <div class="mb-3">
      <label>Nama Event</label>
      <input type="text" name="nama" class="form-control" value="<?= $data['nama_event'] ?>" required>
    </div>
    <div class="mb-3">
      <label>Tanggal</label>
      <input type="date" name="tanggal" class="form-control" value="<?= $data['tanggal_event'] ?>" required>
    </div>
    <div class="mb-3">
      <label>Lokasi</label>
      <input type="text" name="lokasi" class="form-control" value="<?= $data['lokasi_event'] ?>" required>
    </div>
    <div class="mb-3">
      <label>Deskripsi</label>
      <textarea name="deskripsi" class="form-control"><?= $data['deskripsi'] ?></textarea>
    </div>
    <div class="mb-3">
      <label>Poster (biarkan kosong jika tidak diganti)</label>
      <input type="file" name="poster" class="form-control">
    </div>
    <button type="submit" name="update" class="btn btn-primary">Update</button>
    <a href="dashboard.php" class="btn btn-secondary">Batal</a>
  </form>
</body>
</html>
