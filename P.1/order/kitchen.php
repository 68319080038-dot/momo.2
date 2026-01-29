<?php
include('../users/db.php');
// ดึงออเดอร์ที่ยังไม่เสร็จ (pending และ cooking)
$sql = "SELECT * FROM orders WHERE status != 'served' ORDER BY order_id ASC";
$result = mysqli_query($conn, $sql);
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <title>ห้องครัว - MOMO KITCHEN</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #000; color: #fff; font-family: 'Kanit', sans-serif; }
        .order-card { background-color: #1a1a1a; border-left: 5px solid #FFD700; margin-bottom: 10px; }
        .status-pending { color: #ffc107; } /* สีเหลือง */
        .status-cooking { color: #0dcaf0; } /* สีฟ้า */
    </style>
    <meta http-equiv="refresh" content="10">
</head>
<body>
    <nav class="navbar bg-danger border-bottom border-warning p-3 mb-4">
        <h3 class="text-white fw-bold mb-0 mx-auto">👨‍🍳 รายการสั่งอาหาร (ห้องครัว)</h3>
    </nav>

    <div class="container">
        <div class="row">
            <?php while($row = mysqli_fetch_assoc($result)) { ?>
            <div class="col-md-4">
                <div class="card order-card p-3">
                    <div class="d-flex justify-content-between">
                        <span class="text-white-50 small">#<?php echo $row['order_id']; ?></span>
                        <span class="fw-bold <?php echo 'status-'.$row['status']; ?>">
                            <?php echo strtoupper($row['status']); ?>
                        </span>
                    </div>
                    <h4 class="text-warning mt-2"><?php echo $row['menu_name']; ?></h4>
                    <h2 class="text-white">จำนวน: <?php echo $row['qty']; ?></h2>
                    <hr class="border-secondary">
                    <p class="mb-2">ลูกค้า: <span class="text-info"><?php echo $row['fullname']; ?></span></p>
                    
                    <div class="d-grid gap-2">
                        <?php if($row['status'] == 'pending') { ?>
                            <a href="update_status.php?id=<?php echo $row['order_id']; ?>&status=cooking" class="btn btn-info fw-bold">เริ่มทำอาหาร</a>
                        <?php } else { ?>
                            <a href="update_status.php?id=<?php echo $row['order_id']; ?>&status=served" class="btn btn-success fw-bold">ทำเสร็จแล้ว (เสิร์ฟ)</a>
                        <?php } ?>
                    </div>
                </div>
            </div>
            <?php } ?>
        </div>
    </div>
</body>
</html>