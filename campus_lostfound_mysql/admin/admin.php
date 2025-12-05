<?php
// **********************************************
// 1. حماية الوصول (Authentication Guard)
// **********************************************
session_start();

// تأكد من أن المستخدم قد سجل الدخول
// تأكد من صحة مسار صفحة تسجيل الدخول (login.php)
if (!isset($_SESSION['user_id'])) {
    header('Location: ../pages/login.php'); 
    exit;
}
// **********************************************
// نهاية الحماية
// **********************************************


// التحقق من أن ملف الاتصال موجود ويعمل بشكل صحيح
if (!file_exists('../inc/db.php')) {
    die("خطأ: ملف اتصال قاعدة البيانات (../inc/db.php) غير موجود.");
}

include '../inc/db.php'; // الاتصال بـ MySQLi. هذا السطر يجب أن يحدد المتغير $conn

// تأكيد أن المتغير $conn تم تعريفه بنجاح ككائن اتصال
if (!isset($conn) || !is_object($conn)) {
    die("خطأ قاتل: فشل إعداد اتصال قاعدة البيانات. تأكد من أن \$conn مُعرَّف في db.php.");
}

// جلب البيانات
$items_result = mysqli_query($conn, "SELECT * FROM items ORDER BY created_at DESC");

// جلب التعليقات
$comments_query = "SELECT 
                        co.id as comment_id, 
                        co.comment, 
                        co.created_at, 
                        i.title as item_title, 
                        u.name as user_name 
                    FROM comments co 
                    JOIN items i ON co.item_id = i.id 
                    JOIN users u ON co.user_id = u.id 
                    ORDER BY co.created_at DESC";
$comments_result = mysqli_query($conn, $comments_query);


// تحديث الحالة والحذف/التعديل
if($_SERVER['REQUEST_METHOD']=='POST' && isset($_POST['action'])){
    
    // 1. تحديث حالة الإعلان
    if($_POST['action']=='change_status' && isset($_POST['item_id'])){
        $stmt = mysqli_prepare($conn, "UPDATE items SET status=? WHERE id=?");
        mysqli_stmt_bind_param($stmt, "si", $_POST['status'], $_POST['item_id']);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);
        header("Location: admin.php"); exit;
    }
    
    // **تمت إزالة كود 'resolve_claim'**

    // 2. حذف التعليق
    if($_POST['action']=='delete_comment' && isset($_POST['comment_id'])){
        $stmt = mysqli_prepare($conn, "DELETE FROM comments WHERE id=?");
        mysqli_stmt_bind_param($stmt, "i", $_POST['comment_id']);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);
        header("Location: admin.php"); exit;
    }

    // 3. تعديل التعليق
    if($_POST['action']=='edit_comment' && isset($_POST['comment_id']) && isset($_POST['updated_comment'])){
        $stmt = mysqli_prepare($conn, "UPDATE comments SET comment=? WHERE id=?");
        mysqli_stmt_bind_param($stmt, "si", $_POST['updated_comment'], $_POST['comment_id']);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);
        header("Location: admin.php"); exit;
    }
}
?>
<!doctype html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="utf-8">
    <title>لوحة الأدمن</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;700&display=swap" rel="stylesheet">
    <link href="../assets/css/style.css" rel="stylesheet">
    <style>
        /* 🎨 المتغيرات والألوان الأساسية (من تنسيق Index) */
        :root {
            --primary-color: #008080; /* الأخضر الداكن (Teal) */
            --primary-darker: #006666; 
            --secondary-color: #f0f0f5; 
            --text-dark: #333;
            --text-light: #555;
            --shadow-subtle: 0 4px 15px rgba(0, 0, 0, 0.1);
        }

        /* 🖼️ الخلفية المتدرجة (Fade-out Gradient) */
        body { 
            background: none; 
            font-family: 'Cairo', sans-serif; 
            color: var(--text-dark);
            position: relative;
            min-height: 100vh;
            z-index: 1;
        }

        .page-bg {
            position: fixed; 
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-image: url('../assets/img/tb2.png'); /* تأكد من المسار الصحيح */
            background-size: cover;
            background-position: center;
            filter: blur(5px); 
            transform: scale(1.05); 
            z-index: -1; 
        }

        .page-bg::after {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            /* تدرج معتم يجعل الجزء العلوي أغمق */
            background: linear-gradient(
                to top, 
                rgba(248, 249, 250, 0.5) 0%, /* أبيض شبه شفاف في الأسفل لإظهار المحتوى */
                rgba(0, 0, 0, 0.4) 50%,     
                rgba(0, 0, 0, 0.7) 100%   
            ); 
        }
        
        /* 🆕 ستايل الطبقة الجديدة للمحتوى الرئيسي */
        #admin-content-wrapper {
            background: rgba(255, 255, 255, 0.9); /* خلفية بيضاء شفافة */
            padding: 30px;
            margin-top: 20px;
            margin-bottom: 30px;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            border: 1px solid #eee;
        }


        /* 🏞️ تنسيق البطاقة العلوية لتكون شفافة فوق الخلفية */
        .admin-header {
            background: rgba(255, 255, 255, 0.95) !important; 
            padding:18px 25px; 
            border-radius:12px; 
            border:1px solid #ddd; 
            box-shadow:0 3px 8px rgba(0,0,0,0.05);
        }


        /* 🖼️ تنسيق العناوين والأقسام */
        .section-title { 
            font-size: 1.5rem; 
            font-weight: 700; 
            margin: 30px 0 15px; 
            padding-bottom: 10px; 
            border-bottom: 2px solid var(--primary-color);
            color: var(--primary-color);
        }
        
        /* 📦 تنسيق البطاقات (مثل Index) */
        .card-item, .comment-item, .claim-card { 
            background: #fff; 
            border-radius: 12px; 
            padding: 20px;
            transition: 0.3s; 
            box-shadow: 0 5px 20px rgba(0,0,0,0.05); 
            border: 1px solid #eee;
        }
        .grid { 
            display: grid; 
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr)); 
            gap: 20px; 
        }

        /* 🏞️ الصور المصغرة */
        .image-thumb { 
            width: 100%; 
            height: 180px; 
            object-fit: cover; 
            border-radius: 8px; 
            margin-bottom: 5px; 
            border: 1px solid #f0f0f0;
        }
        
        /* ⚙️ تنسيق الأزرار المشابه لـ Index (الأخضر الداكن) */
        .btn-primary { 
            background-color: var(--primary-color); 
            border-color: var(--primary-color);
        }
        .btn-primary:hover { 
            background-color: var(--primary-darker); 
            border-color: var(--primary-darker); 
            transform: translateY(-1px);
        }
        .btn-danger {
            background-color: #dc3545;
            border-color: #dc3545;
        }
        .btn-danger:hover {
            background-color: #c82333;
            border-color: #c82333;
        }
        .btn-warning {
            background-color: #ffc107;
            border-color: #ffc107;
            color: #333;
        }
        .btn-warning:hover {
            background-color: #e0a800;
            border-color: #e0a800;
        }

        /* 💬 تنسيق التعليقات */
        .comment-item {
            border-right: 4px solid var(--primary-color);
        }
        
    </style>
