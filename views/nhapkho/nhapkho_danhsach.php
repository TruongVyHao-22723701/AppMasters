<div class="container mt-4">
  <h3 class="mb-4 fw-bold text-primary">
    📥 Danh sách đơn hàng chờ nhập kho
  </h3>

  <!-- Nút mở form thêm nguyên liệu -->
  <button class="btn btn-primary mb-3 shadow-sm" data-bs-toggle="collapse" data-bs-target="#formThemNL">
    Thêm nguyên liệu
  </button>

  <!-- Form thêm nguyên liệu -->
  <div id="formThemNL" class="collapse mb-4">
    <div class="card border-0 shadow-sm">
      <div class="card-body">
        <h5 class="card-title mb-3 text-primary fw-semibold">Thêm nguyên liệu mới</h5>

        <form action="index.php?hanh_dong=themNguyenLieu" method="POST">
          <div class="row g-3">

            <!-- Mã đơn: để hệ thống tự tạo (vì cột là AUTO_INCREMENT INT) -->
            <div class="col-md-3">
              <label class="form-label fw-semibold">Mã đơn</label>
              <input type="text" class="form-control bg-light" value="" readonly>
              <input type="hidden" name="ma_don" value="auto">
            </div>

            <div class="col-md-3">
              <label class="form-label fw-semibold">Tên nguyên liệu</label>
              <input type="text" name="ten_nl" class="form-control" required>
            </div>

            <div class="col-md-2">
              <label class="form-label fw-semibold">Loại</label>
              <input type="text" name="loai" class="form-control" required>
            </div>

            <div class="col-md-2">
              <label class="form-label fw-semibold">Số lượng</label>
              <input type="number" name="so_luong" class="form-control" required min="1">
            </div>

            <div class="col-md-2">
              <label class="form-label fw-semibold">Nhà cung cấp</label>
              <input type="text" name="nha_cung_cap" class="form-control" required>
            </div>
          </div>

          <div class="text-end mt-3">
            <button type="submit" class="btn btn-success px-4 shadow-sm">
              Lưu nguyên liệu
            </button>
          </div>
        </form>
      </div>
    </div>
  </div>

  <!-- Bảng danh sách đơn hàng -->
  <div class="card border-0 shadow-sm">
    <div class="card-body p-0">
      <table class="table table-hover align-middle mb-0">
        <thead class="table-dark">
          <tr>
            <th class="text-center">Mã đơn</th>
            <th>Nhà cung cấp</th>
            <th>Ngày đặt</th>
            <th>Trạng thái</th>
            <th class="text-center" style="width: 180px;">Hành động</th>
          </tr>
        </thead>
        <tbody>
          <?php if (!empty($danh_sach_don)): ?>
            <?php foreach ($danh_sach_don as $don): ?>
              <tr>
                <td class="text-center fw-semibold"><?= htmlspecialchars($don['ma_don']) ?></td>
                <td><?= htmlspecialchars($don['nha_cung_cap']) ?></td>
                <td><?= htmlspecialchars($don['ngay_dat']) ?></td>
                <td>
                  <?php 
                    $trang_thai = strtolower($don['trang_thai']);
                    if ($trang_thai === 'chờ nhập kho'): ?>
                      <span class="badge bg-warning text-dark px-3 py-2">Chờ nhập kho</span>
                  <?php elseif ($trang_thai === 'đã nhập kho'): ?>
                      <span class="badge bg-success px-3 py-2">Đã nhập kho</span>
                  <?php elseif ($trang_thai === 'từ chối'): ?>
                      <span class="badge bg-danger px-3 py-2">Từ chối</span>
                  <?php else: ?>
                      <span class="badge bg-secondary px-3 py-2"><?= htmlspecialchars($don['trang_thai']) ?></span>
                  <?php endif; ?>
                </td>
                <td class="text-center">
                  <a href="index.php?hanh_dong=chiTietNhapKho&ma_don=<?= $don['ma_don'] ?>" 
                     class="btn btn-primary btn-sm me-1 shadow-sm">
                    Chi tiết
                  </a>
                  <button class="btn btn-danger btn-sm shadow-sm" 
                          data-bs-toggle="modal" 
                          data-bs-target="#tuChoiModal" 
                          data-ma-don="<?= $don['ma_don'] ?>">
                   Từ chối
                  </button>
                </td>
              </tr>
            <?php endforeach; ?>
          <?php else: ?>
            <tr>
              <td colspan="5" class="text-center text-muted py-3">
                Không có đơn hàng nào chờ nhập kho.
              </td>
            </tr>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>

<!-- Modal nhập lý do từ chối -->
<div class="modal fade" id="tuChoiModal" tabindex="-1">
  <div class="modal-dialog">
    <form method="post" action="index.php?hanh_dong=tuChoiNguyenLieu" class="modal-content shadow-lg border-0 rounded-3">
      <div class="modal-header bg-danger text-white">
        <h5 class="modal-title">Nhập lý do từ chối</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <input type="hidden" name="ma_don" id="modalMaDon">
        <div class="mb-3">
          <label class="form-label fw-semibold">Lý do:</label>
          <textarea name="ly_do" class="form-control" rows="3" placeholder="Nhập lý do..." required></textarea>
        </div>
      </div>
      <div class="modal-footer bg-light">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Hủy</button>
        <button type="submit" class="btn btn-danger px-4">Xác nhận</button>
      </div>
    </form>
  </div>
</div>

<!-- Script truyền dữ liệu vào modal -->
<script>
  const modal = document.getElementById('tuChoiModal');
  modal.addEventListener('show.bs.modal', event => {
    const button = event.relatedTarget;
    document.getElementById('modalMaDon').value = button.getAttribute('data-ma-don');
  });
</script>
