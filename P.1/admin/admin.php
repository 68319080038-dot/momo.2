<?php
session_start();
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
    die("ไม่พบไฟล์ connected db.php");
}

$sql = "SELECT * FROM users ORDER BY id DESC";
$result = mysqli_query($conn, $sql);
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <title>Admin Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Kanit:wght@300;400;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <style>
        body { font-family: 'Kanit', sans-serif; background-color: #f8f9fa; }
        .sidebar { min-height: 100vh; background-color: #343a40; color: white; }
        .nav-link { color: rgba(255,255,255,0.8); }
        .nav-link:hover { color: white; }
        .nav-link.active { background-color: #0d6efd; color: white; }
    </style>
</head>
<body>
    <div class="d-flex">
        <div class="sidebar p-3 d-flex flex-column flex-shrink-0" style="width: 250px;">
            <h4 class="text-center text-warning fw-bold mb-4">Suki Teenoi Admin</h4>
            <ul class="nav nav-pills flex-column mb-auto">
                <li class="nav-item">
                    <a href="admin.php" class="nav-link active">จัดการสมาชิก</a>
                </li>
                <li>
                    <a href="admin_register.php" class="nav-link">เพิ่มผู้ดูแลระบบ</a>
                </li>
                <li>
                    <a href="../order/kitchen.php" target="_blank" class="nav-link text-warning">
                        <i class="bi bi-fire"></i> จอฝั่งครัว (Kitchen)
                    </a>
                </li>
                <li>
                    <a href="../users/index.php" target="_blank" class="nav-link">ดูหน้าเว็บหลัก</a>
                </li>
            </ul>
            <hr>
            <div class="dropdown">
                <a href="#" class="d-flex align-items-center text-white text-decoration-none dropdown-toggle" data-bs-toggle="dropdown">
                    <strong><?php echo $_SESSION['admin_user']; ?></strong>
                </a>
                <ul class="dropdown-menu dropdown-menu-dark text-small shadow">
                    <li><a class="dropdown-item" href="logout.php">ออกจากระบบ</a></li>
                </ul>
            </div>
        </div>

        <div class="container-fluid p-4">
            <h2 class="mb-4">รายชื่อสมาชิกในระบบ</h2>
            <div class="card shadow-sm border-0">
                <div class="card-body">
                    <table class="table table-hover align-middle">
                        <thead class="table-dark">
                            <tr>
                                <th>#</th>
                                <th>ชื่อ-นามสกุล</th>
                                <th>เบอร์โทรศัพท์</th>
                                <th>วันที่สมัคร</th>
                                <th class="text-center">จัดการ</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (mysqli_num_rows($result) > 0): ?>
                                <?php while($row = mysqli_fetch_assoc($result)): ?>
                                <tr>
                                    <td><?php echo $row['id']; ?></td>
                                    <td><?php echo $row['fullname']; ?></td>
                                    <td><?php echo $row['phone']; ?></td>
                                    <td><?php echo $row['created_at']; ?></td>
                                    <td class="text-center">
                                        <?php if ($row['status'] == 1): ?>
                                            <a href="update_status.php?id=<?php echo $row['id']; ?>&set=0" 
                                               class="btn btn-warning btn-sm fw-bold" 
                                               onclick="return confirm('เตะสมาชิกท่านนี้ออก? (เขาจะถูกดีดออกจากหน้าสั่งอาหารทันที)')">
                                               <i class="bi bi-door-closed"></i> เตะออก
                                            </a>
                                        <?php else: ?>
                                            <a href="update_status.php?id=<?php echo $row['id']; ?>&set=1" 
                                               class="btn btn-success btn-sm fw-bold">
                                               <i class="bi bi-check-circle"></i> ปลดบล็อก
                                            </a>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                                <?php endwhile; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="5" class="text-center">ยังไม่มีข้อมูลสมาชิก</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>