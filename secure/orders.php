<?php
include_once("chek_login.php");
?>
<!doctype html>
<html lang="th">
<head>
<meta charset="utf-8">
<title>จัดการออเดอร์ | ระบบหลังบ้าน</title>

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
            <a href="index2.php">หน้าหลักแอดมิน</a>
            <a href="products.php">จัดการสินค้า</a>
            <a href="orders.php" class="bg-secondary">จัดการออเดอร์</a>
            <a href="customers.php">จัดการลูกค้า</a>
            <a href="logout.php">ออกจากระบบ</a>
        </div>

        <!-- Main Content -->
        <div class="col-md-10 p-0">

            <!-- Topbar -->
            <div class="topbar d-flex justify-content-between align-items-center px-4 py-2">
                <h5 class="mb-0">หน้าจัดการออเดอร์</h5>
                <span class="text-secondary">
                    ผู้ใช้งาน : <strong><?php echo $_SESSION['aname']; ?></strong>
                </span>
            </div>

            <!-- Content -->
            <div class="p-4">
                <div class="card shadow-sm">
                    <div class="card-body">
                        <h6 class="mb-3">รายการออเดอร์</h6>

                        <p class="text-muted">
                            (ส่วนนี้สามารถเพิ่มตารางแสดงออเดอร์ภายหลัง)
                        </p>

                        <!-- ตัวอย่าง table -->
                        <table class="table table-bordered table-hover">
                            <thead class="table-light">
                                <tr>
                                    <th>#</th>
                                    <th>ชื่อลูกค้า</th>
                                    <th>วันที่สั่งซื้อ</th>
                                    <th>สถานะ</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>1</td>
                                    <td>ตัวอย่างลูกค้า</td>
                                    <td>2026-02-03</td>
                                    <td><span class="badge bg-secondary">รอดำเนินการ</span></td>
                                </tr>
                            </tbody>
                        </table>

                    </div>
                </div>
            </div>

        </div>
    </div>
</div>

</body>
</html>
