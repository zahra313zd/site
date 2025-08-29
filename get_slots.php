<?php
require 'config.php';

$date = $_GET['date'] ?? null;
$doctor_id = 1; // فرضاً فقط یه دکتر داریم

if (!$date) {
    echo json_encode([]);
    exit;
}

$stmt = $pdo->prepare("SELECT time FROM available_slots WHERE doctor_id = ? AND date = ? AND status = 'آزاد' ORDER BY time ASC");
$stmt->execute([$doctor_id, $date]);
$times = $stmt->fetchAll(PDO::FETCH_COLUMN);

echo json_encode($times);
?>
