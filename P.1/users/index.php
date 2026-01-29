<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Suki momo - Member</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Kanit:wght@300;400;600&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Kanit', sans-serif; }
        /* ปรับแต่งสี Tab ที่ไม่ได้ถูกเลือกให้เป็นสีขาวจางๆ */
        .nav-pills .nav-link { color: rgba(255,255,255,0.7); }
        .nav-pills .nav-link.active { color: white !important; }
    </style>
</head>
<body class="bg-dark text-white">

    <nav class="navbar navbar-dark bg-danger border-bottom border-4 border-warning">
        <div class="container justify-content-center">
            <div class="text-center py-2">
                <h1 class="h3 mb-0 fw-bold text-white">SUKI TEENOI</h1>
                <small class="text-white">MEMBER SYSTEM x MOMO DB</small>
            </div>
        </div>
    </nav>

    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-5">
                <div class="card bg-black border-secondary shadow-lg">
                    <div class="card-body p-4">
                        
                        <ul class="nav nav-pills nav-fill mb-4" id="pills-tab" role="tablist">
                            <li class="nav-item">
                                <button class="nav-link active bg-danger text-white" id="pills-login-tab" data-bs-toggle="pill" data-bs-target="#pills-login" type="button">เข้าสู่ระบบ</button>
                            </li>
                            <li class="nav-item">
                                <button class="nav-link text-white" id="pills-register-tab" data-bs-toggle="pill" data-bs-target="#pills-register" type="button">สมัครสมาชิก</button>
                            </li>
                        </ul>

                        <div class="tab-content" id="pills-tabContent">
                            <div class="tab-pane fade show active" id="pills-login">
                                <form action="login_process.php" method="POST">
                                    <div class="mb-3">
                                        <label class="form-label text-white">เบอร์โทรศัพท์</label>
                                        <input type="tel" name="phone" class="form-control bg-dark text-white border-secondary" placeholder="08XXXXXXXX" required>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label text-white">รหัสผ่าน</label>
                                        <input type="password" name="password" class="form-control bg-dark text-white border-secondary" placeholder="••••••••" required>
                                    </div>
                                    <button type="submit" class="btn btn-warning w-100 fw-bold py-2 mt-3 text-dark">เข้าสู่ระบบ</button>
                                </form>
                            </div>

                            <div class="tab-pane fade" id="pills-register">
                                <form action="register_process.php" method="POST">
                                    <div class="mb-3">
                                        <label class="form-label text-white">ชื่อ-นามสกุล</label>
                                        <input type="text" name="fullname" class="form-control bg-dark text-white border-secondary" required>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label text-white">เบอร์โทรศัพท์</label>
                                        <input type="tel" name="phone" class="form-control bg-dark text-white border-secondary" required>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label text-white">รหัสผ่าน</label>
                                        <input type="password" name="password" class="form-control bg-dark text-white border-secondary" required>
                                    </div>
                                    <button type="submit" class="btn btn-warning w-100 fw-bold py-2 mt-3 text-dark">ยืนยันสมัครสมาชิก</button>
                                </form>
                            </div>
                        </div>

                    </div>
                </div>
                
                <p class="text-center mt-4 text-white small" style="opacity: 0.8;">© 2024 Suki Teenoi. อร่อยไม่อั้น เที่ยงวันยันแจ้ง</p>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>