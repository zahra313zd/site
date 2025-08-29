
<?php
require 'db.php';
header('Content-Type: application/json');

$date = $_GET['date'] ?? '';
$stmt = $conn->prepare("SELECT appointment_time, status FROM appointment_slots WHERE appointment_date = ?");
$stmt->bind_param("s", $date);
$stmt->execute();
$result = $stmt->get_result();

$slots = [];
while ($row = $result->fetch_assoc()) {
  $slots[] = [
    'time' => substr($row['appointment_time'], 0, 5),
    'status' => (int)$row['status']
  ];
}
echo json_encode(['status' => 'success', 'slots' => $slots]);
?>