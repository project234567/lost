<?php
include '../inc/db.php'; // الاتصال بـ MySQLi

if(!isset($_GET['id'])){
    die("خطأ: لم يتم تحديد العنصر.");
}

$id = $_GET['id'];

// جلب بيانات العنصر
$stmt = mysqli_prepare($conn, "SELECT * FROM items WHERE id=?");
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$item = mysqli_fetch_assoc($result);
mysqli_stmt_close($stmt);

if(!$item){
    die("العنصر غير موجود.");
}

if($_SERVER['REQUEST_METHOD'] == 'POST'){
    $title = $_POST['title'];
    $location = $_POST['location'];
    $description = $_POST['description'];

    $stmt = mysqli_prepare($conn, "UPDATE items SET title=?, location=?, description=? WHERE id=?");
    mysqli_stmt_bind_param($stmt, "sssi", $title, $location, $description, $id);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);

    header("Location: admin.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
  <meta charset="UTF-8">
  <title>تعديل إعلان</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
</head>
<body>

<div class="container mt-5">
  <h2>تعديل الإعلان</h2>
  <form method="post" class="mt-4">

    <label>العنوان</label>
    <input type="text" name="title" value="<?=htmlspecialchars($item['title'])?>" class="form-control" required>

    <label class="mt-3">الموقع</label>
    <input type="text" name="location" value="<?=htmlspecialchars($item['location'])?>" class="form-control">

    <label class="mt-3">الوصف</label>
    <textarea name="description" rows="5" class="form-control"><?=htmlspecialchars($item['description'])?></textarea>

    <button type="submit" class="btn btn-primary mt-3">حفظ التعديلات</button>
    <a href="admin.php" class="btn btn-secondary mt-3">رجوع</a>

  </form>
</div>

</body>
</html>
