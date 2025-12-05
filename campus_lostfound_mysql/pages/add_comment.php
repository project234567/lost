<?php
session_start();
include '../inc/db.php';

if(!isset($_SESSION['user_id'])){
    header("Location: ../pages/login.php");
    exit;
}

if($_SERVER['REQUEST_METHOD'] === 'POST'){
    $item_id = intval($_POST['item_id']);
    $user_id = $_SESSION['user_id'];
    $comment = mysqli_real_escape_string($conn, $_POST['comment']);

    $query = "INSERT INTO comments (item_id, user_id, comment) VALUES ($item_id, $user_id, '$comment')";
    mysqli_query($conn, $query);
}

header("Location: ../index.php");
exit;
?>
