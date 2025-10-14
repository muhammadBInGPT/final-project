<?php
require_once __DIR__ . "/../config/db.php";
require_user();
include __DIR__ . "/../assets/header.php";

$schedule_id = $_GET['schedule_id'] ?? 0;
$class_id    = $_GET['class_id'] ?? 0;
$user_id     = $_SESSION['user_id'] ?? 0;

if (!$schedule_id || !$class_id) {
  echo "<div class='alert alert-danger'>❌ ไม่พบข้อมูลการเดินทาง</div>";
  include __DIR__ . "/../assets/footer.php";
  exit;
}

// ✅ ถ้ากดจอง
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['seat_id'])) {
  $seat_id = $_POST['seat_id'];
  $price   = $_POST['price'];

  $check = $conn->prepare("SELECT is_booked FROM seats WHERE seat_id=? AND schedule_id=?");
  $check->bind_param("ii", $seat_id, $schedule_id);
  $check->execute();
  $seat = $check->get_result()->fetch_assoc();

  if (!$seat || $seat['is_booked']) {
    echo "<div class='alert alert-danger'>❌ ที่นั่งถูกจองแล้ว กรุณาเลือกใหม่</div>";
  } else {
    $conn->begin_transaction();
    try {
      $stmt = $conn->prepare("INSERT INTO bookings (user_id, schedule_id, seat_id, class_id, price, status) 
                                    VALUES (?, ?, ?, ?, ?, 'Confirmed')");
      $stmt->bind_param("iiiid", $user_id, $schedule_id, $seat_id, $class_id, $price);
      $stmt->execute();

      $upd = $conn->prepare("UPDATE seats SET is_booked=1, booked_by=? WHERE seat_id=?");
      $upd->bind_param("ii", $user_id, $seat_id);
      $upd->execute();

      $conn->commit();
      echo "<div class='alert alert-success'>✅ จองสำเร็จแล้ว! <a href='my_bookings.php'>ดูการจองของฉัน</a></div>";
    } catch (Exception $e) {
      $conn->rollback();
      echo "<div class='alert alert-danger'>❌ เกิดข้อผิดพลาด: " . $e->getMessage() . "</div>";
    }
  }
}

// ✅ ดึงข้อมูล schedule + class
$sql = "SELECT s.schedule_id, s.schedule_date, s.departure_time, s.arrival_time,
               o.station_name AS origin_name, d.station_name AS destination_name,
               c.class_name, c.price
        FROM schedules s
        JOIN stations o ON s.origin_station = o.station_id
        JOIN stations d ON s.destination_station = d.station_id
        JOIN classes c ON c.class_id = ?
        WHERE s.schedule_id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("ii", $class_id, $schedule_id);
$stmt->execute();
$trip = $stmt->get_result()->fetch_assoc();

if (!$trip) {
  echo "<div class='alert alert-danger'>❌ ไม่พบข้อมูลตารางเวลา</div>";
  include __DIR__ . "/../assets/footer.php";
  exit;
}

// ✅ ดึงที่นั่ง
$seats = $conn->prepare("SELECT seat_id, seat_number, is_booked FROM seats WHERE schedule_id=? ORDER BY seat_number");
$seats->bind_param("i", $schedule_id);
$seats->execute();
$seats = $seats->get_result()->fetch_all(MYSQLI_ASSOC);

// ✅ จัดกลุ่มตามแถว (A, B, C, D)
$seat_map = [];
foreach ($seats as $s) {
  $row = substr($s['seat_number'], 0, 1); // A, B, C, D
  $seat_map[$row][] = $s;
}
?>

<style>
  .seat-map {
    margin-top: 20px;
  }

  .seat-map input[type="radio"] {
    display: none;
    /* ซ่อน radio */
  }

  .seat-map label {
    border: 1px solid #28a745;
    border-radius: 8px;
    padding: 12px 18px;
    margin: 0 5px;
    cursor: pointer;
    transition: all 0.3s ease;
    font-weight: 500;
    min-width: 55px;
  }

  .seat-map label.available {
    background: #f8fff8;
    color: #28a745;
  }

  .seat-map label.available:hover {
    background: #28a745;
    color: #fff;
    transform: scale(1.05);
  }

  .seat-map input[type="radio"]:checked+label {
    background: #28a745 !important;
    color: #fff !important;
  }

  .seat-map label.booked {
    background: #ddd;
    color: #666;
    border-color: #bbb;
    cursor: not-allowed;
  }

  .legend {
    margin-top: 20px;
    text-align: center;
  }

  .legend span {
    display: inline-block;
    margin: 0 10px;
  }

  .legend .box {
    display: inline-block;
    width: 20px;
    height: 20px;
    border-radius: 5px;
    margin-right: 5px;
  }

  .box.available {
    background: #28a745;
  }

  .box.booked {
    background: #bbb;
  }

  body {
    padding-top: 70px;
    /* ปรับตามความสูง navbar */
    min-height: 100vh;
    margin: 0;
    background: linear-gradient(to right, #c3dbf0ff, #e5d1faff);
  }
</style>

<h2 class="mt-4">เลือกที่นั่ง</h2>

<div class="card mb-3">
  <div class="card-body">
    <strong>ต้นทาง:</strong> <?= htmlspecialchars($trip['origin_name']) ?>
    → <strong>ปลายทาง:</strong> <?= htmlspecialchars($trip['destination_name']) ?><br>
    <strong>วันเดินทาง:</strong> <?= $trip['schedule_date'] ?><br>
    <strong>เวลาออก:</strong> <?= $trip['departure_time'] ?>
    | <strong>เวลาถึง:</strong> <?= $trip['arrival_time'] ?><br>
    <strong>คลาส:</strong> <?= htmlspecialchars($trip['class_name']) ?>
    | <strong>ราคา:</strong> <?= number_format($trip['price'], 2) ?> บาท
  </div>
</div>

<form method="post">
  <input type="hidden" name="price" value="<?= $trip['price'] ?>">

  <div class="seat-map text-center">
    <?php foreach ($seat_map as $row => $rowSeats): ?>
      <div class="d-flex justify-content-center mb-2">
        <?php foreach ($rowSeats as $s): ?>
          <input type="radio" id="seat<?= $s['seat_id'] ?>" name="seat_id" value="<?= $s['seat_id'] ?>" <?= $s['is_booked'] ? 'disabled' : '' ?> required>
          <label for="seat<?= $s['seat_id'] ?>" class="<?= $s['is_booked'] ? 'booked' : 'available' ?>">
            <?= $s['seat_number'] ?>
          </label>
        <?php endforeach; ?>
      </div>
    <?php endforeach; ?>
  </div>

  <div class="legend">
    <span><span class="box available"></span> ว่าง</span>
    <span><span class="box booked"></span> จองแล้ว</span>
  </div>

  <div class="text-center mt-4">
    <button type="submit" class="btn btn-primary btn-lg px-4">ยืนยันการจอง</button>
  </div>
</form>

<?php include __DIR__ . "/../assets/footer.php"; ?>