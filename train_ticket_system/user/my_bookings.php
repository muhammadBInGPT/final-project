<?php
require_once __DIR__ . "/../config/db.php";
require_user();
include __DIR__ . "/../assets/header.php";

$user_id = $_SESSION['user_id'];

// ✅ ถ้ายกเลิก
if (isset($_GET['cancel'])) {
  $booking_id = (int)$_GET['cancel'];

  $check = $conn->prepare("SELECT seat_id FROM bookings WHERE booking_id=? AND user_id=?");
  $check->bind_param("ii", $booking_id, $user_id);
  $check->execute();
  $b = $check->get_result()->fetch_assoc();

  if ($b) {
    $conn->begin_transaction();
    try {
      $del = $conn->prepare("DELETE FROM bookings WHERE booking_id=?");
      $del->bind_param("i", $booking_id);
      $del->execute();

      $upd = $conn->prepare("UPDATE seats SET is_booked=0, booked_by=NULL WHERE seat_id=?");
      $upd->bind_param("i", $b['seat_id']);
      $upd->execute();

      $conn->commit();
      echo "<div class='alert alert-success'>✅ ยกเลิกการจองเรียบร้อยแล้ว</div>";
    } catch (Exception $e) {
      $conn->rollback();
      echo "<div class='alert alert-danger'>❌ เกิดข้อผิดพลาด: " . $e->getMessage() . "</div>";
    }
  } else {
    echo "<div class='alert alert-danger'>❌ ไม่พบข้อมูลการจองนี้</div>";
  }
}

// ✅ ดึงการจองทั้งหมด
$sql = "SELECT b.booking_id, b.booking_date, b.status, b.price,
               s.schedule_date, s.departure_time, s.arrival_time,
               o.station_name AS origin_name, d.station_name AS destination_name,
               t.train_number, c.class_name, st.seat_number
        FROM bookings b
        JOIN schedules s ON b.schedule_id = s.schedule_id
        JOIN stations o ON s.origin_station = o.station_id
        JOIN stations d ON s.destination_station = d.station_id
        JOIN trains t ON s.train_id = t.train_id
        JOIN classes c ON b.class_id = c.class_id
        JOIN seats st ON b.seat_id = st.seat_id
        WHERE b.user_id = ?
        ORDER BY b.booking_date DESC";

$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$res = $stmt->get_result();
?>

<style>
  .table-custom {
    background: #fff;
    border-radius: 12px;
    overflow: hidden;
    box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
  }

  .table-custom thead {
    background: linear-gradient(135deg, #007bff, #6610f2);
    color: #fff;
  }

  .table-custom tbody tr:hover {
    background: #f9f9ff;
    transition: 0.2s;
  }

  .btn-cancel {
    background: #dc3545;
    color: #fff;
    border: none;
    padding: 4px 10px;
    border-radius: 6px;
    transition: all 0.3s ease;
  }

  .btn-cancel:hover {
    background: #bb2d3b;
    transform: scale(1.05);
  }

  body {
    padding-top: 70px;
    /* ปรับตามความสูง navbar */
    min-height: 100vh;
    margin: 0;
    background: linear-gradient(to right, #c3dbf0ff, #e5d1faff);
  }
</style>

<h2 class="mt-4 mb-3">📋 การจองของฉัน</h2>

<div class="card p-3 table-custom">
  <div class="table-responsive">
    <table class="table align-middle">
      <thead>
        <tr>
          <th>ID</th>
          <th>ขบวน</th>
          <th>เส้นทาง</th>
          <th>วันเดินทาง</th>
          <th>เวลาออก</th>
          <th>เวลาถึง</th>
          <th>ชั้น</th>
          <th>ที่นั่ง</th>
          <th>ราคา</th>
          <th>สถานะ</th>
          <th>วันที่จอง</th>
          <th>จัดการ</th>
        </tr>
      </thead>
      <tbody>
        <?php if ($res->num_rows === 0): ?>
          <tr>
            <td colspan="12" class="text-center">❌ ยังไม่มีการจอง</td>
          </tr>
        <?php else: ?>
          <?php while ($row = $res->fetch_assoc()): ?>
            <tr>
              <td><?= $row['booking_id'] ?></td>
              <td><?= htmlspecialchars($row['train_number']) ?></td>
              <td><?= htmlspecialchars($row['origin_name']) ?> → <?= htmlspecialchars($row['destination_name']) ?></td>
              <td><?= $row['schedule_date'] ?></td>
              <td><?= $row['departure_time'] ?></td>
              <td><?= $row['arrival_time'] ?></td>
              <td><?= htmlspecialchars($row['class_name']) ?></td>
              <td><?= htmlspecialchars($row['seat_number']) ?></td>
              <td><?= number_format($row['price'], 2) ?> บาท</td>
              <td>
                <?php if ($row['status'] == "Confirmed"): ?>
                  <span class="badge bg-success"><?= $row['status'] ?></span>
                <?php elseif ($row['status'] == "Pending"): ?>
                  <span class="badge bg-warning text-dark"><?= $row['status'] ?></span>
                <?php else: ?>
                  <span class="badge bg-danger"><?= $row['status'] ?></span>
                <?php endif; ?>
              </td>
              <td><?= $row['booking_date'] ?></td>
              <td>
                <a href="my_bookings.php?cancel=<?= $row['booking_id'] ?>"
                  onclick="return confirm('คุณต้องการยกเลิกการจองนี้หรือไม่?')"
                  class="btn-cancel btn-sm">ยกเลิก</a>
              </td>
            </tr>
          <?php endwhile; ?>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>

<?php include __DIR__ . "/../assets/footer.php"; ?>