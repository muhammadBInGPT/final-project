<?php
require_once __DIR__ . "/../config/db.php";
require_admin();
include __DIR__ . "/../assets/header.php";

// ดึงข้อมูลแอดมินที่ login อยู่
$admin_id = $_SESSION['admin_id'];
$res = $conn->query("SELECT fullname, email FROM users WHERE user_id=$admin_id");
$currentAdmin = $res->fetch_assoc();
?>

<style>
  .dashboard-card {
    border-radius: 15px;
    box-shadow: 0 4px 15px rgba(0, 0, 0, 0.08);
    transition: all 0.3s ease;
  }

  .dashboard-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 10px 25px rgba(0, 0, 0, 0.15);
  }

  .dashboard-card .display-6 {
    font-weight: bold;
    color: #007bff;
  }

  .btn-dashboard {
    transition: all 0.3s ease;
  }

  .btn-dashboard:hover {
    transform: scale(1.05);
  }

  body {
    padding-top: 70px;
    /* ปรับตามความสูง navbar */
    min-height: 100vh;
    margin: 0;
    background: linear-gradient(to right, #c3dbf0ff, #e5d1faff);
  }
</style>

<div class="alert alert-info">
  👤 คุณกำลังล็อกอินด้วยบัญชี:
  <strong><?= htmlspecialchars($currentAdmin['fullname']) ?></strong>
  (<?= htmlspecialchars($currentAdmin['email']) ?>)
</div>

<h3 class="mt-4 mb-3">📊 แดชบอร์ดแอดมิน</h3>
<div class="row g-4">
  <?php
  $counts = [];
  foreach (["stations", "trains", "schedules", "users", "bookings"] as $t) {
    $res = $conn->query("SELECT COUNT(*) c FROM $t");
    $counts[$t] = ($res && $r = $res->fetch_assoc()) ? $r['c'] : 0;
  }
  ?>

  <?php foreach ($counts as $name => $c): ?>
    <div class="col-md-4">
      <div class="card dashboard-card">
        <div class="card-body text-center">
          <h5 class="card-title"><?= ucfirst($name) ?></h5>
          <p class="display-6"><?= $c ?></p>
          <a class="btn btn-outline-primary btn-dashboard" href="<?= $name ?>.php">ไปที่ <?= $name ?></a>
        </div>
      </div>
    </div>
  <?php endforeach; ?>

  <div class="col-md-4">
    <div class="card dashboard-card border-warning">
      <div class="card-body text-center">
        <h5 class="card-title text-warning">Admins</h5>
        <p class="display-6">⚙️</p>
        <a class="btn btn-warning btn-dashboard" href="manage_admins.php">ไปที่ Manage Admins</a>
      </div>
    </div>
  </div>
</div>

<?php include __DIR__ . "/../assets/footer.php"; ?>