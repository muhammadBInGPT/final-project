<?php
require_once __DIR__ . "/../config/db.php";
require_admin(); // บังคับให้เข้าหน้านี้ได้เฉพาะ admin

// เพิ่มแอดมินใหม่
if (isset($_POST['add'])) {
    $fullname = $_POST['fullname'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $password = password_hash($_POST['password'], PASSWORD_BCRYPT);
    $role = "admin";

    $stmt = $conn->prepare("INSERT INTO users (fullname, email, password, phone, role) VALUES (?,?,?,?,?)");
    $stmt->bind_param("sssss", $fullname, $email, $password, $phone, $role);
    $stmt->execute();
    $stmt->close();
    header("Location: manage_admins.php");
    exit;
}

// รีเซ็ตรหัสผ่าน
if (isset($_POST['reset'])) {
    $id = $_POST['user_id'];
    $newPassword = password_hash($_POST['new_password'], PASSWORD_BCRYPT);

    $stmt = $conn->prepare("UPDATE users SET password=? WHERE user_id=?");
    $stmt->bind_param("si", $newPassword, $id);
    $stmt->execute();
    $stmt->close();
    header("Location: manage_admins.php");
    exit;
}

// สลับ role (admin ↔ user)
if (isset($_GET['toggle'])) {
    $id = intval($_GET['toggle']);
    $res = $conn->query("SELECT role FROM users WHERE user_id=$id");
    if ($res && $row = $res->fetch_assoc()) {
        $newRole = ($row['role'] === 'admin') ? 'user' : 'admin';
        $stmt = $conn->prepare("UPDATE users SET role=? WHERE user_id=?");
        $stmt->bind_param("si", $newRole, $id);
        $stmt->execute();
        $stmt->close();
    }
    header("Location: manage_admins.php");
    exit;
}

// ดึงรายชื่อทั้งหมด
$result = $conn->query("SELECT user_id, fullname, email, phone, role FROM users");

include __DIR__ . "/../assets/header.php";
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
<h2 class="mt-4">จัดการผู้ใช้ & แอดมิน</h2>

<table class="table table-bordered">
    <thead>
        <tr>
            <th>ID</th>
            <th>ชื่อ</th>
            <th>Email</th>
            <th>เบอร์โทร</th>
            <th>สิทธิ์</th>
            <th>จัดการ</th>
        </tr>
    </thead>
    <tbody>
        <?php while ($row = $result->fetch_assoc()): ?>
            <tr>
                <td><?= $row['user_id'] ?></td>
                <td><?= htmlspecialchars($row['fullname']) ?></td>
                <td><?= htmlspecialchars($row['email']) ?></td>
                <td><?= htmlspecialchars($row['phone']) ?></td>
                <td>
                    <span class="badge <?= $row['role'] === 'admin' ? 'bg-warning text-dark' : 'bg-secondary' ?>">
                        <?= $row['role'] ?>
                    </span>
                </td>
                <td>
                    <!-- ปุ่มสลับ role -->
                    <a href="manage_admins.php?toggle=<?= $row['user_id'] ?>"
                        class="btn btn-sm btn-info">
                        เปลี่ยนเป็น <?= $row['role'] === 'admin' ? 'user' : 'admin' ?>
                    </a>

                    <!-- ปุ่ม reset password -->
                    <form method="post" style="display:inline-block;">
                        <input type="hidden" name="user_id" value="<?= $row['user_id'] ?>">
                        <input type="password" name="new_password" placeholder="รหัสใหม่" required>
                        <button type="submit" name="reset" class="btn btn-sm btn-warning">เปลี่ยนรหัส</button>
                    </form>

                    <!-- ปุ่มลบ -->
                    <a href="manage_admins.php?delete=<?= $row['user_id'] ?>"
                        onclick="return confirm('ยืนยันการลบผู้ใช้นี้หรือไม่?')"
                        class="btn btn-sm btn-danger">ลบ</a>
                </td>
            </tr>
        <?php endwhile; ?>
    </tbody>
</table>

<hr>

<h4>เพิ่มแอดมินใหม่</h4>
<form method="post">
    <input type="text" name="fullname" placeholder="ชื่อเต็ม" required class="form-control mb-2">
    <input type="email" name="email" placeholder="Email" required class="form-control mb-2">
    <input type="text" name="phone" placeholder="เบอร์โทร" class="form-control mb-2">
    <input type="password" name="password" placeholder="รหัสผ่าน" required class="form-control mb-2">
    <button type="submit" name="add" class="btn btn-success">เพิ่มแอดมิน</button>
</form>

<?php include __DIR__ . "/../assets/footer.php"; ?>