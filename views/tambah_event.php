<?php
require_once '../middleware/AuthMiddleware.php';
?>
<!DOCTYPE html>
<html>
<head>
  <title>Tambah Event</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-5">
  <h3>Tambah Event</h3>
  <form method="post" action="../controllers/EventController.php" enctype="multipart/form-data">
    <div class="mb-3">
      <label>ID (NIM Anda)</label>
      <input type="number" name="id" class="form-control" required>
    </div>
    <div class="mb-3">
      <label>Nama Event</label>
      <input type="text" name="nama" class="form-control" required>
    </div>
    <div class="mb-3">
      <label>Tanggal</label>
      <input type="date" name="tanggal" class="form-control" required>
    </div>
    <div class="mb-3">
      <label>Lokasi</label>
      <input type="text" name="lokasi" class="form-control" required>
    </div>
    <div class="mb-3">
      <label>Deskripsi</label>
      <textarea name="deskripsi" class="form-control" required></textarea>
    </div>
    <div class="mb-3">
      <label>Upload Poster</label>
      <input type="file" name="poster" class="form-control" required>
    </div>
    <button type="submit" name="create" class="btn btn-success">Simpan</button>
    <a href="dashboard_user.php" class="btn btn-secondary">Batal</a>
  </form>
</body>
</html>
