<?php
require_once __DIR__ . "/../config/db.php";
require_admin();
include __DIR__ . "/../assets/header.php";

function h($s)
{
  return htmlspecialchars($s ?? "", ENT_QUOTES, 'UTF-8');
}

// 1) รับ booking_id จาก GET (?id= หรือ ?booking_id=)
$booking_id = intval($_GET['id'] ?? $_GET['booking_id'] ?? 0);
if ($booking_id <= 0) {
  echo '<div class="alert alert-danger">ไม่พบรหัสการจอง</div>';
  include __DIR__ . "/../assets/footer.php";
  exit;
}

// 2) ดึงข้อมูลการจอง (ไม่มี tickets แล้ว ใช้ classes/seats แทน)
$sql = "SELECT b.booking_id, b.user_id, b.schedule_id, b.seat_id, b.class_id, b.price, b.status, b.booking_date,
               se.seat_number AS current_seat,
               s.schedule_date, s.departure_time, s.arrival_time,
               so.station_name AS origin_name, sd.station_name AS dest_name,
               t.train_number, t.type,
               u.fullname,
               c.class_name
        FROM bookings b
        JOIN seats se     ON b.seat_id=se.seat_id
        JOIN schedules s  ON b.schedule_id=s.schedule_id
        JOIN stations so  ON s.origin_station=so.station_id
        JOIN stations sd  ON s.destination_station=sd.station_id
        JOIN trains t     ON s.train_id=t.train_id
        JOIN users u      ON b.user_id=u.user_id
        JOIN classes c    ON b.class_id=c.class_id
        WHERE b.booking_id=?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $booking_id);
$stmt->execute();
$booking = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$booking) {
  echo '<div class="alert alert-danger">ไม่พบข้อมูลการจอง</div>';
  include __DIR__ . "/../assets/footer.php";
  exit;
}

// 3) ดึงรายการที่นั่งทั้งหมดของ schedule เดียวกัน + รายการชั้นที่นั่ง
$seats_stmt = $conn->prepare("SELECT seat_id, seat_number, is_booked FROM seats WHERE schedule_id=? ORDER BY seat_number");
$seats_stmt->bind_param("i", $booking['schedule_id']);
$seats_stmt->execute();
$seats = $seats_stmt->get_result();
$seats_stmt->close();

$classes = $conn->query("SELECT class_id, class_name, price FROM classes ORDER BY class_id");

