<?php

require_once "config/database.php";

$query = $pdo->query("SELECT COUNT(*) AS total FROM spklu");
$result = $query->fetch();

echo "Koneksi database berhasil!<br>";
echo "Jumlah lokasi SPKLU: " . $result['total'];

?>