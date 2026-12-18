<?php
// أول حساب مدير. بعد ذلك يضيف المدير الحسابات من لوحة التحكم.
if (!isset($first)) {
    include "check.php";
    $first = false;
}
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = trim($_POST['username']);
    $password = $_POST['password'];
    $role = $first ? 'admin' : $_POST['role'];
    $stmt = $pdo->prepare("SELECT user_id FROM users WHERE username = ?");
    $stmt->execute([$name]);
    if ($stmt->fetch()) {
        $message = "اسم المستخدم موجود. اختاري اسمًا آخر.";
    } elseif ($name == '' || $password == '' || !in_array($role, ['admin','enduser'])) {
        $message = "أكملي بيانات الحساب.";
    } else {
        $stmt = $pdo->prepare("INSERT INTO users (username,password,role) VALUES (?,?,?)");
        $stmt->execute([$name, password_hash($password, PASSWORD_DEFAULT), $role]);
        if ($first) {
            go("index.php");
        }
        go("users.php?saved=1");
    }
}
if (isset($_GET['saved']) && !$first && !isset($message)) {
    $message = "تم حفظ الحساب.";
}
$title = $first ? "إنشاء حساب المدير الأول" : "إدارة المستخدمين";
include "header.php";
?>
<form method="post" class="panel">
    <input type="hidden" name="token" value="<?= $token ?>">
    <label>اسم المستخدم<input name="username" maxlength="80" required></label>
    <label>كلمة السر<input type="password" name="password" required></label>
    <label>نوع الحساب
        <select name="role">
            <?php if (!$first) { ?><option>enduser</option><?php } ?>
            <option>admin</option>
        </select>
    </label>
    <button>حفظ</button>
</form>
<?php if (!$first) { ?><a class="back" href="dashboard.php">العودة إلى لوحة التحكم</a><?php } ?>
</main></body></html>
