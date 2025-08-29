

<?php
require 'db.php';

$visit_type = trim($_POST['visit_type'] ?? '');
$service_type = trim($_POST['service_type'] ?? '');
$selected_date = trim($_POST['selected_date'] ?? '');
$selected_time = trim($_POST['selected_time'] ?? '');
$user_name = trim($_POST['user_name'] ?? '');
$user_phone = trim($_POST['user_phone'] ?? '');

if (!$visit_type || !$service_type || !$selected_date || !$selected_time || !$user_name || !$user_phone) {
    die('تمام فیلدها باید پر شوند.');
}

$stmt = $conn->prepare("
  UPDATE appointment_slots 
  SET status = 1, user_name = ?, user_phone = ?, visit_type = ?, service_type = ? 
  WHERE appointment_date = ? AND appointment_time = ? AND status = 0
");
$stmt->bind_param("ssssss", $user_name, $user_phone, $visit_type, $service_type, $selected_date, $selected_time);
$stmt->execute();

if ($stmt->affected_rows === 0) {
    echo "<script>alert('این نوبت قبلاً رزرو شده است. لطفاً زمان دیگری را انتخاب کنید.'); window.location.href = 'drindex.html';</script>";
    exit;
}

$stmt->close();
$conn->close();
?>

<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
  <meta charset="UTF-8">
  <title>ثبت موفق</title>
  <style>
    body {
      font-family: 'Vazirmatn', sans-serif;
      background-color: #f0fdf4;
      text-align: center;
      padding: 80px;
    }
    .success-message {
      font-size: 22px;
      color: #16a34a;
      margin-bottom: 30px;
    }
  </style>
  <script>
    setTimeout(function () {
      window.location.href = "drindex.html";
    }, 4000); // بعد از ۴ ثانیه برمی‌گردد
  </script>
</head>
<body>
  <div class="success-message">✅ نوبت شما با موفقیت ثبت شد.</div>
  <div>در حال بازگشت به صفحه اصلی...</div>
</body>
</html>
