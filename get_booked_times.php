<?php
include 'db.php'; // اتصال به دیتابیس

header('Content-Type: application/json');
$date = $_GET['date'] ?? '';

if (!$date) {
  echo json_encode([]);
  exit;
}

// فرض بر اینکه تاریخ در دیتابیس شمسی ذخیره شده
$sql = "SELECT selected_time FROM appointments WHERE selected_date = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $date);
$stmt->execute();
$result = $stmt->get_result();

$times = [];
while ($row = $result->fetch_assoc()) {
  $times[] = $row['selected_time'];
}

echo json_encode($times);
