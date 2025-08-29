<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "booking_db"; // ← اینجا نام دیتابیس خودت رو بذار

$conn = new mysqli($servername, $username, $password, $dbname);

// بررسی اتصال
if ($conn->connect_error) {
    die("خطا در اتصال به پایگاه داده: " . $conn->connect_error);
}
?>
