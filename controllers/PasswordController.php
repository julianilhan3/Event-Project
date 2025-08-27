<?php
session_start();
require_once '../config/Database.php';
require_once '../models/User.php';

$db = new Database();
$conn = $db->getConnection();
$user = new User($conn);

if (isset($_POST['change'])) {
    $userData = $_SESSION['user'];
    $old = $_POST['old_password'];
    $new = $_POST['new_password'];

    $data = $user->login($userData['nim'], $old);
    if (!$data) {
        $_SESSION['error'] = "Password lama salah!";
        header("Location: ../views/ganti_password.php");
        exit;
    }

    if (strlen($new) < 6) {
        $_SESSION['error'] = "Password baru minimal 6 karakter.";
        header("Location: ../views/ganti_password.php");
        exit;
    }

    $newHashed = password_hash($new, PASSWORD_DEFAULT);
    $stmt = $conn->prepare("UPDATE users SET password=? WHERE id=?");
    $stmt->bind_param("si", $newHashed, $userData['id']);
    $stmt->execute();

    $_SESSION['success'] = "Password berhasil diubah.";
    header("Location: ../views/ganti_password.php");
}
