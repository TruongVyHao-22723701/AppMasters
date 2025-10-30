<div class="d-flex">
  <nav id="sidebar" class="sidebar bg-navy">
    <div class="sidebar-header text-white p-3 d-flex justify-content-between align-items-center">
      <div>
        <h5 class="mb-0">📦 Quản lý kho</h5>
      </div>
      <button id="btn-toggle" class="btn btn-sm btn-light">☰</button>
    </div>
    <ul class="list-unstyled components p-2">
      <li><a href="index.php">🏠 Trang chủ</a></li>
      <li><a href="index.php?hanh_dong=hienThi">📥 Nhập kho</a></li>
      <li><a href="index.php?hanh_dong=hienThiXuatKho">📤 Xuất kho</a></li>
      <li><a href="index.php?hanh_dong=themLo">➕ Thêm lô mới</a></li>
      <li><a href="index.php?hanh_dong=hienThiNhapKho">📥 Nhập kho nguyên liệu</a></li>
      <li><a href="index.php?hanh_dong=thongKeTonKho">📊 Thống kê tồn kho</a></li>
      <!-- <li><a href="index.php?hanh_dong=dangNhap">🔐 Đăng nhập</a></li> -->
    </ul>
  </nav>

  <div id="noi-dung" class="flex-fill p-4">
    <?php if(!empty($thong_bao)): ?>
      <div class="alert alert-success"><?= htmlspecialchars($thong_bao) ?></div>
    <?php endif; ?>