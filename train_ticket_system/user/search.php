<?php
require_once __DIR__ . "/../config/db.php";
require_user();
include __DIR__ . "/../assets/header.php";

// ดึงสถานีมาแสดงใน dropdown
$stations = $conn->query("SELECT station_id, station_name FROM stations")->fetch_all(MYSQLI_ASSOC);
?>

<style>
.search-section {
  background: #fff;
  border-radius: 15px;
  padding: 2rem;
  box-shadow: 0 6px 18px rgba(0,0,0,0.08);
  margin-bottom: 2rem;
}
.search-title {
  font-weight: bold;
  margin-bottom: 1.5rem;
  color: #333;
}
.table-custom {
  background: #fff;
  border-radius: 12px;
  overflow: hidden;
  box-shadow: 0 4px 15px rgba(0,0,0,0.1);
  border: 1px solid #959595ff; /* ขอบนอก */
}
.table-custom th {
  background: linear-gradient(135deg, #007bff, #6610f2);
  color: #fff;
  text-align: center;
}
.table-custom td {
  vertical-align: middle;
}
.btn-book {
  transition: all 0.3s ease;
}
.btn-book:hover {
  transform: scale(1.05);
  box-shadow: 0 4px 12px rgba(0,0,0,0.2);
}
.table-custom {
  background: #fff;
  border-radius: 12px;
  overflow: hidden;
  box-shadow: 0 4px 15px rgba(0,0,0,0.1);
}
.table-custom th {
  background: #9db3efff; /* ฟ้าอ่อน */
  color: #312c2cff;
  text-align: center;
  font-weight: 600;
}
.table-custom td {
  vertical-align: middle;
  text-align: center;
  border: 1px solid #aba6a6ff; /* เส้นขอบอ่อน */
}
.table-custom tr:nth-child(even) {
  background: #f7e0e0ff; /* สลับสีแถวอ่อนๆ */
}
.btn-book {
  transition: all 0.3s ease;
}
.btn-book:hover {
  transform: scale(1.05);
  box-shadow: 0 4px 12px rgba(0,0,0,0.2);
}

</style>

<div class="search-section">
  <h2 class="search-title">🔎 ค้นหาตั๋ว</h2>

  <form class="row g-3 mb-4" method="get">
      <div class="col-md-4">
          <label class="form-label">ต้นทาง</label>
          <select name="origin" class="form-select">
              <option value="">-- เลือก --</option>
              <?php foreach($stations as $s): ?>
                  <option value="<?= $s['station_id'] ?>" 
                      <?= (isset($_GET['origin']) && $_GET['origin']==$s['station_id']) ? 'selected' : '' ?>>
                      <?= htmlspecialchars($s['station_name']) ?>
                  </option>
              <?php endforeach; ?>
          </select>
      </div>
      <div class="col-md-4">
          <label class="form-label">ปลายทาง</label>
          <select name="destination" class="form-select">
              <option value="">-- เลือก --</option>
              <?php foreach($stations as $s): ?>
                  <option value="<?= $s['station_id'] ?>" 
                      <?= (isset($_GET['destination']) && $_GET['destination']==$s['station_id']) ? 'selected' : '' ?>>
                      <?= htmlspecialchars($s['station_name']) ?>
                  </option>
              <?php endforeach; ?>
          </select>
      </div>
      <div class="col-md-4">
          <label class="form-label">วันที่</label>
          <input type="date" name="date" class="form-control" 
                value="<?= htmlspecialchars($_GET['date'] ?? '') ?>">
      </div>
      <div class="col-12">
          <button class="btn btn-primary px-4" type="submit">ค้นหา</button>
      </div>
  </form>

  <?php
  if (!empty($_GET['origin']) || !empty($_GET['destination']) || !empty($_GET['date'])) {
      $origin = $_GET['origin'] ?? '';
      $destination = $_GET['destination'] ?? '';
      $date = $_GET['date'] ?? '';

      $sql = "SELECT s.schedule_id, s.schedule_date, s.departure_time, s.arrival_time,
                    o.station_name AS origin_name, d.station_name AS destination_name,
                    t.train_number
              FROM schedules s
              JOIN stations o ON s.origin_station = o.station_id
              JOIN stations d ON s.destination_station = d.station_id
              JOIN trains t ON s.train_id = t.train_id
              WHERE 1=1";

      $params = [];
      $types = "";

      if (!empty($origin)) {
          $sql .= " AND s.origin_station=?";
          $params[] = $origin;
          $types .= "i";
      }
      if (!empty($destination)) {
          $sql .= " AND s.destination_station=?";
          $params[] = $destination;
          $types .= "i";
      }
      if (!empty($date)) {
          $sql .= " AND s.schedule_date=?";
          $params[] = $date;
          $types .= "s";
      }

      $sql .= " ORDER BY s.departure_time";

      $stmt = $conn->prepare($sql);
      if (!empty($params)) {
          $stmt->bind_param($types, ...$params);
      }
      $stmt->execute();
      $res = $stmt->get_result();

      // ดึง classes มาทีเดียว
      $all_classes = $conn->query("SELECT * FROM classes")->fetch_all(MYSQLI_ASSOC);

      if ($res->num_rows === 0) {
          echo '<div class="alert alert-warning">⚠️ ไม่พบตารางเวลา</div>';
      } else {
          echo '<div class="table-responsive"><table class="table table-custom">';
          echo '<thead><tr>
                  <th>ขบวน</th>
                  <th>ออก</th>
                  <th>ถึง</th>
                  <th>ต้นทาง</th>
                  <th>ปลายทาง</th>
                  <th>วันเดินทาง</th>
                  <th>คลาส/ราคา</th>
                  <th>จอง</th>
                </tr></thead><tbody>';
          while ($row = $res->fetch_assoc()) {
              echo '<tr>';
              echo '<td>'.htmlspecialchars($row['train_number']).'</td>';
              echo '<td>'.$row['departure_time'].'</td>';
              echo '<td>'.$row['arrival_time'].'</td>';
              echo '<td>'.htmlspecialchars($row['origin_name']).'</td>';
              echo '<td>'.htmlspecialchars($row['destination_name']).'</td>';
              echo '<td>'.$row['schedule_date'].'</td>';

              // วนลูปคลาส
              echo '<td>';
              foreach ($all_classes as $c) {
                  echo '<div>'.$c['class_name'].' - '.$c['price'].' บาท</div>';
              }
              echo '</td>';

              echo '<td>';
              foreach ($all_classes as $c) {
                  echo '<a class="btn btn-primary btn-sm mb-1 btn-book" 
                            href="seat_selection.php?schedule_id='.$row['schedule_id'].'&class_id='.$c['class_id'].'">
                            จอง '.$c['class_name'].'</a><br>';
              }
              echo '</td>';

              echo '</tr>';
          }
          echo '</tbody></table></div>';
      }
  }
  ?>
</div>

<?php include __DIR__ . "/../assets/footer.php"; ?>
