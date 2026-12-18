<?php
include "check.php";
$sql = "SELECT *, price-coupon AS balance FROM products ORDER BY product_id DESC";
$products = $pdo->query($sql)->fetchAll(PDO::FETCH_ASSOC);
$title = "واجهة عرض منتجات المحل";
include "header.php";
?>
<div class="table">
<table>
    <tr>
        <th>اسم المنتج</th><th>سعر المنتج</th><th>كوبون الخصم</th>
        <th>المبلغ المتبقي</th><th>صورة المنتج</th>
    </tr>
    <?php foreach ($products as $p) { ?>
    <tr>
        <td><?= show($p['name']) ?></td>
        <td><?= $p['price'] ?></td>
        <td><?= $p['coupon'] ?></td>
        <td><?= $p['balance'] ?></td>
        <td><img src="images/<?= show($p['photo']) ?>" alt="<?= show($p['name']) ?>"></td>
    </tr>
    <?php } ?>
    <?php if (!$products) { ?><tr><td colspan="5">لا توجد منتجات بعد.</td></tr><?php } ?>
</table>
</div>
<?php if ($_SESSION['role'] == 'admin') { ?>
    <a class="back" href="dashboard.php">العودة إلى لوحة التحكم</a>
<?php } else { ?>
    <form method="post" action="logout.php" class="logout">
        <input type="hidden" name="token" value="<?= $token ?>">
        <button>تسجيل خروج</button>
    </form>
<?php } ?>
</main></body></html>
