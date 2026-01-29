<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login - Suki Teenoi</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Kanit:wght@300;400;600&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Kanit', sans-serif; background-color: #121212; display: flex; align-items: center; justify-content: center; height: 100vh; }
        .login-card { background-color: #1a1a1a; border: 1px solid #333; color: white; width: 100%; max-width: 400px; }
        .form-control { background-color: #2b2b2b; border: 1px solid #444; color: white; }
        .form-control:focus { background-color: #333; color: white; border-color: #ffc107; box-shadow: none; }
        .btn-login { background-color: #ffc107; color: black; font-weight: bold; }
        .btn-login:hover { background-color: #e0a800; }
    </style>
</head>
<body>
    <div class="card login-card shadow-lg p-4">
        <div class="card-body">
            <h3 class="text-center text-warning mb-4">ผู้ดูแลระบบ</h3>
            <form action="admin_login_process.php" method="POST">
                <div class="mb-3">
                    <label class="form-label">Username</label>
                    <input type="text" name="username" class="form-control" required autofocus>
                </div>
                <div class="mb-3">
                    <label class="form-label">Password</label>
                    <input type="password" name="password" class="form-control" required>
                </div>
                <button type="submit" class="btn btn-login w-100 py-2">เข้าสู่ระบบ</button>
            </form>
            <div class="text-center mt-3">
                <a href="../index.php" class="text-secondary small text-decoration-none">กลับไปหน้าสมาชิก</a>
            </div>
        </div>
    </div>
</body>
</html>