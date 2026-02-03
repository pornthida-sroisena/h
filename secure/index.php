<?php session_start(); ?>
<!doctype html>
<html lang="th">
<head>
<meta charset="utf-8">
<title>Login | ระบบหลังบ้าน</title>

<!-- Bootstrap 5.3 -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
    body {
        background-color: #f5f5f5;
        height: 100vh;
    }
    .login-wrapper {
        max-width: 900px;
        background: #fff;
        border-radius: 8px;
        overflow: hidden;
    }
    .login-left {
        background: #111;
        color: #fff;
    }
    .login-left h2 {
        font-weight: 600;
    }
    .login-left p {
        color: #ccc;
        font-size: 0.95rem;
    }
    .form-control {
        border-radius: 4px;
    }
    .btn-dark {
        background-color: #111;
    }
</style>
</head>

<body class="d-flex justify-content-center align-items-center">

<div class="login-wrapper shadow-lg row w-100">

    <!-- Left branding (Shopee-like) -->
    <div class="col-md-6 login-left d-flex flex-column justify-content-center p-5">
        <h2 class="mb-3">Admin System</h2>
        <hr class="border-secondary">
        <p class="small">
            พรธิดา สร้อยเสนา (กิ๊ก)
        </p>
    </div>

    <!-- Right login form -->
    <div class="col-md-6 p-5">
        <h4 class="mb-4 text-center">เข้าสู่ระบบ</h4>

        <form method="post">
            <div class="mb-3">
                <label class="form-label text-secondary">Username</label>
                <input type="text" name="auser" class="form-control" required autofocus>
            </div>

            <div class="mb-4">
                <label class="form-label text-secondary">Password</label>
                <input type="password" name="apwd" class="form-control" required>
            </div>

            <div class="d-grid">
                <button type="submit" name="Submit" class="btn btn-dark">
                    Login
                </button>
            </div>
        </form>

        <?php
        if (isset($_POST['Submit'])) {

            include_once("connectdb.php");

            $username = $_POST['auser'];
            $password = $_POST['apwd'];

            // ป้องกัน SQL Injection
            $sql = "SELECT * FROM admin WHERE a_username = ?";
            $stmt = mysqli_prepare($conn, $sql);
            mysqli_stmt_bind_param($stmt, "s", $username);
            mysqli_stmt_execute($stmt);
            $rs = mysqli_stmt_get_result($stmt);

            if (mysqli_num_rows($rs) == 1) {
                $data = mysqli_fetch_assoc($rs);

                // ตรวจสอบรหัสผ่านแบบเข้ารหัส
                if (password_verify($password, $data['a_password'])) {
                    $_SESSION['aid']   = $data['a_id'];
                    $_SESSION['aname'] = $data['a_name'];

                    header("Location: index2.php");
                    exit;
                } else {
                    echo "<div class='alert alert-danger text-center mt-3'>
                            รหัสผ่านไม่ถูกต้อง
                          </div>";
                }
            } else {
                echo "<div class='alert alert-secondary text-center mt-3'>
                        ไม่พบชื่อผู้ใช้งาน
                      </div>";
            }
        }
        ?>
    </div>

</div>

</body>
</html>
