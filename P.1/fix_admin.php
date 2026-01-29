<?php
// fix_admin.php
// ไฟล์นี้จะลบแอดมินเก่า (ถ้ามี) แล้วสร้างใหม่ทันที

$host = "localhost";
$user = "root";
$pass = "";
$dbname = "momo";

$conn = mysqli_connect($host, $user, $pass, $dbname);
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

// 1. ตรวจสอบตาราง admins
$sql = "CREATE TABLE IF NOT EXISTS admins (
    id int(11) NOT NULL AUTO_INCREMENT,
    username varchar(50) NOT NULL,
    password varchar(255) NOT NULL,
    admin_name varchar(100) NOT NULL,
    created_at timestamp NOT NULL DEFAULT current_timestamp(),
    PRIMARY KEY (id),
    UNIQUE KEY username (username)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci";

if (!mysqli_query($conn, $sql)) {
    die("Error creating table: " . mysqli_error($conn));
}

// 2. ลบ User 'admin' เก่าออกให้หมด
mysqli_query($conn, "DELETE FROM admins WHERE username = 'admin'");

// 3. สร้างใหม่
$pass_hash = password_hash("admin123", PASSWORD_DEFAULT);
$sql_insert = "INSERT INTO admins (username, password, admin_name) VALUES ('admin', '$pass_hash', 'Super Admin')";

if (mysqli_query($conn, $sql_insert)) {
    echo "<h1>✅ Success!</h1>";
    echo "<p>Reset Admin account successfully.</p>";
    echo "<hr>";
    echo "User: <b>admin</b><br>";
    echo "Pass: <b>admin123</b><br>";
    echo "<br><a href='admin/admin_login.php'>Go to Login</a>";
} else {
    echo "Error inserting admin: " . mysqli_error($conn);
}
?>
