<?php
include "check.php";
if (isset($_POST['delete'])) {
    $stmt = $pdo->prepare("DELETE FROM products WHERE product_id=?");
    $stmt->execute([(int) $_POST['delete']]);
    go("products.php");
}
$sql = "SELECT *, price-coupon AS balance FROM products ORDER BY product_id DESC";
$products = $pdo->query($sql)->fetchAll(PDO::FETCH_ASSOC);
$title = "واجهة المنتجات";
include "header.php";
?>
<div class="table">
<table>
    <thead>
        <tr>
            <th>اسم المنتج</th>
            <th>سعر المنتج</th>
            <th>كوبون الخصم</th>
            <th>المبلغ المتبقي</th>
            <th>صورة المنتج</th>
            <th>الإجراءات</th>
        </tr>
    </thead>
    <tbody>
    <?php foreach ($products as $p) { ?>
        <tr>
            <td style="overflow-wrap:anywhere;min-width:95px"><?= show($p['name']) ?></td>
            <td><?= $p['price'] ?></td>
            <td><?= $p['coupon'] ?></td>
            <td><?= $p['balance'] ?></td>
            <td><img src="images/<?= show($p['photo']) ?>" alt="<?= show($p['name']) ?>"></td>
            <td>
                <form method="post" style="display:flex;gap:8px;justify-content:center">
                    <input type="hidden" name="token" value="<?= $token ?>">
                    <a style="background:#ffe48c;padding:7px 13px;border-radius:7px" href="product.php?id=<?= $p['product_id'] ?>">تعديل</a>
                    <button style="background:#b2293e;padding:7px 13px" name="delete" value="<?= $p['product_id'] ?>" onclick="return confirm('هل تريدين حذف المنتج؟')">حذف</button>
                </form>
            </td>
        </tr>
    <?php } ?>
    <?php if (!$products) { ?>
        <tr><td colspan="6">لا توجد منتجات بعد.</td></tr>
    <?php } ?>
    </tbody>
</table>
</div>
<a class="back" href="dashboard.php">العودة إلى لوحة التحكم</a>
</main></body></html>
