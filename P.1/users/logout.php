<?php
session_start();
session_destroy(); // ทำลาย Session ทั้งหมดใน Server
header("Location: index.php"); // ส่งกลับหน้า Login
exit();
?>