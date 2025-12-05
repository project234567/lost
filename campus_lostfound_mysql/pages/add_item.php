<?php
include '../inc/db.php'; // الاتصال بـ MySQLi
$msg = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $title = $_POST['title'] ?? '';
    $desc  = $_POST['description'] ?? '';
    $loc   = $_POST['location'] ?? '';
    $date  = $_POST['date_lost'] ?? '';
    $status = $_POST['status'] ?? 'lost';
    $userId = 1; // معرف المستخدم، ثابت حاليا

    // رفع الصورة
    if (isset($_FILES['image']) && $_FILES['image']['tmp_name']) {
        $filename = time() . '_' . basename($_FILES['image']['name']);
        $dest = '../assets/img/' . $filename;
        move_uploaded_file($_FILES['image']['tmp_name'], $dest);
        $dbPath = 'assets/img/' . $filename;
    } else {
        $dbPath = ''; // لا صورة
    }

    // حفظ في قاعدة البيانات
    $stmt = mysqli_prepare($conn, "INSERT INTO items (title, description, location, date_lost, status, image, user_id) VALUES (?,?,?,?,?,?,?)");
    mysqli_stmt_bind_param($stmt, "ssssssi", $title, $desc, $loc, $date, $status, $dbPath, $userId);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);

    header("Location: ../index.php");
    exit;
}
?>
<!doctype html>
<html lang="ar" dir="rtl">
<head>
  <meta charset="utf-8">
  <title>أضف بلاغ - Lost & Found</title>
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="../assets/css/style.css" rel="stylesheet">
</head>
<body>
<div class="container" style="max-width:900px; margin-top:24px;">
  <div class="form-card p-4 shadow-sm border rounded">
    <h3 class="mb-4">أضف بلاغ</h3>
    <form method="post" enctype="multipart/form-data">
      <div class="mb-3">
        <label>اسم العنصر</label>
        <input name="title" class="form-control" required>
      </div>
      <div class="mb-3">
        <label>الوصف</label>
        <textarea name="description" class="form-control" rows="4"></textarea>
      </div>
      <div class="mb-3">
        <label>المكان</label>
        <input name="location" class="form-control">
      </div>
      <div class="mb-3">
        <label>تاريخ الحدوث</label>
        <input name="date_lost" type="date" class="form-control">
      </div>
      <div class="mb-3">
        <label>نوع البلاغ</label>
        <select name="status" class="form-control">
          <option value="lost">مفقود</option>
          <option value="found">معثور عليه</option>
        </select>
      </div>
      <div class="mb-3">
        <label>صورة (اختياري)</label>
        <input name="image" type="file" accept="image/*" class="form-control">
      </div>
      <div class="d-flex gap-2 mt-3">
        <a href="../index.php" class="btn btn-secondary">عودة</a>
        <button type="submit" class="btn btn-primary">أرسل البلاغ</button>
      </div>
    </form>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
