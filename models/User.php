<?php
class User {
    private $conn;
    private $table = "users";

    public function __construct($db) {
        $this->conn = $db;
    }

public function register($nim, $username, $password, $foto = null) {
    $stmt = $this->conn->prepare("INSERT INTO users (nim, username, password, foto) VALUES (?, ?, ?, ?)");
    $hashed = password_hash($password, PASSWORD_DEFAULT);
    $stmt->bind_param("ssss", $nim, $username, $hashed, $foto);
    return $stmt->execute();
}

  public function login($nim, $password) {
    $stmt = $this->conn->prepare("SELECT * FROM users WHERE nim = ?");
    $stmt->bind_param("s", $nim);
    $stmt->execute();
    $result = $stmt->get_result();
    $user = $result->fetch_assoc();

    if ($user && password_verify($password, $user['password'])) {
        return $user;
    }
    return false;
}

    public function isNIMExist($nim) {
    $stmt = $this->conn->prepare("SELECT id FROM users WHERE nim = ?");
    $stmt->bind_param("s", $nim);
    $stmt->execute();
    $result = $stmt->get_result();
    return $result->num_rows > 0;
}

public function getAll() {
    $stmt = $this->conn->prepare("SELECT * FROM users");
    $stmt->execute();
    return $stmt->get_result();
}

public function delete($id) {
    $stmt = $this->conn->prepare("DELETE FROM users WHERE id = ?");
    $stmt->bind_param("i", $id);
    return $stmt->execute();
}

public function countUsers() {
    $stmt = $this->conn->prepare("SELECT COUNT(*) as total FROM users WHERE role = 'user'");
    $stmt->execute();
    $result = $stmt->get_result()->fetch_assoc();
    return $result['total'];
}





}
