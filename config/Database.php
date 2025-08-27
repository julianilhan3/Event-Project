<?php
class Database {
    private $host = "localhost";
    private $db = "event_manager";
    private $user = "root";
    private $pass = "";
    public $conn;

    public function getConnection() {
        $this->conn = null;
        try {
            $this->conn = new mysqli($this->host, $this->user, $this->pass, $this->db);
        } catch (Exception $e) {
            echo "Koneksi gagal: " . $e->getMessage();
        }
        return $this->conn;
    }
    
}
