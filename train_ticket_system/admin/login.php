<?php
require_once __DIR__ . "/../config/db.php";
if (isset($_POST['email'], $_POST['password'])) {
  $stmt = $conn->prepare("SELECT user_id, password FROM users WHERE email=? AND role='admin' LIMIT 1");
  $stmt->bind_param("s", $_POST['email']);
  $stmt->execute();
  $stmt->bind_result($uid, $hash);
  if ($stmt->fetch() && password_verify($_POST['password'], $hash)) {
    $_SESSION['admin_id'] = $uid;
    header("Location: index.php");
    exit;
  } else {
    $error = "อีเมลหรือรหัสผ่านไม่ถูกต้อง";
  }
  $stmt->close();
}
include __DIR__ . "/../assets/header.php";
?>

<style>
  .admin-login-card {
    background: #fff;
    border-radius: 15px;
    padding: 2rem;
    box-shadow: 0 6px 20px rgba(0, 0, 0, 0.1);
    transition: transform 0.3s ease, box-shadow 0.3s ease;
  }

  .admin-login-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 12px 30px rgba(0, 0, 0, 0.15);
  }

  .admin-login-title {
    font-weight: bold;
    color: #333;
    margin-bottom: 1.5rem;
    text-align: center;
  }

  .btn-admin {
    background: linear-gradient(135deg, #007bff, #6610f2);
    border: none;
    color: #fff;
    padding: 10px 20px;
    font-size: 1.1rem;
    border-radius: 8px;
    width: 100%;
    transition: all 0.3s ease;
  }

  .btn-admin:hover {
    background: linear-gradient(135deg, #6610f2, #007bff);
    transform: scale(1.05);
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.2);
  }

  body {
    padding-top: 70px;
    /* ปรับตามความสูง navbar */
    min-height: 100vh;
    margin: 0;
    background: linear-gradient(to right, #c3dbf0ff, #e5d1faff);
  }
</style>

<div class="d-flex justify-content-center align-items-center" style="min-height: 75vh;">
  <div class="col-md-5">
    <div class="admin-login-card">
      <h3 class="admin-login-title">🔑 เข้าสู่ระบบแอดมิน</h3>

      <?php if (!empty($error)): ?>
        <div class="alert alert-danger">❌ <?= $error ?></div>
      <?php endif; ?>

      <form method="post">
        <div class="mb-3">
          <label class="form-label">อีเมล</label>
          <input type="email" name="email" class="form-control form-control-lg" required>
        </div>
        <div class="mb-3">
          <label class="form-label">รหัสผ่าน</label>
          <input type="password" name="password" class="form-control form-control-lg" required>
        </div>
        <button class="btn-admin mt-2">เข้าสู่ระบบ</button>
      </form>
    </div>
  </div>
</div>

<?php include __DIR__ . "/../assets/footer.php"; ?>