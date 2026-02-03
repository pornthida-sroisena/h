<?php
include_once("chek_login.php");
?>
<!doctype html>
<html lang="th">
<head>
<meta charset="utf-8">
<title>Dashboard | ระบบหลังบ้าน</title>

<!-- Bootstrap 5.3 -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
    body {
        background-color: #f4f4f4;
    }
    .sidebar {
        min-height: 100vh;
        background-color: #343a40;
    }
    .sidebar a {
        color: #ddd;
        text-decoration: none;
        display: block;
        padding: 10px 15px;
    }
    .sidebar a:hover {
        background-color: #495057;
        color: #fff;
    }
    .sidebar .active {
        background-color: #6c757d;
        color: #fff;
    }
    .topbar {
        background-color: #ffffff;
        border-bottom: 1px solid #dee2e6;
    }
</style>
</head>

<body>

<div class="container-fluid">
    <div class="row">

        <!-- Sidebar -->
        <div class="col-md-2 sidebar p-0">
            <h5 class="text-center text-light py-3 border-bottom">
                Admin Panel
            </h5>
            <a href="index2.php" class="active">หน้าหลักแอดมิน</a>
            <a href="products.php">จัดการสินค้า</a>
            <a href="orders.php">จัดการออเดอร์</a>
            <a href="customers.php">จัดการลูกค้า</a>
            <a href="logout.php">ออกจากระบบ</a>
        </div>

        <!-- Main Content -->
        <div class="col-md-10 p-0">

            <!-- Topbar -->
            <div class="topbar d-flex justify-content-between align-items-center px-4 py-2">
                <h5 class="mb-0">Dashboard</h5>
                <span class="text-secondary">
                    ผู้ใช้งาน : <strong><?php echo $_SESSION['aname']; ?></strong>
                </span>
            </div>

            <!-- Content -->
            <div class="p-4">

                <h4 class="mb-3">ยินดีต้อนรับเข้าสู่ระบบ</h4>
                <p class="text-muted">
                    พรธิดา สร้อยเสนา (กิ๊ก)
                </p>

                <!-- ตัวอย่างกล่องสรุป -->
                <div class="row">
                    <div class="col-md-4">
                        <div class="card shadow-sm mb-3">
                            <div class="card-body">
                                <h6 class="text-secondary">สินค้า</h6>
                                <h3>10</h3>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="card shadow-sm mb-3">
                            <div class="card-body">
                                <h6 class="text-secondary">ออเดอร์</h6>
                                <h3>5</h3>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="card shadow-sm mb-3">
                            <div class="card-body">
                                <h6 class="text-secondary">ลูกค้า</h6>
                                <h3>8</h3>
                            </div>
                        </div>
                    </div>
                </div>

                <p class="text-muted">
                    (ตัวเลขสามารถเชื่อมต่อฐานข้อมูลภายหลัง)
                </p>

            </div>

        </div>
    </div>
</div>

</body>
</html>
