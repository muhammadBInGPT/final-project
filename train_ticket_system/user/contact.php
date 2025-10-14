<?php
require_once __DIR__ . "/../config/db.php";
include __DIR__ . "/../assets/header.php";  // ✅ ชี้ไปที่ assets/header.php

$name = $email = $subject = $message = "";
$success = $error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
  $name = trim($_POST["name"]);
  $email = trim($_POST["email"]);
  $subject = trim($_POST["subject"]);
  $message = trim($_POST["message"]);

  if ($name && $email && $message) {
    $stmt = $conn->prepare("INSERT INTO contact_messages (name, email, subject, message) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("ssss", $name, $email, $subject, $message);
    if ($stmt->execute()) {
      $success = "✅ ส่งข้อความเรียบร้อยแล้ว! ขอบคุณที่ติดต่อเรา 😊";
    } else {
      $error = "❌ เกิดข้อผิดพลาดในการส่ง กรุณาลองใหม่อีกครั้ง";
    }
  } else {
    $error = "⚠️ กรุณากรอกข้อมูลให้ครบทุกช่องที่จำเป็น";
  }
}
?>

<style>
.contact-card {
  background: #fff;
  border-radius: 15px;
  padding: 2rem;
  box-shadow: 0 4px 15px rgba(0,0,0,0.1);
  border: 1px solid #dcdcdc;
}
.contact-title {
  font-weight: bold;
  margin-bottom: 1.5rem;
  color: #198754;
}
.contact-info {
  text-align: center;
  margin-top: 2rem;
  color: #555;
}
</style>

<div class="container my-5">
  <div class="contact-card mx-auto" style="max-width:650px;">
    <h2 class="text-center contact-title">ติดต่อเรา</h2>

    <?php if ($success): ?>
      <div class="alert alert-success text-center"><?= htmlspecialchars($success) ?></div>
    <?php elseif ($error): ?>
      <div class="alert alert-danger text-center"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <form method="POST">
      <div class="mb-3">
        <label class="form-label">ชื่อของคุณ *</label>
        <input type="text" name="name" class="form-control" required value="<?= htmlspecialchars($name) ?>">
      </div>
      <div class="mb-3">
        <label class="form-label">อีเมล *</label>
        <input type="email" name="email" class="form-control" required value="<?= htmlspecialchars($email) ?>">
      </div>
      <div class="mb-3">
        <label class="form-label">หัวข้อ</label>
        <input type="text" name="subject" class="form-control" value="<?= htmlspecialchars($subject) ?>">
      </div>
      <div class="mb-3">
        <label class="form-label">ข้อความ *</label>
        <textarea name="message" class="form-control" rows="5" required><?= htmlspecialchars($message) ?></textarea>
      </div>
      <div class="text-center">
        <button type="submit" class="btn btn-success px-5">ส่งข้อความ</button>
      </div>
    </form>

    <div class="contact-info">
      <p><i class="bi bi-geo-alt"></i> ที่อยู่: ยะลา, ประเทศไทย</p>
      <p><i class="bi bi-telephone"></i> โทร: 080-000-0000</p>
      <p><i class="bi bi-envelope"></i> อีเมล: support@trainticket.com</p>
    </div>
  </div>
</div>

<?php include __DIR__ . "/../assets/footer.php"; ?>  <!-- ✅ ใช้ path ที่ถูกต้อง -->
