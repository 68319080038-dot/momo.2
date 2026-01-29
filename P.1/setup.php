<?php
// ตั้งค่าการเชื่อมต่อ (ไม่ระบุชื่อฐานข้อมูล)
$host = "localhost";
$user = "root";
$pass = "";

$conn = mysqli_connect($host, $user, $pass);

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

// 1. สร้าง Database 'momo'
$sql = "CREATE DATABASE IF NOT EXISTS momo DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci";
if (mysqli_query($conn, $sql)) {
    echo "Database 'momo' created successfully.<br>";
} else {
    echo "Error creating database: " . mysqli_error($conn) . "<br>";
}

// เลือกฐานข้อมูล
mysqli_select_db($conn, "momo");

// 2. สร้างตาราง 'users'
$sql_users = "CREATE TABLE IF NOT EXISTS users (
    id int(11) NOT NULL AUTO_INCREMENT,
    fullname varchar(100) NOT NULL,
    phone varchar(20) NOT NULL,
    password varchar(255) NOT NULL,
    created_at timestamp NOT NULL DEFAULT current_timestamp(),
    PRIMARY KEY (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci";

if (mysqli_query($conn, $sql_users)) {
    echo "Table 'users' created successfully.<br>";
} else {
    echo "Error creating table users: " . mysqli_error($conn) . "<br>";
}

// 3. สร้างตาราง 'admins'
$sql_admins = "CREATE TABLE IF NOT EXISTS admins (
    id int(11) NOT NULL AUTO_INCREMENT,
    username varchar(50) NOT NULL,
    password varchar(255) NOT NULL,
    admin_name varchar(100) NOT NULL,
    created_at timestamp NOT NULL DEFAULT current_timestamp(),
    PRIMARY KEY (id),
    UNIQUE KEY username (username)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci";

if (mysqli_query($conn, $sql_admins)) {
    echo "Table 'admins' created successfully.<br>";
} else {
    echo "Error creating table admins: " . mysqli_error($conn) . "<br>";
}

// 4. เพิ่ม Admin เริ่มต้น (admin / admin123)
$admin_user = "admin";
$admin_pass = password_hash("admin123", PASSWORD_DEFAULT);
$admin_name = "Super Admin";

$check_admin = mysqli_query($conn, "SELECT * FROM admins WHERE username = '$admin_user'");
if (mysqli_num_rows($check_admin) == 0) {
    $sql_insert_admin = "INSERT INTO admins (username, password, admin_name) VALUES ('$admin_user', '$admin_pass', '$admin_name')";
    if (mysqli_query($conn, $sql_insert_admin)) {
        echo "Default admin created (User: admin / Pass: admin123)<br>";
    } else {
        echo "Error inserting admin: " . mysqli_error($conn) . "<br>";
    }
} else {
    echo "Admin 'admin' already exists.<br>";
}

echo "<hr>";
echo "<h3>System Setup Completed!</h3>";
echo "<a href='users/index.php'>Go to User Login</a> | <a href='admin/admin_login.php'>Go to Admin Login</a>";
?>
