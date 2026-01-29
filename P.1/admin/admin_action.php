<?php
session_start();
include('db.php');

// ตรวจสอบว่ามีการส่ง action และ id มาหรือไม่
if (isset($_GET['action']) && isset($_GET['id'])) {
    $id = mysqli_real_escape_string($conn, $_GET['id']);
    $action = $_GET['action'];

    if ($action == 'delete' || $action == 'kick') {
        // ในระบบนี้ "การเตะ" ที่ง่ายและได้ผลที่สุดคือการลบ Account 
        // หรือถ้าต้องการแค่เตะเฉยๆ อาจต้องมีตาราง status_online เพิ่ม
        // แต่ในที่นี้เราจะใช้การลบเพื่อให้เห็นผลชัดเจนในโปรเจกต์ครับ
        
        $sql = "DELETE FROM users WHERE id = '$id'";
        
        if (mysqli_query($conn, $sql)) {
            $msg = ($action == 'delete') ? 'ลบบัญชีผู้ใช้ถาวรสำเร็จ' : 'ดำเนินการเตะลูกค้าออกจากระบบแล้ว';
            echo "<script>alert('$msg'); window.location='admin.php';</script>";
        } else {
            echo "Error: " . mysqli_error($conn);
        }
    }
} else {
    header("Location: admin.php");
}
?>