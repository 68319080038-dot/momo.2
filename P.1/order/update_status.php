<?php
include('../users/db.php');
$id = $_GET['id'];
$status = $_GET['status'];

$sql = "UPDATE orders SET status = '$status' WHERE order_id = '$id'";
mysqli_query($conn, $sql);

header("Location: kitchen.php");
exit();
?>