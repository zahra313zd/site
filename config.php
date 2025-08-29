<?php
$host = 'localhost';         // یا آدرس هاست
$db   = 'dr'; // اسم دیتابیس که ساختی
$user = 'root';              // نام کاربری دیتابیس (معمولاً root روی لوکال)
$pass = '';                  // رمز عبور (معمولاً خالی روی XAMPP)

try {
    $pdo = new PDO("mysql:host=$host;dbname=$db;charset=utf8", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("خطا در اتصال به پایگاه داده: " . $e->getMessage());
}
?>
<!--

<?php 
		//ارتباط با پایگاه داده
		$link=mysqli_connect("localhost","root","","school");
		$link->set_charset("utf8");
	?>
	
-->	