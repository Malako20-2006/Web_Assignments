<?php
include "check.php";
$title = "لوحة التحكم";
$layout = "dashboard";
include "header.php";
?>
<nav>
    <a href="product.php">انقر لإضافة منتج</a>
    <a href="users.php">انقر لإدارة المستخدمين</a>
    <a href="products.php">انقر لعرض المنتجات</a>
</nav>
<form method="post" action="logout.php" class="logout">
    <input type="hidden" name="token" value="<?= $token ?>">
    <button>تسجيل خروج</button>
</form>
</main></body></html>
