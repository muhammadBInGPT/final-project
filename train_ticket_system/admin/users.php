<?php require_once __DIR__ . "/../config/db.php";
require_admin();
include __DIR__ . "/../assets/header.php"; ?>
<style>
  body {
    padding-top: 70px;
    /* ปรับตามความสูง navbar */
    min-height: 100vh;
    margin: 0;
    background: linear-gradient(to right, #c3dbf0ff, #e5d1faff);
  }
</style>
<h3>ผู้ใช้ทั้งหมด</h3>
<table class="table table-striped">
  <thead>
    <tr>
      <th>ID</th>
      <th>ชื่อ</th>
      <th>Email</th>
      <th>เบอร์</th>
      <th>บทบาท</th>
    </tr>
  </thead>
  <tbody>
    <?php $res = $conn->query("SELECT user_id, fullname, email, phone, role FROM users ORDER BY user_id DESC");
    while ($u = $res->fetch_assoc()): ?>
      <tr>
        <td><?= $u['user_id'] ?></td>
        <td><?= htmlspecialchars($u['fullname']) ?></td>
        <td><?= htmlspecialchars($u['email']) ?></td>
        <td><?= htmlspecialchars($u['phone']) ?></td>
        <td><?= $u['role'] ?></td>
      </tr>
    <?php endwhile; ?>
  </tbody>
</table>
<?php include __DIR__ . "/../assets/footer.php"; ?>