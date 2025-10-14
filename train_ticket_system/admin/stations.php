<?php
require_once __DIR__ . "/../config/db.php";
require_admin();

if (isset($_POST['create'])) {
  $stmt = $conn->prepare("INSERT INTO stations (station_name, province) VALUES (?, ?)");
  $stmt->bind_param("ss", $_POST["station_name"], $_POST["province"]);
  $stmt->execute();
  $stmt->close();
  header("Location: stations.php");
  exit;
}
if (isset($_POST['update']) && isset($_POST['id'])) {
  $stmt = $conn->prepare("UPDATE stations SET station_name=?, province=? WHERE station_id=?");
  $stmt->bind_param("ssi", $_POST["station_name"], $_POST["province"], $_POST['id']);
  $stmt->execute();
  $stmt->close();
  header("Location: stations.php");
  exit;
}
if (isset($_GET['delete'])) {
  $id = (int)$_GET['delete'];
  $conn->query("DELETE FROM stations WHERE station_id=$id");
  header("Location: stations.php");
  exit;
}
include __DIR__ . "/../assets/header.php";
?>

<style>
  .card-custom {
    border-radius: 12px;
    box-shadow: 0 4px 15px rgba(0, 0, 0, 0.08);
    transition: all 0.3s ease;
  }

  .card-custom:hover {
    transform: translateY(-3px);
    box-shadow: 0 8px 20px rgba(0, 0, 0, 0.15);
  }

  .table-custom {
    background: #fff;
    border-radius: 12px;
    overflow: hidden;
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
  }

  .table-custom thead {
    background: linear-gradient(135deg, #007bff, #6610f2);
    color: #fff;
  }

  .table-custom tbody tr:hover {
    background: #f9f9ff;
  }

  body {
    padding-top: 70px;
    /* ปรับตามความสูง navbar */
    min-height: 100vh;
    margin: 0;
    background: linear-gradient(to right, #c3dbf0ff, #e5d1faff);
  }
</style>

<h3 class="mt-4 mb-3">🚉 จัดการสถานี</h3>

<div class="row g-4">
  <div class="col-md-5">
    <div class="card card-custom">
      <div class="card-body">
        <h5 class="card-title">เพิ่ม / แก้ไข</h5>
        <form method="post" id="crudForm" class="mt-3">
          <div class="mb-3">
            <label class="form-label">ชื่อสถานี</label>
            <input type="text" name="station_name" class="form-control" required>
          </div>
          <div class="mb-3">
            <label class="form-label">จังหวัด</label>
            <input type="text" name="province" class="form-control" required>
          </div>
          <input type="hidden" name="id" id="id">
          <div class="d-flex gap-2">
            <button class="btn btn-primary" name="create" value="1">➕ เพิ่ม</button>
            <button class="btn btn-warning" name="update" value="1">💾 บันทึกการแก้ไข</button>
          </div>
        </form>
      </div>
    </div>
  </div>

  <div class="col-md-7">
    <div class="table-responsive table-custom">
      <table class="table align-middle">
        <thead>
          <tr>
            <th>ID</th>
            <th>ชื่อสถานี</th>
            <th>จังหวัด</th>
            <th class="text-end">จัดการ</th>
          </tr>
        </thead>
        <tbody>
          <?php
          $res = $conn->query("SELECT * FROM stations ORDER BY station_id DESC");
          while ($row = $res->fetch_assoc()): ?>
            <tr>
              <td><?= $row['station_id'] ?></td>
              <td><?= htmlspecialchars($row['station_name']) ?></td>
              <td><?= htmlspecialchars($row['province']) ?></td>
              <td class="text-end">
                <button class="btn btn-sm btn-outline-secondary edit-btn"
                  data-id="<?= $row['station_id'] ?>"
                  data-station_name="<?= htmlspecialchars($row['station_name']) ?>"
                  data-province="<?= htmlspecialchars($row['province']) ?>">✏️ แก้ไข</button>
                <a class="btn btn-sm btn-outline-danger"
                  href="?delete=<?= $row['station_id'] ?>"
                  onclick="return confirm('คุณต้องการลบสถานีนี้หรือไม่?')">🗑️ ลบ</a>
              </td>
            </tr>
          <?php endwhile; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>

<script>
  document.querySelectorAll('.edit-btn').forEach(btn => {
    btn.addEventListener('click', function() {
      document.getElementById('id').value = this.dataset.id;
      document.querySelector("[name=station_name]").value = this.dataset.station_name;
      document.querySelector("[name=province]").value = this.dataset.province;
    });
  });
</script>

<?php include __DIR__ . "/../assets/footer.php"; ?>