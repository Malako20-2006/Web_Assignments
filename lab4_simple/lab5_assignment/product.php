<?php
include "check.php";
$id = (int) ($_GET['id'] ?? 0);
$name = $price = $coupon = $photo = "";

// عند التعديل نعرض البيانات القديمة في نفس النموذج
if ($id) {
    $stmt = $pdo->prepare("SELECT * FROM products WHERE product_id = ?");
    $stmt->execute([$id]);
    $row = $stmt->fetch(PDO::FETCH_ASSOC);
    if (!$row) {
        go("products.php");
    }
    $name = $row['name'];
    $price = $row['price'];
    $coupon = $row['coupon'];
    $photo = $row['photo'];
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = trim($_POST['name'] ?? '');
    $price = $_POST['price'] ?? '';
    $coupon = $_POST['coupon'] ?? '';
    if ($name == '' || !preg_match('/^[0-9]{1,8}(\.[0-9]{1,2})?$/D', $price)
        || !preg_match('/^[0-9]{1,8}(\.[0-9]{1,2})?$/D', $coupon) || $coupon > $price) {
        $message = "أدخلي الاسم والسعر والخصم بشكل صحيح. الخصم لا يتجاوز السعر.";
    } elseif (!$id || $_FILES['photo']['error'] != UPLOAD_ERR_NO_FILE) {
        $temp = $_FILES['photo']['tmp_name'];
        $info = $temp ? @getimagesize($temp) : false;
        $types = ['image/jpeg'=>'.jpg', 'image/png'=>'.png'];
        if (!$info || !isset($types[$info['mime']])) {
            $message = "اختاري صورة JPG أو PNG ضمن حجم الرفع المسموح.";
        } else {
            $newPhoto = uniqid() . $types[$info['mime']];
            if (move_uploaded_file($temp, "images/" . $newPhoto)) {
                $photo = $newPhoto;
            } else {
                $message = "تأكدي من وجود مجلد images وإمكانية الكتابة فيه.";
            }
        }
    }

    if (!isset($message)) {
        if ($id) {
            $stmt = $pdo->prepare("UPDATE products SET name=?, price=?, coupon=?, photo=? WHERE product_id=?");
            $stmt->execute([$name, $price, $coupon, $photo, $id]);
        } else {
            $stmt = $pdo->prepare("INSERT INTO products (name,price,coupon,photo) VALUES (?,?,?,?)");
            $stmt->execute([$name, $price, $coupon, $photo]);
        }
        go("products.php");
    }
}
$title = $id ? "واجهة تعديل المنتجات" : "واجهة إضافة منتج";
include "header.php";
?>
<form class="panel" method="post" enctype="multipart/form-data" oninput="balance.value=(price.value-coupon.value).toFixed(2)">
    <input type="hidden" name="token" value="<?= $token ?>">
    <label>اسم المنتج<input name="name" maxlength="100" required value="<?= show($name) ?>"></label>
    <label>سعر المنتج<input type="number" name="price" min="0" max="99999999.99" step="0.01" required value="<?= show($price) ?>"></label>
    <label>كوبون الخصم<input type="number" name="coupon" min="0" max="99999999.99" step="0.01" required value="<?= show($coupon) ?>"></label>
    <label>المبلغ المتبقي<input name="balance" readonly value="<?= number_format((float)$price - (float)$coupon, 2, '.', '') ?>"></label>
    <label>صورة المنتج <?= $id ?  : '' ?>
        <input type="file" name="photo" accept="image/png,image/jpeg" <?= $id ? '' : 'required' ?>>
    </label>
    <button><?= $id ? 'تحديث' : 'حفظ' ?></button>
</form>
<a class="back" href="dashboard.php">العودة إلى لوحة التحكم</a>
</main></body></html>
