<?php
session_start();
include('db.php');

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $phone = mysqli_real_escape_string($conn, $_POST['phone']);
    $password = $_POST['password'];

    $sql = "SELECT * FROM users WHERE phone = '$phone'";
    $result = mysqli_query($conn, $sql);

    if (mysqli_num_rows($result) > 0) {
        $row = mysqli_fetch_assoc($result);
        // ตรวจสอบรหัสผ่าน
        if (password_verify($password, $row['password'])) {
            $_SESSION['user_id'] = $row['id'];
            $_SESSION['fullname'] = $row['fullname'];
            echo "<script>alert('เข้าสู่ระบบสำเร็จ! ยินดีต้อนรับคุณ " . $row['fullname'] . "'); window.location='order.php';</script>";
        } else {
            echo "<script>alert('รหัสผ่านไม่ถูกต้อง'); window.location='index.php';</script>";
        }
    } else {
        echo "<script>alert('ไม่พบเบอร์โทรศัพท์นี้ในระบบ'); window.location='index.php';</script>";
    }
}
?>