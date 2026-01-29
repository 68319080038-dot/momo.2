<?php
session_start();
// ล็อกให้เฉพาะแอดมินที่ล็อกอินแล้วเท่านั้นถึงจะเข้าหน้านี้ได้
if (!isset($_SESSION['admin_logged_in'])) {
    header("Location: admin_login.php");
    exit();
}
// เชื่อมต่อฐานข้อมูล
if (file_exists('../db.php')) {
    include('../db.php');
} elseif (file_exists('../users/db.php')) {
    include('../users/db.php');
} else {
    die("Error: ไม่พบไฟล์ db.php");
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $user = mysqli_real_escape_string($conn, $_POST['username']);
    $name = mysqli_real_escape_string($conn, $_POST['admin_name']);
    $pass = password_hash($_POST['password'], PASSWORD_DEFAULT); // เข้ารหัสผ่าน

    $sql = "INSERT INTO admins (username, password, admin_name) VALUES ('$user', '$pass', '$name')";
    
    if (mysqli_query($conn, $sql)) {
        echo "<script>alert('เพิ่มแอดมินใหม่สำเร็จ!'); window.location='admin.php';</script>";
    } else {
        echo "<script>alert('เกิดข้อผิดพลาด: ชื่อผู้ใช้อาจซ้ำกัน');</script>";
    }
}
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <title>เพิ่มผู้ดูแลระบบ - Suki Teenoi</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #121212; color: white; font-family: 'Kanit', sans-serif; }
        .card { background-color: #1a1a1a; border: 1px solid #333; color: white; }
        .form-control { background-color: #2b2b2b; border: 1px solid #444; color: white; }
    </style>
</head>
<body>
    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-5">
                <div class="card p-4 shadow">
                    <h3 class="text-center text-warning mb-4">เพิ่มแอดมินใหม่</h3>
                    <form method="POST">
                        <div class="mb-3">
                            <label>ชื่อผู้ใช้งาน (Username)</label>
                            <input type="text" name="username" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label>ชื่อ-นามสกุล แอดมิน</label>
                            <input type="text" name="admin_name" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label>รหัสผ่าน (Password)</label>
                            <input type="password" name="password" class="form-control" required>
                        </div>
                        <button type="submit" class="btn btn-warning w-100">บันทึกข้อมูลแอดมิน</button>
                        <a href="admin.php" class="btn btn-outline-light w-100 mt-2">ยกเลิก</a>
                    </form>
                </div>
            </div>
        </div>
    </div>
</body>
</html>