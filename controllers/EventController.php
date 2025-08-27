<?php
session_start();

require_once '../config/Database.php';
require_once '../models/Event.php';

$db = new Database();
$conn = $db->getConnection();
$event = new Event($conn);

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id = $_POST['id'];
    $nama = $_POST['nama'];
    $tanggal = $_POST['tanggal'];
    $lokasi = $_POST['lokasi'];
    $deskripsi = $_POST['deskripsi'];

    // Upload File Poster
    $poster = '';
    if ($_FILES['poster']['name']) {
        $allowed = ['jpg', 'jpeg', 'png'];
        $ext = strtolower(pathinfo($_FILES['poster']['name'], PATHINFO_EXTENSION));
        $size = $_FILES['poster']['size'];

        if (!in_array($ext, $allowed)) {
            die("Format file tidak valid. Hanya JPG/PNG.");
        }

        if ($size > 2 * 1024 * 1024) {
            die("Ukuran file terlalu besar. Maksimal 2MB.");
        }

        $poster = uniqid() . ".$ext";
        move_uploaded_file($_FILES['poster']['tmp_name'], "../uploads/$poster");
    }

    // CREATE
    if (isset($_POST['create'])) {
        $nim_user = $_SESSION['user']['nim'];
        $event->create($id, $nama, $tanggal, $lokasi, $deskripsi, $poster, $nim_user);
    }

    // UPDATE
    if (isset($_POST['update'])) {
        $event->update($id, $nama, $tanggal, $lokasi, $deskripsi, $poster);
    }

    // ✅ Redirect sesuai role
    if ($_SESSION['user']['role'] == 'admin') {
        header("Location: ../views/dashboard_admin.php");
    } else {
        header("Location: ../views/dashboard_user.php");
    }
    exit;
}

// DELETE
if (isset($_GET['delete'])) {
    $event->delete($_GET['delete']);

    // ✅ Redirect sesuai role juga saat hapus
    if ($_SESSION['user']['role'] == 'admin') {
        header("Location: ../views/dashboard_admin.php");
    } else {
        header("Location: ../views/dashboard_user.php");
    }
    exit;
}
