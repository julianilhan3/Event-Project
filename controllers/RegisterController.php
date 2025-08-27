<?php
session_start();
require_once '../config/Database.php';
require_once '../models/User.php';

if (isset($_POST['register'])) {
    $nim = $_POST['nim'];
    $username = $_POST['username'];
    $password = $_POST['password'];
    $fotoName = null;

    // Cek apakah file diupload
    if (isset($_FILES['foto']) && $_FILES['foto']['error'] == 0) {
        $ext = pathinfo($_FILES['foto']['name'], PATHINFO_EXTENSION);
        $fotoName = uniqid() . '.' . $ext; // unikkan nama file
        $uploadPath = "../uploads/" . $fotoName;

        // Validasi ekstensi dan ukuran
        $allowedExt = ['jpg', 'jpeg', 'png', 'gif'];
        if (!in_array(strtolower($ext), $allowedExt)) {
            $_SESSION['error'] = "Format gambar tidak valid!";
            header("Location: ../views/register.php");
            exit;
        }

        if ($_FILES['foto']['size'] > 2 * 1024 * 1024) {
            $_SESSION['error'] = "Ukuran maksimal 2MB!";
            header("Location: ../views/register.php");
            exit;
        }

        // Simpan file ke folder uploads/
        move_uploaded_file($_FILES['foto']['tmp_name'], $uploadPath);
    }

    $db = new Database();
    $conn = $db->getConnection();
    $userModel = new User($conn);

    if ($userModel->isNIMExist($nim)) {
        $_SESSION['error'] = "NIM sudah terdaftar!";
        header("Location: ../views/register.php");
        exit;
    }

    if ($userModel->register($nim, $username, $password, $fotoName)) {
        $_SESSION['success'] = "Registrasi berhasil!";
        header("Location: ../views/login.php");
    } else {
        $_SESSION['error'] = "Registrasi gagal!";
        header("Location: ../views/register.php");
    }
}
?>
