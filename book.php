<?php
// book.php
header('Content-Type: application/json');
require 'db.php';

// خواندن داده‌های JSON ارسالی
$data = json_decode(file_get_contents('php://input'), true);

if (
    empty($data['visit_type']) ||
    empty($data['service_type']) ||
    empty($data['selected_date']) ||
    empty($data['selected_time']) ||
    empty($data['user_name']) ||
    empty($data['user_phone'])
) {
    echo json_encode(['status' => 'error', 'message' => 'اطلاعات ناقص است.']);
    exit;
}

// تبدیل تاریخ شمسی به میلادی (فرض می‌کنیم که فرمت تاریخ شمسی به شکل YYYY/MM/DD است)
function convertToGregorian($date) {
    // این تابع ساده است، اگر بخوای می‌تونیم با کتابخانه‌های PHP دقیق‌تر کنیم
    // الان فرض می‌کنیم کاربر تاریخ میلادی داده یا سرور می‌تونه تاریخ رو قبول کنه
    return $date; 
}

$visit_type = $data['visit_type'];
$service_type = $data['service_type'];
$selected_date = convertToGregorian($data['selected_date']);
$selected_time = $data['selected_time'];
$user_name = $data['user_name'];
$user_phone = $data['user_phone'];

// بررسی اینکه نوبت قبلاً رزرو شده یا نه
$stmt = $pdo->prepare("SELECT COUNT(*) FROM appointments WHERE appointment_date = ? AND appointment_time = ?");
$stmt->execute([$selected_date, $selected_time]);
$count = $stmt->fetchColumn();

if ($count > 0) {
    echo json_encode(['status' => 'error', 'message' => 'این نوبت قبلاً گرفته شده است.']);
    exit;
}

// ثبت نوبت جدید
$stmt = $pdo->prepare("INSERT INTO appointments (visit_type, service_type, appointment_date, appointment_time, user_name, user_phone) VALUES (?, ?, ?, ?, ?, ?)");
try {
    $stmt->execute([$visit_type, $service_type, $selected_date, $selected_time, $user_name, $user_phone]);
    echo json_encode(['status' => 'success']);
} catch (Exception $e) {
    echo json_encode(['status' => 'error', 'message' => 'خطا در ثبت نوبت: ' . $e->getMessage()]);
}
