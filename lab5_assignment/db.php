<?php
session_start();
$host = "localhost";
$dbname = "lab5_assignment";
$username = "root";
$password = "";

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    exit("تحققي من تشغيل MySQL وإنشاء قاعدة lab5_assignment وإعدادات db.php");
}

function go($page) {
    header("Location: " . $page);
    exit;
}

// التحقق من الطلبات المرسلة من نماذج الموقع
if (!isset($_SESSION['token'])) {
    $_SESSION['token'] = bin2hex(random_bytes(16));
}
$token = $_SESSION['token'];
if ($_SERVER['REQUEST_METHOD'] == 'POST' && ($_POST['token'] ?? '') !== $token) {
    exit("انتهت الجلسة. أعيدي تحميل الصفحة.");
}
function show($text) {
    return htmlspecialchars($text, ENT_QUOTES, 'UTF-8');
}
