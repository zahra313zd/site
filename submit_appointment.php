<?php
require 'config.php';

// گرفتن داده‌ها از فرم
$doctor_id    = 1; // فعلاً فقط یک پزشک داریم
$user_name    = $_POST['user_name'] ?? '';
$phone        = $_POST['phone'] ?? '';
$visit_type   = $_POST['visit_type'] ?? '';
$service_type = $_POST['service_type'] ?? '';
$date         = $_POST['date'] ?? '';
$time         = $_POST['time'] ?? '';

// اعتبارسنجی اولیه
if (!$user_name || !$phone || !$visit_type || !$service_type || !$date || !$time) {
    die("لطفاً تمام فیلدها را پر کنید.");
}

// بررسی اینکه این زمان هنوز آزاد هست یا نه
$stmt = $pdo->prepare("SELECT id FROM available_slots WHERE doctor_id = ? AND date = ? AND time = ? AND status = 'آزاد'");
$stmt->execute([$doctor_id, $date, $time]);
$slot = $stmt->fetch();

if (!$slot) {
    die("این نوبت قبلاً رزرو شده است. لطفاً زمان دیگری را انتخاب کنید.");
}

// ثبت در جدول appointments
$stmt = $pdo->prepare("INSERT INTO appointments (doctor_id, user_name, phone, visit_type, service_type, date, time, status)
                       VALUES (?, ?, ?, ?, ?, ?, ?, 'رزرو شده')");
$stmt->execute([$doctor_id, $user_name, $phone, $visit_type, $service_type, $date, $time]);

// به‌روزرسانی وضعیت زمان در available_slots
$stmt = $pdo->prepare("UPDATE available_slots SET status = 'رزرو شده' WHERE id = ?");
$stmt->execute([$slot['id']]);

echo "نوبت شما با موفقیت رزرو شد ✅";
?>
