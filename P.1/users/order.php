<?php
session_start();
include('db.php'); 

if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit();
}

$uid = $_SESSION['user_id'];
// แก้ Query ให้เช็คทั้ง ID และ Status ว่าต้องเป็น 1 (ปกติ) เท่านั้น
$check = mysqli_query($conn, "SELECT id FROM users WHERE id = '$uid' AND status = 1");

if (mysqli_num_rows($check) == 0) {
    session_destroy(); // ล้าง Session ทั้งหมด
    echo "<script>alert('บัญชีของคุณถูกระงับการใช้งานหรือถูกเตะโดยแอดมิน'); window.location='index.php';</script>";
    exit();
}
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Suki Teenoi - Order</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Kanit:wght@300;400;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <style>
        body { font-family: 'Kanit', sans-serif; background-color: #000; color: #fff; }
        .card { background-color: #1a1a1a; border: 1px solid #333; transition: 0.3s; }
        .card:hover { border-color: #FFD700; }
        /* เพิ่มเติมจากเดิม */
.card-img-top {
    height: 180px; /* กำหนดความสูงคงที่ตามต้องการ */
    object-fit: cover; /* บังคับให้รูปภาพเต็มกรอบโดยสัดส่วนไม่เพี้ยน */
    background-color: #333; /* สีสำรองกรณีรูปโหลดไม่ได้ */
}

/* ปรับแต่งการ์ดเพิ่มเติมเพื่อความสวยงาม */
.card {
    height: 100%;
    display: flex;
    flex-direction: column;
}

.card-body {
    flex-grow: 1; /* ดันให้ปุ่มอยู่ด้านล่างสุดเสมอกัน */
    display: flex;
    flex-direction: column;
    justify-content: space-between;
}
    </style>
</head>
<body class="text-white">

    <nav class="navbar navbar-dark bg-danger border-bottom border-4 border-warning sticky-top shadow">
        <div class="container">
            <a class="navbar-brand fw-bold fs-3 text-white" href="#">SUKI TEENOI</a>
            <div class="text-end">
                <div id="timer-display" class="fw-bold text-white fs-5">00:00</div>
                <small class="text-white">คุณ: <?php echo $_SESSION['fullname']; ?></small>
            </div>
        </div>
    </nav>

    <div class="container my-4">
        <div class="text-center mb-5">
            <h2 class="fw-bold text-white">เมนูบุฟเฟต์ <span class="text-warning">สั่งได้ไม่อั้น</span></h2>
        </div>

        <div class="row g-3">
            <?php
            // รายการอาหาร (ดึงจากอาเรย์เพื่อความเร็วในการแสดงผล)
            // รายการอาหาร (เพิ่มเป็น 20+ เมนู)
            $menus = [
                // หมวดเนื้อสัตว์
                ['name' => 'เนื้อวากิวสไลด์', 'img' => 'images/001.jpg'], // AI Gen (Black Tray)
                ['name' => 'เนื้อออสเตรเลีย', 'img' => 'images/beef_shabu.png'], // Re-use beef (Close enough)
                ['name' => 'หมูสันคอ', 'img' => 'images/002.jpg'], // Unsplash Pork Neck
                ['name' => 'หมูสามชั้น', 'img' => 'images/003.jpg'], // Unsplash Belly
                ['name' => 'เบคอนรมควัน', 'img' => 'images/004.jpg'], // Re-use belly for bacon
                ['name' => 'ไก่ไม้ไผ่', 'img' => 'images/005.jpg'], // Unsplash Chicken
                ['name' => 'ตับหมู', 'img' => 'images/006.jpg'], // Unsplash Liver (Raw meat look)
                
                // หมวดซีฟู้ด
                ['name' => 'กุ้งสด', 'img' => 'images/007.jpg'], // Unsplash Shrimp
                ['name' => 'ปลาหมึกกล้วย', 'img' => 'images/008.jpg'], // Unsplash Squid
                ['name' => 'ปลาดอลลี่', 'img' => 'images/009.jpg'], // Unsplash Fish
                ['name' => 'แมงกะพรุน', 'img' => 'images/010.jpg'], // Re-use squid (close look)
                ['name' => 'หอยแมลงภู่', 'img' => 'images/011.jpg'], // Unsplash Mussels
                
                // หมวดลูกชิ้น & ของอื่นๆ
                ['name' => 'ลูกชิ้นปลาเยาวราช', 'img' => 'images/012.jpg'],
                ['name' => 'ลูกชิ้นกุ้ง', 'img' => 'images/013.jpg'],
                ['name' => 'เต้าหู้ชีส', 'img' => 'images/014.jpg'], // Unsplash Tofu
                ['name' => 'เกี๊ยวกุ้ง', 'img' => 'images/015.jpg'], // Unsplash Wonton
                ['name' => 'ชีส (ถ้วย)', 'img' => 'images/016.jpg'], // Unsplash Cheese
                
                // หมวดผัก
                ['name' => 'ผักกาดขาว', 'img' => 'images/017.jpg'],
                ['name' => 'ผักบุ้ง', 'img' => 'images/018.jpg'], // Unsplash Morning Glory
                ['name' => 'เห็ดเข็มทอง', 'img' => 'images/019.jpg'], // Unsplash Enoki
                ['name' => 'สาหร่ายวากาเมะ', 'img' => 'images/020.jpg'],
                ['name' => 'ข้าวโพดหวาน', 'img' => 'images/021.jpg'], // Unsplash Corn
                
                // หมวดเส้น & ไข่
                ['name' => 'ไข่ไก่สด', 'img' => 'images/022.jpg'], // Unsplash Raw Egg
                ['name' => 'บะหมี่หยก', 'img' => 'images/023.jpg'], // Unsplash Green Noodle
                ['name' => 'วุ้นเส้น', 'img' => 'images/024.jpg'], // Re-use noodle generic or find glass
                ['name' => 'เส้นอุด้ง', 'img' => 'images/025.jpg'] // Unsplash Udon
            ];

            foreach ($menus as $m) {
    echo '
    <div class="col-6 col-md-3">
        <div class="card shadow-sm mb-3">
            <img src="'.$m['img'].'" class="card-img-top" alt="'.$m['name'].'">
            <div class="card-body p-2 d-flex flex-column text-center">
                <h6 class="card-title text-white fw-bold mb-3">'.$m['name'].'</h6>
                <button class="btn btn-outline-warning btn-sm w-100 mt-auto text-white fw-bold" onclick="addToCart(\''.$m['name'].'\')">
                    <i class="bi bi-plus-lg"></i> เลือก
                </button>
            </div>
        </div>
    </div>';
}
            ?>
        </div>
    </div>

    <div class="fixed-bottom container text-center mb-4">
        <a href="cart.php" class="btn btn-warning btn-lg rounded-pill shadow-lg px-5 fw-bold text-dark">
            <i class="bi bi-cart-fill"></i> <span id="cart-count">เลือกแล้ว 0 รายการ</span>
        </a>
    </div>

    <script>
        let cart = JSON.parse(sessionStorage.getItem('myCart')) || [];
        updateUI();

        function addToCart(name) {
            let item = cart.find(i => i.name === name);
            if (item) { item.qty += 1; } else { cart.push({ name: name, qty: 1 }); }
            sessionStorage.setItem('myCart', JSON.stringify(cart));
            updateUI();
        }

        function updateUI() {
            let total = cart.reduce((sum, i) => sum + i.qty, 0);
            document.getElementById('cart-count').innerText = 'เลือกแล้ว ' + total + ' รายการ';
        }

        // ระบบ Timer
        let timeLeft = 3600;
        const countdown = setInterval(() => {
            let m = Math.floor(timeLeft / 60);
            let s = timeLeft % 60;
            document.getElementById('timer-display').innerHTML = `<i class="bi bi-clock"></i> เหลือเวลา: ${m}:${s < 10 ? '0'+s : s}`;
            if (timeLeft <= 0) { clearInterval(countdown); window.location.href = 'logout.php'; }
            timeLeft--;
        }, 1000);
    </script>
</body>
</html>