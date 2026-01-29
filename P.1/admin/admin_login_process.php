<?php
session_start();

// 1. เชื่อมต่อฐานข้อมูล
if (file_exists('../users/db.php')) {
    include('../users/db.php');
} elseif (file_exists('../db.php')) {
    include('../db.php');
} else {
    die("Error: ไม่พบไฟล์ db.php (ตรวจสอบโฟลเดอร์ users หรือ root)");
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // 2. รับค่าจากฟอร์มและป้องกัน SQL Injection
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = $_POST['password'];

    // 3. ค้นหาแอดมินในระบบ
    $sql = "SELECT * FROM admins WHERE username = '$username' LIMIT 1";
    $result = mysqli_query($conn, $sql);

    if (!$result) {
        echo "Error: " . mysqli_error($conn);
        exit();
    }

    if (mysqli_num_rows($result) > 0) {
        $row = mysqli_fetch_assoc($result);
        
        // ลองเช็คค่าที่ดึงมาได้
        if (password_verify($password, $row['password'])) {
            $_SESSION['admin_logged_in'] = true;
            $_SESSION['admin_user'] = $row['admin_name'];
            header("Location: admin.php"); 
            exit();
        } else {
            // ถ้าผิด ให้แสดงค่าที่ระบบได้รับ (สำหรับทดสอบ)
            echo "<script>alert('รหัสผ่านผิด'); window.location='admin_login.php';</script>";
        }
    } else {
        echo "<script>alert('ไม่พบ Username: $username ในระบบ (หรือตาราง admins หลุดหาย)'); window.location='admin_login.php';</script>";
    }
}
?>