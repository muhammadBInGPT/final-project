<?php
require_once __DIR__ . "/../config/db.php";

$ip = $_SERVER['REMOTE_ADDR'];

// ✳️ นับทุกครั้งที่รีเฟรช ไม่จำกัดเวลา
$insert = $conn->prepare("INSERT INTO visitors (ip_address) VALUES (?)");
$insert->bind_param("s", $ip);
$insert->execute();

// ดึงจำนวนผู้เข้าชมทั้งหมด
$total_visitors = $conn->query("SELECT COUNT(*) AS total FROM visitors")->fetch_assoc()['total'];
?>

<footer class="footer-custom text-center text-light py-3 mt-5">
  <div>© 2025 Train Ticket System 🚄 | All Rights Reserved</div>
  <div style="margin-top:8px; font-size:0.95rem; color:#fff;">
    👥 ผู้เข้าชมเว็บไซต์ทั้งหมด: <strong><?= $total_visitors ?></strong> ครั้ง
  </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<style>
  .footer-custom {
    background: linear-gradient(135deg, #007bff, #6610f2);
    font-size: 0.95rem;
    border-radius: 10px 10px 0 0;
    box-shadow: 0 -3px 12px rgba(0, 0, 0, 0.1);
    transition: all 0.3s ease;
  }

  .footer-custom:hover {
    background: linear-gradient(135deg, #6610f2, #007bff);
    letter-spacing: 0.5px;
  }
</style>
</body>
</html>
