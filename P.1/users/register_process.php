<?php
include('db.php');

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $fullname = mysqli_real_escape_string($conn, $_POST['fullname']);
    $phone = mysqli_real_escape_string($conn, $_POST['phone']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT); // เข้ารหัสลับ

    // ตรวจสอบว่ามีเบอร์นี้อยู่แล้วหรือไม่
    $check_query = "SELECT * FROM users WHERE phone = '$phone'";
    $check_result = mysqli_query($conn, $check_query);
    if (mysqli_num_rows($check_result) > 0) {
       echo "<script>alert('เบอร์โทรศัพท์นี้มีผู้ใช้งานแล้ว'); window.location='index.php';</script>"; 
    } else {
        $sql = "INSERT INTO users (fullname, phone, password) VALUES ('$fullname', '$phone', '$password')";

        if (mysqli_query($conn, $sql)) {
            echo "<script>alert('สมัครสมาชิกสำเร็จ!'); window.location='index.php';</script>";
        } else {
            echo "Error: " . $sql . "<br>" . mysqli_error($conn);
        }
    }
}
?>