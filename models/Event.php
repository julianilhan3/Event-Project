<?php
class Event {
    private $conn;
    private $table = "events";

    public function __construct($db) {
        $this->conn = $db;
    }

   public function getAll($keyword = null) {
    if ($keyword) {
        $sql = "SELECT * FROM events WHERE nama_event LIKE ?";
        $stmt = $this->conn->prepare($sql);
        $search = "%" . $keyword . "%";
        $stmt->bind_param("s", $search);
        $stmt->execute();
        return $stmt->get_result();
    } else {
        return $this->conn->query("SELECT * FROM events");
    }
}

public function getPaginated($start, $limit, $keyword = null) {
    if ($keyword) {
        $stmt = $this->conn->prepare("SELECT * FROM events WHERE nama_event LIKE ? ORDER BY tanggal_event DESC LIMIT ?, ?");
        $like = "%$keyword%";
        $stmt->bind_param("sii", $like, $start, $limit);
    } else {
        $stmt = $this->conn->prepare("SELECT * FROM events ORDER BY tanggal_event DESC LIMIT ?, ?");
        $stmt->bind_param("ii", $start, $limit);
    }
    $stmt->execute();
    return $stmt->get_result();
}

public function countAll($keyword = null) {
    if ($keyword) {
        $stmt = $this->conn->prepare("SELECT COUNT(*) as total FROM events WHERE nama_event LIKE ?");
        $like = "%$keyword%";
        $stmt->bind_param("s", $like);
    } else {
        $stmt = $this->conn->prepare("SELECT COUNT(*) as total FROM events");
    }
    $stmt->execute();
    $result = $stmt->get_result()->fetch_assoc();
    return $result['total'];
}


public function getByUser($nim_user) {
    $stmt = $this->conn->prepare("SELECT * FROM events WHERE nim_user = ?");
    $stmt->bind_param("s", $nim_user);
    $stmt->execute();
    return $stmt->get_result();
}


   public function create($id, $nama, $tanggal, $lokasi, $deskripsi, $poster, $nim_user) {
    $stmt = $this->conn->prepare("INSERT INTO events (id, nama_event, tanggal_event, lokasi_event, deskripsi, poster, nim_user) VALUES (?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("issssss", $id, $nama, $tanggal, $lokasi, $deskripsi, $poster, $nim_user);
    return $stmt->execute();
}

    public function update($id, $nama, $tanggal, $lokasi, $deskripsi, $poster) {
        $stmt = $this->conn->prepare("UPDATE events SET nama_event=?, tanggal_event=?, lokasi_event=?, deskripsi=?, poster=? WHERE id=?");
        $stmt->bind_param("sssssi", $nama, $tanggal, $lokasi, $deskripsi, $poster, $id);
        return $stmt->execute();
    }

    

    public function delete($id) {
        return $this->conn->query("DELETE FROM events WHERE id = $id");
    }

    public function find($id) {
        return $this->conn->query("SELECT * FROM events WHERE id = $id")->fetch_assoc();
    }

    public function countByUser() {
    $sql = "SELECT id, COUNT(*) as total FROM events GROUP BY id";
    return $this->conn->query($sql);
}

public function countAllEvents() {
    $stmt = $this->conn->query("SELECT COUNT(*) as total FROM events");
    $row = $stmt->fetch_assoc();
    return $row['total'];
}
}