// 4) เมื่อกดบันทึกการแก้ไข
$err = $msg = "";
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $new_status = $_POST['status'] ?? 'Pending';
  $new_seat_id = intval($_POST['seat_id'] ?? 0);
  $new_class_id = intval($_POST['class_id'] ?? 0);
  $new_price = floatval($_POST['price'] ?? 0);

  // ตรวจสอบที่นั่งใหม่ต้องอยู่ใน schedule เดียวกัน
  if ($new_seat_id) {
    $chk_stmt = $conn->prepare("SELECT schedule_id, is_booked FROM seats WHERE seat_id=?");
    $chk_stmt->bind_param("i", $new_seat_id);
    $chk_stmt->execute();
    $chk = $chk_stmt->get_result()->fetch_assoc();
    $chk_stmt->close();

    if (!$chk || intval($chk['schedule_id']) !== intval($booking['schedule_id'])) {
      $err = "ที่นั่งไม่อยู่ในเที่ยวเดียวกัน";
    } elseif ($new_seat_id !== intval($booking['seat_id']) && intval($chk['is_booked']) === 1) {
      $err = "ที่นั่งใหม่ถูกจองแล้ว";
    }
  } else {
    // ไม่เลือกถือว่าใช้ที่นั่งเดิม
    $new_seat_id = intval($booking['seat_id']);
  }

  if (!$err) {
    // ถ้าเปลี่ยนที่นั่ง: ปลดล็อกที่นั่งเดิม + ล็อกที่นั่งใหม่
    if ($new_seat_id !== intval($booking['seat_id'])) {
      // ปลดล็อกเก่า
      $rel_stmt = $conn->prepare("UPDATE seats SET is_booked=0, booked_by=NULL WHERE seat_id=?");
      $rel_stmt->bind_param("i", $booking['seat_id']);
      $rel_stmt->execute();
      $rel_stmt->close();

      // จองใหม่
      $lock_stmt = $conn->prepare("UPDATE seats SET is_booked=1, booked_by=? WHERE seat_id=?");
      $lock_stmt->bind_param("ii", $booking['user_id'], $new_seat_id);
      $lock_stmt->execute();
      $lock_stmt->close();
    }

    // อัปเดตตาราง bookings
    $upd = $conn->prepare("UPDATE bookings SET status=?, seat_id=?, class_id=?, price=? WHERE booking_id=?");
    $upd->bind_param("siddi", $new_status, $new_seat_id, $new_class_id, $new_price, $booking_id);
    if ($upd->execute()) {
      $msg = "บันทึกแล้ว";

      // reload $booking
      $stmt = $conn->prepare($sql);
      $stmt->bind_param("i", $booking_id);
      $stmt->execute();
      $booking = $stmt->get_result()->fetch_assoc();
      $stmt->close();

      // reload seats & classes ใหม่ (กรณีสถานะที่นั่งเปลี่ยน)
      $seats_stmt = $conn->prepare("SELECT seat_id, seat_number, is_booked FROM seats WHERE schedule_id=? ORDER BY seat_number");
      $seats_stmt->bind_param("i", $booking['schedule_id']);
      $seats_stmt->execute();
      $seats = $seats_stmt->get_result();
      $seats_stmt->close();

      $classes = $conn->query("SELECT class_id, class_name, price FROM classes ORDER BY class_id");
    } else {
      $err = "บันทึกไม่สำเร็จ: " . $conn->error;
    }
    $upd->close();
  }
}
?>
<style>
  body {
    padding-top: 70px;
    /* ปรับตามความสูง navbar */
    min-height: 100vh;
    margin: 0;
    background: linear-gradient(to right, #c3dbf0ff, #e5d1faff);
  }
</style>
<h4 class="mb-3">แก้ไขการจอง #<?= intval($booking['booking_id']) ?></h4>

<?php if ($err): ?><div class="alert alert-danger"><?= h($err) ?></div><?php endif; ?>
<?php if ($msg): ?><div class="alert alert-success"><?= h($msg) ?></div><?php endif; ?>

<div class="card mb-3">
  <div class="card-body">
    <div>ผู้จอง: <strong><?= h($booking['fullname']) ?></strong></div>
    <div>เที่ยว: <?= h($booking['origin_name']) ?> → <?= h($booking['dest_name']) ?></div>
    <div>ขบวน: <?= h($booking['train_number']) ?> (<?= h($booking['type']) ?>)</div>
    <div>วันที่: <?= h($booking['schedule_date']) ?> เวลา <?= h(substr($booking['departure_time'], 0, 5)) ?> - <?= h(substr($booking['arrival_time'], 0, 5)) ?></div>
    <div>ที่นั่งปัจจุบัน: <strong><?= h($booking['current_seat']) ?></strong></div>
  </div>
</div>

<form method="post" class="row g-3">
  <div class="col-md-4">
    <label class="form-label">สถานะ</label>
    <select class="form-select" name="status">
      <?php foreach (['Pending', 'Confirmed', 'Cancelled'] as $s): ?>
        <option value="<?= h($s) ?>" <?= $booking['status'] === $s ? 'selected' : ''; ?>><?= h($s) ?></option>
      <?php endforeach; ?>
    </select>
  </div>

  <div class="col-md-4">
    <label class="form-label">เปลี่ยนที่นั่ง</label>
    <select class="form-select" name="seat_id">
      <option value="">คงเดิม (<?= h($booking['current_seat']) ?>)</option>
      <?php while ($s = $seats->fetch_assoc()): ?>
        <option value="<?= intval($s['seat_id']) ?>"
          <?= $s['seat_id'] == $booking['seat_id'] ? 'selected' : ''; ?>
          <?= ($s['is_booked'] && $s['seat_id'] != $booking['seat_id']) ? 'disabled' : ''; ?>>
          <?= h($s['seat_number']) ?> <?= ($s['is_booked'] && $s['seat_id'] != $booking['seat_id']) ? '(จองแล้ว)' : ''; ?>
        </option>
      <?php endwhile; ?>
    </select>
  </div>

  <div class="col-md-4">
    <label class="form-label">ชั้นที่นั่ง</label>
    <select class="form-select" name="class_id">
      <?php while ($c = $classes->fetch_assoc()): ?>
        <option value="<?= intval($c['class_id']) ?>" <?= $c['class_id'] == $booking['class_id'] ? 'selected' : ''; ?>>
          <?= h($c['class_name']) ?> (<?= number_format($c['price'], 2) ?>)
        </option>
      <?php endwhile; ?>
    </select>
  </div>

  <div class="col-md-4">
    <label class="form-label">ราคา</label>
    <input class="form-control" type="number" step="0.01" name="price" value="<?= h($booking['price']) ?>" placeholder="120.00/180.00/250.00">
  </div>

  <div class="col-12">
    <button class="btn btn-primary">บันทึก</button>
    <a class="btn btn-secondary" href="bookings.php">กลับ</a>
  </div>
</form>

<?php include __DIR__ . "/../assets/footer.php"; ?>