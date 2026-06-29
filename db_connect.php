<?php
$host = 'localhost';
$user = 'root';
$pass = ''; // เปลี่ยนรหัสผ่านตรงนี้ถ้า XAMPP ของคุณมีการตั้งรหัสผ่าน MySQL
$dbname = 'portfolio_db';

$conn = new mysqli($host, $user, $pass, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
$conn->set_charset("utf8mb4");
?>
