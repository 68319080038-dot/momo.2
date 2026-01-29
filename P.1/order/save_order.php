<?php
session_start();
include('../users/db.php');

$data = json_decode(file_get_contents('php://input'), true);
$user_id = $_SESSION['user_id'];
$fullname = $_SESSION['fullname'];

if (!empty($data)) {
    foreach ($data as $item) {
        $name = mysqli_real_escape_string($conn, $item['name']);
        $qty = (int)$item['qty'];
        $sql = "INSERT INTO orders (user_id, fullname, menu_name, qty) VALUES ('$user_id', '$fullname', '$name', '$qty')";
        mysqli_query($conn, $sql);
    }
    echo "success";
}
?>