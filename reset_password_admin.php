<?php
require_once 'config/Database.php';

$db = new Database();
$conn = $db->getConnection();

$nim = 'admin001';
$newPassword = password_hash("admin123", PASSWORD_DEFAULT);

$stmt = $conn->prepare("UPDATE users SET password = ? WHERE nim = ?");
$stmt->bind_param("ss", $newPassword, $nim);

if ($stmt->execute()) {
    echo "✅ Password admin berhasil direset ke 'admin123'";
} else {
    echo "❌ Gagal reset password";
}
