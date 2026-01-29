<?php
session_start();
session_destroy();
echo "<script>alert('ออกจากระบบเรียบร้อย'); window.location='admin_login.php';</script>";
?>
