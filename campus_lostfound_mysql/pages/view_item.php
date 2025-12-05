<?php
include '../inc/db.php';

$id = $_GET['id'] ?? null;
if(!$id){
    header("Location: ../index.php");
    exit;
}

$stmt = mysqli_prepare($conn, "SELECT * FROM items WHERE id=?");
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$it = mysqli_fetch_assoc($result);
mysqli_stmt_close($stmt);

if(!$it){
    header("Location: ../index.php");
    exit;
}
?>
<!doctype html>
<html lang="ar" dir="rtl">
<head>
  <meta charset="utf-8">
  <title>تفاصيل العنصر</title>
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <link href="../assets/css/style.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container" style="max-width:900px; margin-top:24px;">
  <div class="card-item p-3">
    <img src="../<?=htmlspecialchars($it['image'] ?: 'assets/img/tb2.png')?>" class="image-thumb" alt="<?=htmlspecialchars($it['title'])?>">
    <h3 class="mt-3"><?=htmlspecialchars($it['title'])?></h3>
    <div class="small loc"><?=htmlspecialchars($it['location'])?></div>
    <p class="mt-2"><?=nl2br(htmlspecialchars($it['description']))?></p>
    <div class="d-flex gap-2">
      <a href="../index.php" class="btn btn-outline-light">عودة</a>
      <?php if($it['status']=='lost'): ?>
        <a href="claim.php?item_id=<?=$it['id']?>" class="btn btn-primary">أدعي ملكيتي</a>
      <?php elseif($it['status']=='found'): ?>
        <a href="claim.php?item_id=<?=$it['id']?>" class="btn btn-success">تواصل للمطالبة</a>
      <?php endif; ?>
    </div>
  </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
