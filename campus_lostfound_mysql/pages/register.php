<?php
session_start();
include '../inc/db.php';

$error = "";

if($_SERVER['REQUEST_METHOD'] == 'POST'){
    
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    
    // حفظ كلمة المرور كنص عادي (Plain Text) - بناءً على طلبك
    $password = mysqli_real_escape_string($conn, $_POST['password']); 
    $cpassword = $_POST['cpassword'];
    
    // الدور الافتراضي لجميع المسجلين الجدد هو 'user'
    $role = 'user'; 

    // 1. التحقق من تطابق كلمات المرور
    if($_POST['password'] !== $cpassword){
        $error = "كلمة المرور غير مطابقة";
    } else {
        
        // 2. التحقق من وجود الإيميل مسبقاً
        $check_query = "SELECT id FROM users WHERE email = '$email'";
        $check_result = mysqli_query($conn, $check_query);

        if (mysqli_num_rows($check_result) > 0) {
            $error = "هذا البريد الإلكتروني مسجل بالفعل. يرجى تسجيل الدخول أو استخدام بريد إلكتروني آخر.";
        } 
        
        // 3. إذا كان الإيميل فريداً، قم بالإدخال
        else {
            // إضافة حقل 'role' في استعلام الإدخال
            $query = "INSERT INTO users (name, email, password, role) VALUES ('$name', '$email', '$password', '$role')";
            
            if(mysqli_query($conn, $query)){
                // تسجيل الدخول التلقائي وحفظ الدور في الجلسة
                $_SESSION['user_id'] = mysqli_insert_id($conn);
                $_SESSION['user_name'] = $name;
                $_SESSION['user_role'] = $role; // حفظ الدور
                
                header("Location: ../index.php");
                exit;
            } else {
                $error = "حدث خطأ غير متوقع أثناء التسجيل.";
            }
        }
    }
}
?>
<!doctype html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="utf-8">
    <title>إنشاء حساب</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light d-flex justify-content-center align-items-center" style="height:100vh;">
    <form method="POST" class="p-4 bg-white rounded shadow-sm" style="width:300px;">
        <h3 class="mb-3">إنشاء حساب جديد</h3>
        <?php if($error): ?>
            <div class="alert alert-danger"><?= $error ?></div>
        <?php endif; ?>
        <input name="name" class="form-control mb-2" placeholder="الاسم الكامل" required>
        <input name="email" class="form-control mb-2" placeholder="الإيميل" required>
        <input name="password" type="password" class="form-control mb-2" placeholder="كلمة المرور" required>
        <input name="cpassword" type="password" class="form-control mb-2" placeholder="تأكيد كلمة المرور" required>
        <button class="btn btn-success w-100">إنشاء الحساب</button>
        <div class="mt-2 text-center">
            <a href="login.php">لديك حساب؟ تسجيل دخول</a>
        </div>
    </form>
</body>
</html>