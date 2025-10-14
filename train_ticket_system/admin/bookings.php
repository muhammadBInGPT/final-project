<?php
require_once __DIR__ . "/../config/db.php";
require_admin();
include __DIR__ . "/../assets/header.php";


// ---------------------- ลบการจอง ----------------------
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    // คืนที่นั่งให้ว่างก่อน
    $conn->query("UPDATE seats 
                  SET is_booked = 0 
                  WHERE seat_id = (SELECT seat_id FROM bookings WHERE booking_id=$id)");
    // ลบ booking
    $conn->query("DELETE FROM bookings WHERE booking_id=$id");
    // กลับมาที่หน้า bookings.php โดยไม่ต้อง alert
    header("Location: bookings.php");
    exit;
}


// ---------------------- ดึงข้อมูลการจอง ----------------------
$sql = "SELECT b.booking_id, b.booking_date, b.status,
               u.fullname, u.email, u.phone,
               t.train_number, t.type,
               s.schedule_date, s.departure_time, s.arrival_time,
               o.station_name AS origin, d.station_name AS destination,
               c.class_name, b.price,
               st.seat_number
        FROM bookings b
        JOIN users u ON b.user_id = u.user_id
        JOIN schedules s ON b.schedule_id = s.schedule_id
        JOIN trains t ON s.train_id = t.train_id
        JOIN stations o ON s.origin_station = o.station_id
        JOIN stations d ON s.destination_station = d.station_id
        JOIN seats st ON b.seat_id = st.seat_id
        JOIN classes c ON b.class_id = c.class_id
        ORDER BY b.booking_date DESC";

$res = $conn->query($sql);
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
<h2 class="mt-4">รายการจอง (รายละเอียด)</h2>

<div class="table-responsive">
    <table class="table table-bordered table-striped table-hover">
        <thead class="table-dark">
            <tr>
                <th>ID</th>
                <th>ผู้ใช้</th>
                <th>ติดต่อ</th>
                <th>ขบวน</th>
                <th>ต้นทาง</th>
                <th>ปลายทาง</th>
                <th>วันเดินทาง</th>
                <th>เวลาออก</th>
                <th>เวลาถึง</th>
                <th>ชั้น</th>
                <th>ที่นั่ง</th>
                <th>ราคา</th>
                <th>สถานะ</th>
                <th>วัน/เวลาที่จอง</th>
                <th>จัดการ</th>
            </tr>
        </thead>
        <tbody>
            <?php while ($row = $res->fetch_assoc()): ?>
                <tr>
                    <td><?= $row['booking_id'] ?></td>
                    <td><?= htmlspecialchars($row['fullname']) ?></td>
                    <td>
                        Email:<?= htmlspecialchars($row['email']) ?><br>
                        Phone:<?= htmlspecialchars($row['phone']) ?>
                    </td>
                    <td><?= $row['train_number'] ?> (<?= $row['type'] ?>)</td>
                    <td><?= $row['origin'] ?></td>
                    <td><?= $row['destination'] ?></td>
                    <td><?= $row['schedule_date'] ?></td>
                    <td><?= $row['departure_time'] ?></td>
                    <td><?= $row['arrival_time'] ?></td>
                    <td><?= $row['class_name'] ?></td>
                    <td><?= $row['seat_number'] ?></td>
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
                        <a href="edit_booking.php?id=<?= $row['booking_id'] ?>" class="btn btn-sm btn-warning">แก้ไข</a>
                        <a href="bookings.php?delete=<?= $row['booking_id'] ?>"
                            onclick="return confirm('ยืนยันลบการจองนี้?')"
                            class="btn btn-sm btn-danger">ลบ</a>
                    </td>
                </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</div>

<?php include __DIR__ . "/../assets/footer.php"; ?>