<?php
// بدء الجلسة يجب أن يكون أول شيء
session_start();

// التحقق من المسار الصحيح لملف الاتصال
if (!file_exists('inc/db.php')) {
    die("خطأ: ملف اتصال قاعدة البيانات (inc/db.php) غير موجود.");
}

include 'inc/db.php';

// التأكد من أن الاتصال تم بنجاح
if (!isset($conn) || !is_object($conn)) {
    die("خطأ: فشل إعداد اتصال قاعدة البيانات. تأكد من أن \$conn مُعرَّف في db.php.");
}


// استقبال قيمة البحث مع التحقق من وجودها
$search = $_GET['q'] ?? '';

// بناء استعلام قاعدة البيانات (مع استخدام الأفضلية لـ mysqli_real_escape_string)
$sql = "SELECT * FROM items";
if($search){
    // استخدام mysqli_real_escape_string لحماية الاستعلام
    // ملاحظة: يُفضل استخدام prepared statements بدلاً من الهروب لضمان أعلى حماية
    $search_esc = "%" . mysqli_real_escape_string($conn, $search) . "%";
    $sql .= " WHERE title LIKE '$search_esc' OR location LIKE '$search_esc'";
}
$sql .= " ORDER BY created_at DESC";

// تنفيذ الاستعلام
$result = mysqli_query($conn, $sql);

// التحقق من نجاح الاستعلام قبل جلب النتائج
if ($result === false) {
    die("خطأ في الاستعلام: " . mysqli_error($conn));
}

