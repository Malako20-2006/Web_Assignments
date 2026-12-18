<?php
include "db.php";
if (isset($_SESSION['role'])) {
    go("dashboard.php");
}
try {
    $first = $pdo->query("SELECT COUNT(*) FROM users")->fetchColumn() == 0;
} catch (PDOException $e) {
    exit("تحققي من إنشاء جدول users حسب ملف README.");
}
if ($first) {
    include "users.php";
    exit;
}
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $stmt = $pdo->prepare("SELECT * FROM users WHERE username = ?");
    $stmt->execute([trim($_POST['username'])]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);
    if ($user && password_verify($_POST['password'], $user['password'])) {
        session_regenerate_id(true);
        $_SESSION['role'] = $user['role'];
        if ($user['role'] == 'admin') {
            go("dashboard.php");
        }
        go("shop.php");
    }
    $message = "اسم المستخدم أو كلمة السر غير صحيحة.";
}
$title = "تسجيل الدخول";
include "header.php";
?>
<form method="post" class="panel">
    <input type="hidden" name="token" value="<?= $token ?>">
    <label>اسم المستخدم<input name="username" required></label>
    <label>كلمة السر<input type="password" name="password" required></label>
    <button>دخول</button>
</form>
</main></body></html>
