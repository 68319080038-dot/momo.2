<?php
session_start();
if (!isset($_SESSION['admin_logged_in'])) { 
    header("Location: admin_login.php"); 
    exit(); 
}

// แก้ไขส่วนการเชื่อมต่อฐานข้อมูลให้รองรับโครงสร้างโฟลเดอร์ของคุณ
if (file_exists('../db.php')) {
    include('../db.php');
} elseif (file_exists('../users/db.php')) {
    include('../users/db.php'); // ชี้ไปที่ users/db.php ตามโครงสร้างในภาพของคุณ
} else {
    die("ไม่พบไฟล์ connected db.php");
}

if (isset($_GET['id']) && isset($_GET['set'])) {
    // เมื่อ include สำเร็จแล้ว $conn จะไม่เป็น null อีกต่อไป
    $id = mysqli_real_escape_string($conn, $_GET['id']);
    $status = mysqli_real_escape_string($conn, $_GET['set']);
    
    $sql = "UPDATE users SET status = '$status' WHERE id = '$id'";
    if (mysqli_query($conn, $sql)) {
        echo "<script>alert('ดำเนินการเรียบร้อย'); window.location='admin.php';</script>";
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>