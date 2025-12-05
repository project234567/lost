<?php
include '../inc/db.php'; // الاتصال بالقاعدة
$error = '';
$item_id = $_GET['item_id'] ?? null;

if (!$item_id) {
    header("Location: ../index.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $item_id = $_POST['item_id'];
    $proof = '';
    if (isset($_FILES['proof']) && $_FILES['proof']['tmp_name']) {
        $dest = '../assets/img/proof_' . time() . '_' . basename($_FILES['proof']['name']);
        if (!move_uploaded_file($_FILES['proof']['tmp_name'], $dest)) {
            $error = "حدث خطأ عند رفع الصورة.";
        } else {
            $proof = substr($dest, 3); // تخزين مسار الصورة بدون "../"
        }
    }

    $claim_note = trim($_POST['claim_note'] ?? '');

    if (empty($proof) && empty($claim_note)) {
        $error = "يجب إدخال صورة أو كتابة سبب المطالبة لإرسال الادعاء.";
    }

    if (empty($error)) {
        $stmt = mysqli_prepare($conn, "INSERT INTO claims (item_id, user_id, proof, claim_note, status) VALUES (?, ?, ?, ?, ?)");
        $status = 'pending';
        $user_id = 1; // مثال: معرف المستخدم
        mysqli_stmt_bind_param($stmt, "iisss", $item_id, $user_id, $proof, $claim_note, $status);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);

        header("Location: ../index.php");
        exit;
    }
}
?>
<!doctype html>
<html lang="ar" dir="rtl">
<head>
  <meta charset="utf-8">
  <title>ادعاء ملكية</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="../assets/css/style.css" rel="stylesheet">
</head>
<body>
<div class="container" style="max-width:700px; margin-top:24px;">
  <div class="form-card p-3">
    <h4>ادعاء ملكية - أرفق إثبات</h4>

    <?php if(!empty($error)): ?>
        <div class="alert alert-danger"><?=htmlspecialchars($error)?></div>
    <?php endif; ?>

    <form method="post" enctype="multipart/form-data">
      <input type="hidden" name="item_id" value="<?=htmlspecialchars($item_id)?>">

      <div class="mb-3">
        <label>صورة إثبات (بطاقة/صورة)</label>
        <input type="file" name="proof" accept="image/*" class="form-control">
      </div>

      <div class="mb-3">
        <label>سبب المطالبة أو إثبات الملكية</label>
        <textarea name="claim_note" class="form-control" rows="4" placeholder="اكتب هنا سبب ملكيتك..."></textarea>
      </div>

      <div class="d-flex gap-2">
        <a href="../index.php" class="btn btn-secondary">عودة</a>
        <button type="submit" class="btn btn-primary">إرسال الادعاء</button>
      </div>
    </form>
  </div>
</div>
</body>
</html>
