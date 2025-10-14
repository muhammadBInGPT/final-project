<?php
require_once __DIR__ . "/../config/db.php";
require_admin();

if (isset($_POST['create'])) {
  $stmt = $conn->prepare("INSERT INTO schedules (train_id, origin_station, destination_station, schedule_date, departure_time, arrival_time) VALUES (?,?,?,?,?,?)");
  $stmt->bind_param("iiisss", $_POST['train_id'], $_POST['origin_station'], $_POST['destination_station'], $_POST['schedule_date'], $_POST['departure_time'], $_POST['arrival_time']);
  $stmt->execute();
  $stmt->close();
  header("Location: schedules.php");
  exit;
}
if (isset($_POST['update']) && isset($_POST['id'])) {
  $stmt = $conn->prepare("UPDATE schedules SET train_id=?, origin_station=?, destination_station=?, schedule_date=?, departure_time=?, arrival_time=? WHERE schedule_id=?");
  $stmt->bind_param("iiisssi", $_POST['train_id'], $_POST['origin_station'], $_POST['destination_station'], $_POST['schedule_date'], $_POST['departure_time'], $_POST['arrival_time'], $_POST['id']);
  $stmt->execute();
  $stmt->close();
  header("Location: schedules.php");
  exit;
}
if (isset($_GET['delete'])) {
  $id = (int)$_GET['delete'];
  $conn->query("DELETE FROM schedules WHERE schedule_id=$id");
  header("Location: schedules.php");
  exit;
}

$stations = $conn->query("SELECT station_id, station_name FROM stations ORDER BY station_name")->fetch_all(MYSQLI_ASSOC);
$trains = $conn->query("SELECT train_id, train_number FROM trains ORDER BY train_number")->fetch_all(MYSQLI_ASSOC);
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

<h3 class="mt-4 mb-3">🗓️ จัดการตารางเวลา</h3>

<div class="row g-4">
  <div class="col-md-5">
    <div class="card card-custom">
      <div class="card-body">
        <h5 class="card-title">เพิ่ม / แก้ไข</h5>
        <form method="post" id="form" class="mt-3">
          <div class="mb-3">
            <label class="form-label">ขบวนรถ</label>
            <select name="train_id" class="form-select" required>
              <option value="">-- เลือก --</option>
              <?php foreach ($trains as $t): ?>
                <option value="<?= $t['train_id'] ?>"><?= $t['train_number'] ?></option>
              <?php endforeach; ?>
            </select>
          </div>
          <div class="mb-3">
            <label class="form-label">ต้นทาง</label>
            <select name="origin_station" class="form-select" required>
              <option value="">-- เลือก --</option>
              <?php foreach ($stations as $s): ?>
                <option value="<?= $s['station_id'] ?>"><?= $s['station_name'] ?></option>
              <?php endforeach; ?>
            </select>
          </div>
          <div class="mb-3">
            <label class="form-label">ปลายทาง</label>
            <select name="destination_station" class="form-select" required>
              <option value="">-- เลือก --</option>
              <?php foreach ($stations as $s): ?>
                <option value="<?= $s['station_id'] ?>"><?= $s['station_name'] ?></option>
              <?php endforeach; ?>
            </select>
          </div>
          <div class="mb-3">
            <label class="form-label">วันที่เดินทาง</label>
            <input type="date" name="schedule_date" class="form-control" required>
          </div>
          <div class="mb-3">
            <label class="form-label">เวลาออก</label>
            <input type="time" name="departure_time" class="form-control" required>
          </div>
          <div class="mb-3">
            <label class="form-label">เวลาถึง</label>
            <input type="time" name="arrival_time" class="form-control" required>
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
            <th>ขบวน</th>
            <th>ต้นทาง</th>
            <th>ปลายทาง</th>
            <th>วันที่</th>
            <th>ออก</th>
            <th>ถึง</th>
            <th class="text-end">จัดการ</th>
          </tr>
        </thead>
        <tbody>
          <?php
          $res = $conn->query("SELECT s.*, t.train_number, so.station_name o_name, sd.station_name d_name
                             FROM schedules s 
                             JOIN trains t ON s.train_id=t.train_id
                             JOIN stations so ON s.origin_station=so.station_id
                             JOIN stations sd ON s.destination_station=sd.station_id
                             ORDER BY s.schedule_date DESC, s.departure_time DESC");
          while ($row = $res->fetch_assoc()): ?>
            <tr>
              <td><?= $row['schedule_id'] ?></td>
              <td><?= $row['train_number'] ?></td>
              <td><?= $row['o_name'] ?></td>
              <td><?= $row['d_name'] ?></td>
              <td><?= $row['schedule_date'] ?></td>
              <td><?= $row['departure_time'] ?></td>
              <td><?= $row['arrival_time'] ?></td>
              <td class="text-end">
                <button class="btn btn-sm btn-outline-secondary edit-btn"
                  data-id="<?= $row['schedule_id'] ?>"
                  data-train_id="<?= $row['train_id'] ?>"
                  data-origin_station="<?= $row['origin_station'] ?>"
                  data-destination_station="<?= $row['destination_station'] ?>"
                  data-schedule_date="<?= $row['schedule_date'] ?>"
                  data-departure_time="<?= $row['departure_time'] ?>"
                  data-arrival_time="<?= $row['arrival_time'] ?>">✏️ แก้ไข</button>
                <a class="btn btn-sm btn-outline-danger"
                  href="?delete=<?= $row['schedule_id'] ?>"
                  onclick="return confirm('คุณต้องการลบตารางเวลานี้หรือไม่?')">🗑️ ลบ</a>
              </td>
            </tr>
          <?php endwhile; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>

<script>
  document.querySelectorAll('.edit-btn').forEach(b => {
    b.addEventListener('click', () => {
      ['id', 'train_id', 'origin_station', 'destination_station', 'schedule_date', 'departure_time', 'arrival_time'].forEach(k => {
        const el = document.querySelector(`[name=${k}]`) || document.getElementById(k);
        if (el) el.value = b.dataset[k];
      });
      window.scrollTo({
        top: 0,
        behavior: 'smooth'
      }); // ✅ เลื่อนขึ้นไปฟอร์มอัตโนมัติ
    });
  });
</script>

<?php include __DIR__ . "/../assets/footer.php"; ?>