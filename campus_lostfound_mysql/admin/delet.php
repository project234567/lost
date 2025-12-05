<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "lostfound_db";

$conn = mysqli_connect($servername, $username, $password, $dbname);
if(!$conn){ die("خطأ بالاتصال: ".mysqli_connect_error()); }

if($_SERVER['REQUEST_METHOD']=='POST' && isset($_POST['id'])){
    $id = intval($_POST['id']);
    $sql = "DELETE FROM items WHERE id=$id";
    if(mysqli_query($conn,$sql)){
        header("Location: admin.php");
        exit;
    } else {
        echo "خطأ بالحذف: ".mysqli_error($conn);
    }
} else {
    echo "لم يتم تحديد العنصر.";
}

mysqli_close($conn);
?>
