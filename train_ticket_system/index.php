<?php include __DIR__ . "/assets/header.php"; ?>

<style>
  /* พื้นหลัง Section Hero */
  .hero {
    background: linear-gradient(135deg, #007bff, #6610f2);
    color: white;
    border-radius: 15px;
    padding: 4rem 2rem;
    text-align: center;
    box-shadow: 0 4px 15px rgba(0, 0, 0, 0.2);
    transition: transform 0.3s ease;
  }

  .hero:hover {
    transform: translateY(-5px);
  }

  /* Carousel */
  .carousel-inner img {
    border-radius: 12px;
    max-height: 420px;
    object-fit: cover;
  }

  .carousel {
    margin-bottom: 2rem;
    box-shadow: 0 4px 15px rgba(0, 0, 0, 0.25);
    border-radius: 12px;
    overflow: hidden;
  }

  /* ปุ่ม */
  .btn-custom {
    transition: all 0.3s ease;
  }

  .btn-custom:hover {
    transform: scale(1.05);
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.2);
  }

  /* Card */
  .card {
    border: none;
    border-radius: 15px;
    transition: transform 0.3s ease, box-shadow 0.3s ease;
  }

  .card:hover {
    transform: translateY(-7px);
    box-shadow: 0 8px 20px rgba(0, 0, 0, 0.15);
  }

  .card-body {
    text-align: center;
  }

  body {
    padding-top: 70px;
    min-height: 100vh;
    margin: 0;
    background: linear-gradient(to right, #c3dbf0ff, #e5d1faff);
  }
</style>

<div class="hero mb-5">

  <!-- 🔹 Carousel เริ่มตรงนี้ -->
  <div id="trainCarousel" class="carousel slide mb-4" data-bs-ride="carousel">
    <div class="carousel-inner">
      <div class="carousel-item active">
        <img src="images/1.png" class="d-block w-100" alt="ขบวนรถไฟ 1">
      </div>
      <div class="carousel-item">
        <img src="images/2.png" class="d-block w-100" alt="ขบวนรถไฟ 2">
      </div>
      <div class="carousel-item">
        <img src="images/3.png" class="d-block w-100" alt="ขบวนรถไฟ 3">
      </div>
    </div>
    <button class="carousel-control-prev" type="button" data-bs-target="#trainCarousel" data-bs-slide="prev">
      <span class="carousel-control-prev-icon"></span>
    </button>
    <button class="carousel-control-next" type="button" data-bs-target="#trainCarousel" data-bs-slide="next">
      <span class="carousel-control-next-icon"></span>
    </button>
  </div>
  <!-- 🔹 Carousel จบตรงนี้ -->

  <h1 class="display-5 fw-bold">🚆 ระบบขายตั๋วรถไฟ</h1>
  <p class="fs-5">ค้นหา-จองตั๋วสำหรับสถานี ยะลา, ปัตตานี, นราธิวาส พร้อมหน้าแอดมินจัดการข้อมูล</p>
  <a class="btn btn-light btn-lg btn-custom" href="/train_ticket_system/user/search.php">เริ่มค้นหาตั๋ว</a>
</div>

<div class="row g-4">
  <div class="col-md-4">
    <div class="card h-100">
      <div class="card-body">
        <h5 class="card-title">📝 สมัครสมาชิก</h5>
        <p class="card-text">ลงทะเบียนเพื่อจองตั๋วและดูประวัติการจองได้</p>
        <a href="/train_ticket_system/user/register.php" class="btn btn-outline-primary btn-custom">สมัคร</a>
      </div>
    </div>
  </div>

  <div class="col-md-4">
    <div class="card h-100">
      <div class="card-body">
        <h5 class="card-title">🔑 เข้าสู่ระบบ</h5>
        <p class="card-text">ล็อกอินเพื่อทำรายการจอง</p>
        <a href="/train_ticket_system/user/login.php" class="btn btn-outline-secondary btn-custom">ล็อกอิน</a>
      </div>
    </div>
  </div>

  <div class="col-md-4">
    <div class="card h-100">
      <div class="card-body">
        <h5 class="card-title">⚙️ แอดมิน</h5>
        <p class="card-text">แดชบอร์ดจัดการข้อมูล</p>
        <a href="/train_ticket_system/admin/login.php" class="btn btn-outline-dark btn-custom">เข้าสู่ระบบแอดมิน</a>
      </div>
    </div>
  </div>
</div>

<?php include __DIR__ . "/assets/footer.php"; ?>