</head>
<body>
<div class="page-bg"></div> 

<div class="container" style="margin-top:18px;">
    
    <div class="d-flex justify-content-between align-items-center mb-4 admin-header">
        <h3 style="margin:0; font-weight:700; color:var(--primary-color);"> لوحة تحكم المشرف</h3>
        <a href="../index.php" class="btn btn-primary" style="font-weight:600;">← العودة لصفحة الإعلانات</a>
    </div>

    <div id="admin-content-wrapper">

        <h5 class="section-title">إدارة الإعلانات (<?=($items_result) ? mysqli_num_rows($items_result) : 0?>)</h5>
        <div class="grid">
            <?php while($it = mysqli_fetch_assoc($items_result)): ?>
                <div class="card-item p-3">
                    <?php $imgPath = !empty($it['image']) ? "../".$it['image'] : "../assets/img/tb2.png"; ?>
                    <img src="<?=htmlspecialchars($imgPath)?>" class="image-thumb">
                    <h5 style="font-weight:700; margin-top:12px;"><?=htmlspecialchars($it['title'])?></h5>
                    <div class="small mb-2"><?=htmlspecialchars($it['location'])?></div>

                    <form method="post" class="mt-2 d-flex gap-2 align-items-center">
                        <input type="hidden" name="item_id" value="<?=$it['id']?>">
                        <input type="hidden" name="action" value="change_status">
                        <select name="status" class="form-control form-select form-select-sm" style="max-width:150px;">
                            <option value="lost"      <?=$it['status']=='lost' ? 'selected' : ''?>>مفقود</option>
                            <option value="found"     <?=$it['status']=='found' ? 'selected' : ''?>>معثور عليه</option>
                            <option value="returned"  <?=$it['status']=='returned' ? 'selected' : ''?>>تم تسليمه</option>
                        </select>
                        <button class="btn btn-sm btn-primary">حفظ الحالة</button>
                    </form>

                    <div class="d-flex gap-2 mt-3">
                        <a href="edit.php?id=<?=$it['id']?>" class="btn btn-sm btn-warning" style="min-width:70px;">تعديل الإعلان</a>
                        <form method="post" action="delet.php" onsubmit="return confirm('هل أنت متأكد من حذف الإعلان؟');">
                            <input type="hidden" name="id" value="<?=$it['id']?>">
                            <button class="btn btn-sm btn-danger" style="min-width:70px;">حذف الإعلان</button>
                        </form>
                    </div>
                </div>
            <?php endwhile; ?>
        </div>
        
        <h5 class="section-title">إدارة التعليقات (<?=($comments_result) ? mysqli_num_rows($comments_result) : 0?>)</h5>
        <div class="d-flex flex-column gap-3 mb-5">
            <?php while($c = mysqli_fetch_assoc($comments_result)): ?>
                <div class="comment-item p-3">
                    <div class="mb-2">
                        <strong>التعليق على:</strong> <a href="../index.php" style="color:var(--primary-color); text-decoration:none;"><?=htmlspecialchars($c['item_title'])?></a>
                    </div>
                    
                    <div class="mb-2">
                        <strong>الناشر:</strong> <?=htmlspecialchars($c['user_name'])?>
                        <small class="text-muted ms-3">| بتاريخ: <?= $c['created_at'] ?></small>
                    </div>
                    
                    <form method="post" class="d-flex gap-2 align-items-start">
                        <input type="hidden" name="comment_id" value="<?=$c['comment_id']?>">
                        <input type="hidden" name="action" value="edit_comment">
                        <textarea name="updated_comment" class="form-control form-control-sm" rows="1" required style="min-width: 300px;"><?=htmlspecialchars($c['comment'])?></textarea>
                        <button class="btn btn-sm btn-primary" type="submit" style="min-width:70px;">تعديل</button>
                    </form>
                    
                    <form method="post" onsubmit="return confirm('هل أنت متأكد من حذف هذا التعليق؟');" class="mt-2">
                        <input type="hidden" name="comment_id" value="<?=$c['comment_id']?>">
                        <input type="hidden" name="action" value="delete_comment">
                        <button class="btn btn-sm btn-danger" type="submit">حذف التعليق</button>
                    </form>
                    
                </div>
            <?php endwhile; ?>
        </div>
        
        </div>
    </div>
</body>
</html>