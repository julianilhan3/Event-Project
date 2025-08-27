<?php
session_start();
require_once '../config/Database.php';
require_once '../models/User.php';

$db = new Database();
$conn = $db->getConnection();
$userModel = new User($conn);

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    // =========================
    // === REGISTRASI USER ====
    // =========================
    if (isset($_POST['register'])) {
        $nim = trim($_POST['nim']);
        $username = trim($_POST['username']);
        $password = $_POST['password'];
        $foto = null;

        // Validasi NIM harus 10 digit
        if (!preg_match('/^\d{10}$/', $nim)) {
            $_SESSION['error'] = "NIM harus terdiri dari 10 digit angka.";
            header("Location: ../views/register.php");
            exit;
        }

        if (strlen($password) < 6) {
            $_SESSION['error'] = "Password minimal 6 karakter.";
            header("Location: ../views/register.php");
            exit;
        }

        if ($userModel->isNIMExist($nim)) {
            $_SESSION['error'] = "NIM sudah terdaftar!";
            header("Location: ../views/register.php");
            exit;
        }

        // Upload Foto
        if (isset($_FILES['foto']) && $_FILES['foto']['error'] == 0) {
            $ext = pathinfo($_FILES['foto']['name'], PATHINFO_EXTENSION);
            $foto = uniqid() . '.' . $ext;
            move_uploaded_file($_FILES['foto']['tmp_name'], '../uploads/' . $foto);
        }

        // Buat akun user (role default = user)
        $userModel->register($nim, $username, $password, $foto);

        $_SESSION['success'] = "Registrasi berhasil. Silakan login.";
        header("Location: ../views/login.php");
        exit;
    }

    // =========================
    // ====== LOGIN USER =======
    // =========================
    if (isset($_POST['login'])) {
        $nim = $_POST['nim'];
        $password = $_POST['password'];

        $user = $userModel->login($nim, $password);

        if ($user) {
            $_SESSION['user'] = $user;
            if ($user['role'] == 'admin') {
                header("Location: ../views/dashboard_admin.php");
            } else {
                header("Location: ../views/dashboard_user.php");
            }
            exit;
        } else {
            $_SESSION['error'] = "NIM atau Password salah!";
            header("Location: ../views/login.php");
            exit;
        }
    }

}
