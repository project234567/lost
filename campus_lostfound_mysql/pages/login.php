<?php
session_start();
include '../inc/db.php';

$error = "";

if($_SERVER['REQUEST_METHOD'] == 'POST'){
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $pass = mysqli_real_escape_string($conn, $_POST['password']);

    $query = "SELECT * FROM users WHERE email='$email'";
    $res = mysqli_query($conn, $query);
    $user = mysqli_fetch_assoc($res);

    if($user && $pass == $user['password']){
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['user_name'] = $user['name'];
        header("Location: ../index.php");
        exit;
    } else {
        $error = "بيانات غير صحيحة";
    }
}
?>
<!doctype html>
<html lang="ar" dir="rtl">
<head>
  <meta charset="utf-8">
  <title>تسجيل دخول</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light d-flex justify-content-center align-items-center" style="height:100vh;">
  <form method="POST" class="p-4 bg-white rounded shadow-sm" style="width:300px;">
    <h3 class="mb-3">تسجيل دخول</h3>
    <?php if($error): ?>
      <div class="alert alert-danger"><?= $error ?></div>
    <?php endif; ?>
    <input name="email" class="form-control mb-2" placeholder="الإيميل" required>
    <input name="password" type="password" class="form-control mb-2" placeholder="كلمة المرور" required>
    <button class="btn btn-primary w-100">دخول</button>
    <div class="mt-2 text-center">
      <a href="register.php">إنشاء حساب جديد</a>
    </div>
  </form>
</body>
</html>