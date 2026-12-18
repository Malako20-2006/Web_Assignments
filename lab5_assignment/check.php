<?php
include "db.php";
if (!isset($_SESSION['role'])) {
    go("index.php");
}
// منع المستخدم العادي من فتح صفحات الإدارة حتى بالرابط المباشر
if ($_SESSION['role'] != 'admin' && basename($_SERVER['SCRIPT_NAME']) != 'shop.php') {
    go("shop.php");
}
