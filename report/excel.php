<?php
header("Content-Type: application/vnd-ms-excel");
header("Content-Disposition: attachment; filename=event.xls");

require_once '../config/Database.php';
require_once '../models/Event.php';

$db = new Database();
$conn = $db->getConnection();
$event = new Event($conn);
$data = $event->getAll();

echo "<table border='1'>
<tr><th>Nama</th><th>Tanggal</th><th>Lokasi</th></tr>";
while($row = $data->fetch_assoc()) {
    echo "<tr><td>{$row['nama_event']}</td><td>{$row['tanggal_event']}</td><td>{$row['lokasi_event']}</td></tr>";
}
echo "</table>";
