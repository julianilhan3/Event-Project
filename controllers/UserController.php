<?php
session_start();
require_once '../config/Database.php';
require_once '../models/User.php';

$db = new Database();
$conn = $db->getConnection();
$user = new User($conn);

if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $user->delete($id);
    header("Location: ../views/kelola_user.php");
}
