<div class="container-fluid">
  <div class="d-flex justify-content-between align-items-center">
    <h2>Nhập kho thành phẩm</h2>
    <div class="search-box">
      <input id="tim-kiem" class="form-control" placeholder="Tìm theo mã lô hoặc sản phẩm...">
    </div>
  </div>

  <div class="row mt-3">
    <div class="col-md-4">
      <div class="card shadow-sm rounded-3">
        <div class="card-header bg-primary text-white">Lô sản phẩm chờ nhập / đã nhập</div>
        <div class="card-body p-0">
          <ul id="danh-sach-lo" class="list-group list-group-flush">
            <?php foreach($danh_sach_lo as $lo): ?>
              <?php if($lo['trang_thai'] === 'Chờ nhập' || $lo['trang_thai'] === 'Đã nhập'): ?>
                <li class="list-group-item list-lo" data-ma-lo="<?= htmlspecialchars($lo['ma_lo']) ?>">
                  <div class="d-flex justify-content-between align-items-center">
                    <div>
                      <strong><?= htmlspecialchars($lo['ma_lo']) ?></strong><br>
                      <small><?= htmlspecialchars($lo['ten_san_pham']) ?></small>
                    </div>
                    <div>
                      <span class="badge bg-warning"><?= htmlspecialchars($lo['trang_thai']) ?></span>
                    </div>
                  </div>
                </li>
              <?php endif; ?>
            <?php endforeach; ?>
          </ul>
        </div>
      </div>
    </div>

    <div id="khung-chitiet" class="col-md-8">
      <div class="card shadow-sm rounded-3">
        <div class="card-body">
          <p class="text-muted">Chọn một lô sản phẩm để xem chi tiết biên bản kiểm tra...</p>
        </div>
      </div>
    </div>
  </div>
</div>