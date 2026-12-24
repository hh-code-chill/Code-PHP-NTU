<?php
  ob_start();
  require_once __DIR__.'/controller/PhongBanController.php';
  require_once __DIR__.'/controller/CongTrinhController.php';
  require_once __DIR__.'/controller/NhanVienController.php';
?>
<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Trang quản trị</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
  <link rel="stylesheet" href="index.css?v=<?= time() ?>">
</head>
<body>

  <!-- 1. HEADER: logo | tìm kiếm | tài khoản -->
  <header class="site-header text-white py-3">
    <div class="container-fluid">
      <div class="row align-items-center g-2">
        <div class="col-6 col-md-3">
          <a href="index.php" class="text-white text-decoration-none fs-4 fw-bold">
            <i class="bi bi-grid-1x2-fill me-2"></i>AdminPanel
          </a>
        </div>
        <div class="col-12 col-md-6 order-3 order-md-2">
          <form class="input-group" role="search">
            <input type="search" class="form-control" placeholder="Tìm sản phẩm, đơn hàng..." aria-label="Tìm kiếm">
            <button class="btn btn-light" type="submit"><i class="bi bi-search"></i> Tìm</button>
          </form>
        </div>
        <div class="col-6 col-md-3 order-2 order-md-3 text-end">
          <div class="dropdown">
            <button class="btn btn-outline-light dropdown-toggle" data-bs-toggle="dropdown">
              <i class="bi bi-person-circle me-1"></i>Quản trị viên
            </button>
            <ul class="dropdown-menu dropdown-menu-end">
              <li><a class="dropdown-item" href="#">Hồ sơ</a></li>
              <li><a class="dropdown-item" href="#">Đổi mật khẩu</a></li>
              <li><hr class="dropdown-divider"></li>
              <li><a class="dropdown-item text-danger" href="#">Đăng xuất</a></li>
            </ul>
          </div>
        </div>
      </div>
    </div>
  </header>

  <!-- 2. NAVIGATION BAR -->
  <nav class="navbar navbar-expand-md navbar-dark navbar-main">
    <div class="container-fluid">
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menu" aria-label="Mở menu">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse" id="menu">
        <ul class="navbar-nav gap-md-2">
          <li class="nav-item"><a class="nav-link active px-3" href="#">Trang chủ</a></li>
          <li class="nav-item"><a class="nav-link px-3" href="#">Sản phẩm</a></li>
          <li class="nav-item"><a class="nav-link px-3" href="#">Đơn hàng</a></li>
          <li class="nav-item"><a class="nav-link px-3" href="#">Khách hàng</a></li>
          <li class="nav-item"><a class="nav-link px-3" href="#">Báo cáo</a></li>
        </ul>
      </div>
    </div>
  </nav>

  <!-- 3. ASIDE 30% + CONTENT 70% -->
  <div class="container-fluid py-3 flex-grow-1">
    <div class="row g-3">
      <aside class="col-12 col-aside side">
        <div class="card mb-3">
          <div class="card-header fw-semibold">Danh mục quản lý</div>
          <div class="list-group list-group-flush">
            <a href="#" class="list-group-item list-group-item-action active"><i class="bi bi-speedometer2 me-2"></i>Tổng quan</a>
            <a href="index.php?action=phongban" class="list-group-item list-group-item-action"><i class="bi bi-tags me-2"></i>Danh mục phòng ban</a>
            <a href="index.php?action=congtrinh" class="list-group-item list-group-item-action"><i class="bi bi-box-seam me-2"></i>Danh mục công trình</a>
            <a href="index.php?action=nhanvien" class="list-group-item list-group-item-action"><i class="bi bi-receipt me-2"></i>Danh mục nhân viên</a>
            <a href="#" class="list-group-item list-group-item-action"><i class="bi bi-people me-2"></i>Người dùng</a>
            <a href="#" class="list-group-item list-group-item-action"><i class="bi bi-gear me-2"></i>Cài đặt</a>
          </div>
        </div>
      </aside>

      <main class="col-12 col-content">
        <div class="card">
          <?php
            $action = $_GET['action'] ?? 'home';
            $id = $_GET['id'] ?? '';
            $phongBanController = new PhongBanController();
            $congTrinhController = new CongTrinhController();
            $nhanVienController = new NhanVienController();
            switch ($action) {
              // --- PHÒNG BAN ---
              case 'phongban':
                $phongBanController->getAll();
                break;
              case 'addphongban':
                $phongBanController->insert();
                break;
              case 'editphongban':
                $phongBanController->getById($id);
                break;
              case 'updatephongban':
                $phongBanController->update();
                break;
              case 'deletephongban':
                $phongBanController->delete($id);
                break;

              // --- CÔNG TRÌNH ---
              case 'congtrinh':
                $congTrinhController->getAll();
                break;
              case 'addcongtrinh':
                $congTrinhController->insert();
                break;
              case 'editcongtrinh':
                $congTrinhController->getById($id);
                break;
              case 'updatecongtrinh':
                $congTrinhController->update();
                break;
              case 'deletecongtrinh':
                $congTrinhController->delete($id);
                break;
              // --- Nhan vien ---
              case 'nhanvien':
                $nhanVienController->getAll();
                break;
              case 'addnhanvien':
                $nhanVienController->insert();
                break;
              case 'editnhanvien':
                $nhanVienController->getById($id);
                break;
              case 'updatenhanvien':
                $nhanVienController->update();
                break;
              case 'deletenhanvien':
                $nhanVienController->delete($id);
                break;
            }
          ?>
        </div>
      </main>
    </div>
  </div>

  <!-- 4. FOOTER -->
  <footer class="site-header text-white text-center py-3">
    <small>© 2026 AdminPanel. Trang quản trị hệ thống.</small>
  </footer>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>