$items = mysqli_fetch_all($result, MYSQLI_ASSOC);
?>
<!doctype html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="utf-8">
    <title>Lost & Found - جامعة تبوك</title>
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;700&display=swap" rel="stylesheet">
    <style>
        /* 🎨 المتغيرات والألوان الأساسية */
        :root {
            --primary-color: #008080; /* الأخضر الداكن (Teal) */
            --primary-darker: #006666; /* لون أغمق للتحويم */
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
            padding-bottom: 90px; 
            margin: 0;
        }

        .page-bg {
            position: fixed; 
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-image: url('assets/img/tb2.png'); 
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
            background: linear-gradient(
                to top, 
                rgba(255, 255, 255, 0) 0%, 
                rgba(0, 0, 0, 0.4) 50%,    
                rgba(0, 0, 0, 0.7) 100%   
            ); 
        }
        
        /* 🚀 تنسيق رأس الصفحة (Header) */
        .header { 
            background: rgba(255, 255, 255, 0.95); 
            padding: 25px 20px;
            border-radius: 0 0 15px 15px; 
            margin-bottom: 30px;
            box-shadow: var(--shadow-subtle); 
            position: sticky; 
            top: 0;
            z-index: 10;
        }
        .brand img { width: 50px; height: 50px; border-radius: 50%; }
        .brand h1 { margin: 0; font-size: 1.6rem; font-weight: 700; color: var(--primary-color); }
        .small.text-muted { font-size: 0.85rem; color: var(--text-light) !important; }

        /* 🔍 شريط البحث والأزرار */
        .searchbar { margin-top: 20px; }
        .searchbar input { 
            flex: 1; 
            padding: 0.8rem 1rem;
            border-radius: 8px;
            border: 1px solid #ddd;
        }

        /* ⚙️ تنسيق الأزرار */
        .btn {
            font-weight: 600;
            padding: 0.5rem 1rem;
            border-radius: 8px; 
            transition: all 0.3s ease-in-out;
            white-space: nowrap; 
        }
        
        /* الأزرار الأساسية (Solid Primary) */
        .btn-primary { 
            background-color: var(--primary-color); 
            border-color: var(--primary-color);
            color: #fff;
            box-shadow: 0 2px 5px rgba(0, 128, 128, 0.2);
        }
        .btn-primary:hover { 
            background-color: var(--primary-darker); 
            border-color: var(--primary-darker); 
            transform: translateY(-1px);
            box-shadow: 0 4px 8px rgba(0, 128, 128, 0.4);
        }

        /* الأزرار الشفافة (Outline) */
        .btn-outline-primary {
            color: var(--primary-color);
            border-color: var(--primary-color);
            background-color: transparent;
            box-shadow: none;
        }
        .btn-outline-primary:hover {
            background-color: var(--primary-color);
            color: #fff;
            transform: translateY(-1px);
        }

        /* استثناء: زر تسجيل الخروج */
        .btn-danger {
            background-color: #dc3545;
            border-color: #dc3545;
        }
        .btn-danger:hover {
            background-color: #c82333;
            border-color: #c82333;
        }

        /* 📦 تنسيق بطاقات العناصر */
        .grid { 
            display: grid; 
            grid-template-columns: repeat(auto-fill, minmax(280px, 1fr)); 
            gap: 25px; 
            padding-top: 10px;
        }
        .card-item { 
            background: #fff; 
            border-radius: 12px; 
            padding: 20px;
            transition: 0.3s; 
            box-shadow: 0 5px 20px rgba(0,0,0,0.1); 
            border: 1px solid #eee;
            position: relative; 
            overflow: hidden; 
        }
        .card-item:hover { 
            transform: translateY(-5px); 
            box-shadow: 0 10px 30px rgba(0,0,0,0.15); 
        }
        .image-thumb { 
            width: 100%; 
            height: 180px; 
            object-fit: cover; 
            border-radius: 8px; 
            margin-bottom: 15px; 
            border: 1px solid #f0f0f0;
        }
        .title { 
            font-weight: 700; 
            font-size: 1.2rem; 
            color: var(--primary-color);
        }
        .loc { color: var(--text-light); margin-bottom: 10px; font-size: 0.9rem; }
        .card-item p { font-size: 0.95rem; color: var(--text-dark); margin-bottom: 15px; line-height: 1.6; }
        
        /* 🏷️ شارات الحالة (Badges) */
        .badge { 
            font-size: 0.8rem; 
            padding: 0.4em 0.8em; 
            border-radius: 50px;
            font-weight: 400;
        }

        /* 💬 التعليقات */
        .divider { height: 1px; background: #ddd; margin: 15px 0; }
        h6 { color: var(--primary-color); font-weight: 700; margin-bottom: 10px; }
        .comment-box { 
            background: var(--secondary-color); 
            padding: 10px; 
            border-radius: 8px; 
            border-left: 3px solid var(--primary-color); 
            font-size: 0.9rem; 
        }
        .comment-box small { font-size: 0.75rem; }

        /* 🦶 التذييل (Footer) */
        .footer { 
            text-align: center; 
            padding: 20px; 
            color: var(--text-light); 
            position: absolute; 
            bottom: 0; 
            width: 100%; 
            background: rgba(255, 255, 255, 0.95); 
            border-top: 1px solid #eee;
        }
    </style>
</head>
<body>

    <div class="page-bg"></div>

    <div class="header container">
        <div class="d-flex align-items-center gap-3 brand">
            <img src="assets/img/tb.jpg" alt="logo">
            <div>
                <h1>نظام المفقودات والمعثورات - جامعة تبوك</h1>
                <div class="small text-muted">اشترك بالإبلاغ أو ابحث عن ملكيتك</div>
            </div>
        </div>

        <div class="searchbar d-flex gap-2 mt-3">
            <form method="get" class="d-flex gap-2 w-100">
                <input name="q" class="form-control" placeholder="ابحث عن عنصر أو مكان..." value="<?=htmlspecialchars($search)?>">
                <button type="submit" class="btn btn-primary">بحث</button>
            </form>

            <a href="pages/add_item.php" class="btn btn-outline-primary"> أضف بلاغ</a>
            
            <?php if(isset($_SESSION['user_id'])): ?>
                <a href="admin/admin.php" class="btn btn-outline-primary"> لوحة الأدمن</a>
                <a href="pages/logout.php" class="btn btn-danger"> تسجيل خروج</a>
            <?php else: ?>
                <a href="pages/login.php" class="btn btn-primary"> تسجيل دخول</a>
            <?php endif; ?>

        </div>
    </div>

    <div class="container grid">
        <?php 
        // الشرط المُعدَّل: يظهر التنبيه فقط إذا تم إجراء بحث ($search) ولم يتم العثور على نتائج (!items)
        if($search && !$items): 
        ?>
            <div class="alert alert-warning w-100 p-4 shadow-sm" role="alert" style="grid-column: 1 / -1;">
                <h4 class="alert-heading">لا توجد نتائج مطابقة لبحثك "<?=htmlspecialchars($search)?>"!</h4>
                <p>عذراً، لم يتم العثور على عناصر مطابقة لكلمة البحث المدخلة في الوقت الحالي. حاول بكلمات بحث أخرى.</p>
            </div>
        <?php endif; ?>

        <?php foreach($items as $it): 
            // تأكد من المسار الصحيح للصور
            $imgPath = !empty($it['image']) ? $it['image'] : 'assets/img/tb2.png';
        ?>
            <div class="card-item">
                <img src="<?=htmlspecialchars($imgPath)?>" class="image-thumb" alt="<?=htmlspecialchars($it['title'])?>">

                <div>
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <h5 class="title"><?=htmlspecialchars($it['title'])?></h5>
                        <?php if($it['status']=='lost'): ?>
                            <span class="badge bg-danger">🔴 مفقود</span>
                        <?php elseif($it['status']=='found'): ?>
                            <span class="badge bg-success">🟢 معثور عليه</span>
                        <?php elseif($it['status']=='returned'): ?>
                            <span class="badge bg-secondary">☑️ تم تسليمه</span>
                        <?php endif; ?>
                    </div>

                    <div class="small loc mb-3">
                        <small>📍 الموقع:</small> <?=htmlspecialchars($it['location'])?>
                    </div>
                    
                    <p><?=htmlspecialchars(mb_substr($it['description'],0,100)).'...'?></p>

                    <div class="divider"></div>

                    <div class="d-flex gap-2 mt-3">
                        <?php if($it['status']=='lost' || $it['status']=='found'): ?>
                            <a href="admin/claim.php?item_id=<?=$it['id']?>" class="btn btn-primary btn-sm flex-grow-1">
                                <?= $it['status']=='lost' ? 'أدعي ملكيتي' : 'تواصل للمطالبة' ?>
                            </a>
                        <?php endif; ?>
                    </div>

                    <div class="divider"></div>
                    <h6>💬 التعليقات :</h6>

                    <?php
                        $item_id = $it['id'];
                        $safe_item_id = mysqli_real_escape_string($conn, $item_id); 
                        $cQuery = "SELECT c.comment, c.created_at, u.name 
                                     FROM comments c 
                                     JOIN users u ON c.user_id = u.id
                                     WHERE c.item_id = {$safe_item_id}
                                     ORDER BY c.created_at DESC LIMIT 2"; 
                        $cRes = mysqli_query($conn, $cQuery);
                    ?>
                    
                    <?php if(mysqli_num_rows($cRes) == 0): ?>
                        <div class="text-muted small mb-2">كن أول من يعلّق.</div>
                    <?php endif; ?>

                    <?php while($c = mysqli_fetch_assoc($cRes)): ?>
                        <div class="comment-box mb-2">
                            <strong><?=htmlspecialchars($c['name'])?>:</strong><br>
                            <?=htmlspecialchars($c['comment'])?><br>
                            <small class="text-muted d-block mt-1"><?= $c['created_at'] ?></small>
                        </div>
                    <?php endwhile; ?>
                    <?php mysqli_free_result($cRes); // تحرير النتيجة لتعليقات العنصر الحالي ?>

                    <?php if(isset($_SESSION['user_id'])): ?>
                        <form action="pages/add_comment.php" method="POST" class="mt-2">
                            <input type="hidden" name="item_id" value="<?=$it['id']?>">
                            <textarea name="comment" class="form-control mb-2" placeholder="اكتب تعليقك..." required rows="2"></textarea>
                            <button class="btn btn-primary btn-sm">إضافة تعليق</button>
                        </form>
                    <?php else: ?>
                        <div class="text-muted small mt-2 p-2 rounded" style="background: #fcfcfc;">
                            سجّل الدخول لإضافة تعليق.
                        </div>
                    <?php endif; ?>

                </div>
            </div>
        <?php endforeach; ?>
        <?php mysqli_free_result($result); // تحرير النتيجة الرئيسية ?>
        
        <?php 
        // أغلق الاتصال بقاعدة البيانات في نهاية الصفحة
        if (isset($conn)) {
             mysqli_close($conn); 
        }
        ?>
    </div>

    <div class="footer container-fluid">
        &copy; <?=date('Y')?> جامعة تبوك | نظام المفقودات والمعثورات. 
    </div>

</body>
</html>