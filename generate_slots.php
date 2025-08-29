<?php
require 'db.php';

$times = ['09:00','09:30','10:00','10:30','11:00','11:30','13:00','13:30','14:00'];
$today = new DateTime();

for ($d = 0; $d < 7; $d++) {
  $date = clone $today;
  $date->modify("+$d day");
  $dateStr = $date->format('Y-m-d');

  foreach ($times as $time) {
    $stmt = $conn->prepare("INSERT INTO appointment_slots (appointment_date, appointment_time) VALUES (?, ?)");
    $stmt->bind_param("ss", $dateStr, $time);
    $stmt->execute();
  }
}
echo "نوبت‌ها ایجاد شدند.";
?>