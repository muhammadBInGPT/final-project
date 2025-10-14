<?php
require_once __DIR__ . "/../config/db.php";
require_admin();

if (isset($_POST['create'])) {
  $stmt = $conn->prepare("INSERT INTO trains (train_number, type) VALUES (?, ?)");
  $stmt->bind_param("ss", $_POST["train_number"], $_POST["type"]);
  $stmt->execute();
  $stmt->close();
  header("Location: trains.php");
  exit;
}
if (isset($_POST['update']) && isset($_POST['id'])) {
  $stmt = $conn->prepare("UPDATE trains SET train_number=?, type=? WHERE train_id=?");
  $stmt->bind_param("ssi", $_POST["train_number"], $_POST["type"], $_POST['id']);
  $stmt->execute();
  $stmt->close();
  header("Location: trains.php");
  exit;
}
if (isset($_GET['delete'])) {
  $id = (int)$_GET['delete'];
  $conn->query("DELETE FROM trains WHERE train_id=$id");
  header("Location: trains.php");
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

<h3 class="mt-4 mb-3">🚆 จัดการขบวนรถไฟ</h3>

<div class="row g-4">
  <div class="col-md-5">
    <div class="card card-custom">
      <div class="card-body">
        <h5 class="card-title">เพิ่ม / แก้ไข</h5>
        <form method="post" id="crudForm" class="mt-3">
          <div class="mb-3">
            <label class="form-label">เลขขบวน</label>
            <input type="text" name="train_number" class="form-control" required>
          </div>
          <div class="mb-3">
            <label class="form-label">ประเภท</label>
            <input type="text" name="type" class="form-control" required>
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
            <th>เลขขบวน</th>
            <th>ประเภท</th>
            <th class="text-end">จัดการ</th>
          </tr>
        </thead>
        <tbody>
          <?php
          $res = $conn->query("SELECT * FROM trains ORDER BY train_id DESC");
          while ($row = $res->fetch_assoc()): ?>
            <tr>
              <td><?= $row['train_id'] ?></td>
              <td><?= htmlspecialchars($row['train_number']) ?></td>
              <td><?= htmlspecialchars($row['type']) ?></td>
              <td class="text-end">
                <button class="btn btn-sm btn-outline-secondary edit-btn"
                  data-id="<?= $row['train_id'] ?>"
                  data-train_number="<?= htmlspecialchars($row['train_number']) ?>"
                  data-type="<?= htmlspecialchars($row['type']) ?>">✏️ แก้ไข</button>
                <a class="btn btn-sm btn-outline-danger"
                  href="?delete=<?= $row['train_id'] ?>"
                  onclick="return confirm('คุณต้องการลบขบวนรถไฟนี้หรือไม่?')">🗑️ ลบ</a>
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
      document.querySelector("[name=train_number]").value = this.dataset.train_number;
      document.querySelector("[name=type]").value = this.dataset.type;
      window.scrollTo({
        top: 0,
        behavior: 'smooth'
      }); // ✅ เลื่อนขึ้นฟอร์มอัตโนมัติ
    });
  });
</script>

<?php include __DIR__ . "/../assets/footer.php"; ?>