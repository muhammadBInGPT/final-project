<?php if (session_status() === PHP_SESSION_NONE) {
  session_start();
} ?>
<!doctype html>
<html lang="th">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Train Ticket System</title>
  <link rel="icon" type="image/png" href="../images/logo.png">
  <link href="../assets/css/style.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<style>
  .navbar-custom {
    background: linear-gradient(135deg, #007bff, #6610f2);
    box-shadow: 0 2px 10px rgba(0, 0, 0, 0.2);
    transition: background 0.4s ease;
  }

  /* hover ของ nav-link */
  .navbar-custom .nav-link {
    color: #fff !important;
    transition: all 0.3s ease;
  }

  .navbar-custom .nav-link:hover {
    color: #ffd700 !important;
    /* สีทองเวลา hover */
    transform: translateY(-2px);
  }

  /* ปรับ navbar-brand */
  .navbar-custom .navbar-brand {
    color: #fff !important;
    font-weight: 600;
    letter-spacing: 0.5px;
    transition: all 0.3s ease;
  }

  .navbar-custom .navbar-brand:hover {
    color: #ffdd57 !important;
  }
</style>

<body>
  <nav class="navbar navbar-expand-lg navbar-dark navbar-custom fixed-top">
    <div class="container-fluid">
      <a class="navbar-brand fw-bold" href="../index.php">🚆 Train Tickets</a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#nav">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse" id="nav">
        <ul class="navbar-nav me-auto mb-2 mb-lg-0">
          <li class="nav-item"><a class="nav-link" href="/train_ticket_system/user/search.php">ค้นหาตั๋ว</a></li>
          <li class="nav-item"><a class="nav-link" href="/train_ticket_system/user/my_bookings.php">การจองของฉัน</a></li>
          <li class="nav-item"><a class="nav-link" href="/train_ticket_system/user/contact.php">ติดต่อเรา</a></li>
          <li class="nav-item"><a class="nav-link" href="/train_ticket_system/admin/index.php">แอดมิน</a></li>
        </ul>

        <?php if (isset($_SESSION['user_id'])): ?>
          <a class="btn btn-outline-light btn-sm me-2" href="/train_ticket_system/user/my_bookings.php">บัญชีผู้ใช้</a>
          <a class="btn btn-warning btn-sm" href="/train_ticket_system/user/logout.php">ออกจากระบบ</a>
        <?php elseif (isset($_SESSION['admin_id'])): ?>
          <a class="btn btn-outline-light btn-sm me-2" href="/train_ticket_system/admin/index.php">แดชบอร์ด</a>
          <a class="btn btn-danger btn-sm" href="/train_ticket_system/admin/logout.php">ออกจากระบบ</a>
        <?php else: ?>
          <a class="btn btn-light btn-sm me-2" href="/train_ticket_system/user/login.php">เข้าสู่ระบบ</a>
          <a class="btn btn-success btn-sm" href="/train_ticket_system/user/register.php">สมัครสมาชิก</a>
        <?php endif; ?>
      </div>
    </div>
  </nav>

  <div class="container container-narrow">