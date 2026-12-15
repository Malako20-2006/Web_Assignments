<?php
include "db.php";
$message = "";

// استقبال البيانات من النموذج
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $std_name = trim($_POST["std_name"] ?? "");
    $age = (int) ($_POST["age"] ?? 0);
    $std_order = (int) ($_POST["std_order"] ?? 0);
    $temp = $_FILES["photo"]["tmp_name"] ?? "";

    if ($std_name == "" || $age < 1 || $std_order < 1 || $temp == "") {
        $message = "أكمل البيانات واختر صورة.";
    } else {
      
        $info = @getimagesize($temp);
        $types = ["image/jpeg" => ".jpg", "image/png" => ".png"];
        if ($info && isset($types[$info["mime"]])) {
            $photo = uniqid() . $types[$info["mime"]];

            if (move_uploaded_file($temp, "images/" . $photo)) {
                
                $std_name = $conn->real_escape_string($std_name);
                $insertSql = "INSERT INTO student_list (std_name, age, std_order, photo)
                              VALUES ('$std_name', $age, $std_order, '$photo')";

                if ($conn->query($insertSql)) {
                    header("Location: studentpage.php");
                    exit;
                }
            } else {
                $message = "تعذر حفظ الصورة في مجلد images.";
            }
        } else {
            $message = "اختر صورة JPG أو PNG.";
        }
    }
}

// جلب الطلاب من قاعدة البيانات
$sql = "SELECT * FROM student_list ORDER BY std_order ASC, std_id ASC";
$result = $conn->query($sql);
$students = $result->fetch_all(MYSQLI_ASSOC);
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>قائمة الطلاب</title>
    <style>
        body {
            background-color: #f5f7fa;
            font-family: Tahoma, Arial, sans-serif;
            text-align: center;
            color: #2c3e50;
        }
        form, .card {
            background-color: white;
            padding: 20px;
            margin: 10px auto;
            border: 1px solid #ddd;
            border-radius: 10px;
        }
        form {
            max-width: 350px;
            text-align: right;
        }
        input, button {
            width: 100%;
            box-sizing: border-box;
            padding: 10px;
            margin: 6px 0 12px;
        }
        button {
            background-color: #2c3e50;
            color: white;
            border: none;
            cursor: pointer;
            font-size: 18px;
        }
        .card {
            display: inline-block;
            vertical-align: top;
            width: 200px;
            margin: 8px;
            overflow-wrap: anywhere;
        }
        img {
            width: 120px;
            height: 120px;
            object-fit: cover;
            border-radius: 50%;
        }
    </style>
</head>
<body>
    <h2>إضافة طالب</h2>
    <form method="post" enctype="multipart/form-data">
        <label for="name">الاسم</label>
        <input id="name" type="text" name="std_name" maxlength="100" required>

        <label for="age">العمر</label>
        <input id="age" type="number" name="age" min="1" max="150" required>

        <label for="order">الترتيب</label>
        <input id="order" type="number" name="std_order" min="1" max="2147483647" required>

        <label for="photo">الصورة (JPG أو PNG)</label>
        <input id="photo" type="file" name="photo" accept="image/jpeg,image/png" required>

        <button type="submit">إضافة</button>
        <?php echo $message; ?>
    </form>

    <h2>قائمة الطلاب</h2>
    <?php foreach ($students as $student) { ?>
        <div class="card">
            <img src="images/<?php echo $student['photo']; ?>" alt="صورة الطالب">
            <h3><?php echo htmlspecialchars($student['std_name']); ?></h3>
            <p>العمر: <?php echo $student['age']; ?></p>
            <p>الترتيب: <?php echo $student['std_order']; ?></p>
        </div>
    <?php } ?>
</body>
</html>
