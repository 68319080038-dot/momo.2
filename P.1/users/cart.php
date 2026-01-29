<?php
session_start();
if (!isset($_SESSION['user_id'])) { header("Location: index.php"); exit(); }
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ตะกร้าของคุณ - SUKI TEENOI</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Kanit:wght@300;400;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <style>
        body { font-family: 'Kanit', sans-serif; background-color: #000; color: #fff; }
        .item-row { background-color: #1a1a1a; border-bottom: 1px solid #333; padding: 15px; margin-bottom: 5px; }
        .btn-qty { border: 1px solid #FFD700; color: #fff; background: none; border-radius: 50%; width: 35px; height: 35px; }
    </style>
</head>
<body>
    <nav class="navbar bg-danger border-bottom border-warning p-3">
        <div class="container">
            <h4 class="mb-0 text-white fw-bold"><i class="bi bi-cart-fill"></i> รายการที่เลือก</h4>
            <a href="order.php" class="text-white text-decoration-none small"><i class="bi bi-chevron-left"></i> กลับไปเลือกเพิ่ม</a>
        </div>
    </nav>

    <div class="container mt-3">
        <div id="cart-list">
            </div>
        
        <div class="mt-4 px-2 pb-5">
            <button onclick="confirmOrder()" class="btn btn-warning w-100 py-3 fw-bold fs-5 text-dark shadow-lg border border-white">
                ยืนยันส่งออเดอร์เข้าครัว
            </button>
            <p class="text-center text-white-50 mt-3 small">*ออเดอร์จะถูกส่งไปยังห้องครัวทันที</p>
        </div>
    </div>

    <script>
        function renderCart() {
            let cart = JSON.parse(sessionStorage.getItem('myCart')) || [];
            let html = '';
            if (cart.length === 0) {
                html = '<div class="text-center mt-5"><h5 class="text-white-50">ยังไม่มีรายการอาหารในตะกร้า</h5></div>';
            } else {
                cart.forEach((item, index) => {
                    html += `
                    <div class="item-row d-flex justify-content-between align-items-center rounded-3">
                        <div>
                            <h6 class="mb-0 text-white fw-bold">${item.name}</h6>
                        </div>
                        <div class="d-flex align-items-center">
                            <button class="btn-qty" onclick="changeQty(${index}, -1)">-</button>
                            <span class="mx-3 text-white fw-bold fs-5">${item.qty}</span>
                            <button class="btn-qty" onclick="changeQty(${index}, 1)">+</button>
                        </div>
                    </div>`;
                });
            }
            document.getElementById('cart-list').innerHTML = html;
        }

        function changeQty(index, amount) {
            let cart = JSON.parse(sessionStorage.getItem('myCart')) || [];
            cart[index].qty += amount;
            if (cart[index].qty <= 0) cart.splice(index, 1);
            sessionStorage.setItem('myCart', JSON.stringify(cart));
            renderCart();
        }

        // --- ส่วนที่แก้ไข: ส่งข้อมูลเข้าฐานข้อมูลจริง ---
        function confirmOrder() {
            let cart = JSON.parse(sessionStorage.getItem('myCart')) || [];
            if (cart.length === 0) return alert('กรุณาเลือกอาหารก่อนครับ');

            // ใช้ Fetch API ส่งข้อมูลไปยัง save_order.php
            fetch('../order/save_order.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify(cart)
            })
            .then(response => response.text())
            .then(result => {
                if (result.trim() === "success") {
                    alert('ส่งออเดอร์เข้าห้องครัวสำเร็จ! กรุณารออาหารสักครู่');
                    sessionStorage.removeItem('myCart'); // ล้างตะกร้า
                    window.location.href = 'order.php'; // กลับหน้าเมนู
                } else {
                    alert('เกิดข้อผิดพลาด: ' + result);
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('ไม่สามารถเชื่อมต่อกับเซิร์ฟเวอร์ได้');
            });
        }

        renderCart();
    </script>
</body>
</html>