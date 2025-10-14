<?php
require_once __DIR__ . "/../config/db.php";
if (isset($_POST['fullname'], $_POST['email'], $_POST['password'])) {
  $hash = password_hash($_POST['password'], PASSWORD_BCRYPT);
  $stmt = $conn->prepare("INSERT INTO users (fullname, email, password, phone, role) VALUES (?,?,?,?, 'user')");
  $stmt->bind_param("ssss", $_POST['fullname'], $_POST['email'], $hash, $_POST['phone']);
  if ($stmt->execute()) {
    header("Location: login.php?registered=1");
    exit;
  } else {
    $error = "อีเมลนี้ถูกใช้แล้ว หรือข้อมูลไม่ถูกต้อง";
  }
  $stmt->close();
}
include __DIR__ . "/../assets/header.php";
?>

<style>
  .register-card {
    background: #fff;
    border-radius: 15px;
    padding: 2rem;
    box-shadow: 0 6px 20px rgba(0, 0, 0, 0.1);
    transition: transform 0.3s ease, box-shadow 0.3s ease;
  }

  .register-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 12px 30px rgba(0, 0, 0, 0.15);
  }

  .register-title {
    font-weight: bold;
    color: #333;
    margin-bottom: 1.5rem;
    text-align: center;
  }

  .btn-custom {
    transition: all 0.3s ease;
  }

  .btn-custom:hover {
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
  <div class="col-md-8">
    <div class="register-card">
      <h3 class="register-title">📝 สมัครสมาชิก</h3>

      <?php if (!empty($error)): ?>
        <div class="alert alert-danger">❌ <?= $error ?></div>
      <?php endif; ?>

      <form method="post" class="row g-3">
        <div class="col-md-6">
          <label class="form-label">ชื่อ-นามสกุล</label>
          <input class="form-control" name="fullname" required>
        </div>
        <div class="col-md-6">
          <label class="form-label">เบอร์โทร</label>
          <input class="form-control" name="phone">
        </div>
        <div class="col-md-6">
          <label class="form-label">อีเมล</label>
          <input type="email" class="form-control" name="email" required>
        </div>
        <div class="col-md-6">
          <label class="form-label">รหัสผ่าน</label>
          <input type="password" class="form-control" name="password" required>
        </div>
        <div class="col-12 text-center mt-3">
          <button class="btn btn-primary btn-lg btn-custom w-50">สมัครสมาชิก</button>
        </div>
      </form>
    </div>
  </div>
</div>

<?php include __DIR__ . "/../assets/footer.php"; ?>