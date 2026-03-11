<?php
session_start();
include 'db.php';

if (isset($_SESSION['user_id']) && isset($_GET['id'])) {
    $user_id = $_SESSION['user_id'];
    $product_id = mysqli_real_escape_string($conn, $_GET['id']);
    
    $query = "DELETE FROM cart WHERE user_id = '$user_id' AND product_id = '$product_id' LIMIT 1";
    mysqli_query($conn, $query);
}

header("Location: cart.php");
exit();