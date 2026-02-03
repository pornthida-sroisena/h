<?php
session_start();
?>
<!doctype html>
<html lang="th">
<head>
<meta charset="utf-8">
<title>Login | ระบบหลังบ้าน</title>

<!-- Bootstrap 5.3 -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
    body{
        background:#f1f3f5;
        min-height:100vh;
        font-family: 'Segoe UI', Tahoma, sans-serif;
    }
    .login-box{
        max-width:420px;
        background:#fff;
        border-radius:12px;
    }
    .login-box h4{
        font-weight:600;
        color:#333;
    }
    .form-control{
        border-radius:6px;
    }
    .btn-login{
        background:#343a40;
        border:none;
        border-radius:6px;
    }
    .btn-login:hover{
        background:#212529;
    }
</style>
</head>

<body class="d-flex justify-content-center align-items-center px-3">

<div class="login-box shadow p-4 w-100">
    <h4 class="text-center mb-2">เข้าสู่ระบบหลังบ้าน</h4>
    <p class="text-center text-secondary small mb-4">
        พรธิดา สร้อยเสนา (กิ๊ก)
    </p>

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
            <button type="submit" name="Submit" class="btn btn-login text-white">
                Login
            </button>
        </div>
    </form>

<?php
if(isset($_POST['Submit'])){
    include_once("connectdb.php");

    $username = $_POST['auser'];
    $password = $_POST['apwd'];

    $sql = "SELECT * FROM admin WHERE a_username = ?";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "s", $username);
    mysqli_stmt_execute($stmt);
    $rs = mysqli_stmt_get_result($stmt);

    if(mysqli_num_rows($rs) == 1){
        $data = mysqli_fetch_assoc($rs);

        if(password_verify($password, $data['a_password'])){
            $_SESSION['aid']   = $data['a_id'];
            $_SESSION['aname'] = $data['a_name'];

            header("Location: index2.php");
            exit;
        }else{
            echo "<div class='alert alert-danger text-center mt-4'>
                    รหัสผ่านไม่ถูกต้อง
                  </div>";
        }
    }else{
        echo "<div class='alert alert-secondary text-center mt-4'>
                ไม่พบชื่อผู้ใช้งาน
              </div>";
    }
}
?>

</div>

</body>
</html>
