<div class="card shadow-sm rounded-3">
  <div class="card-header bg-success text-white">Chi tiết biên bản kiểm tra — Lô <?= htmlspecialchars($lo['ma_lo']) ?></div>
  <div class="card-body">
    <div class="row mb-2">
      <div class="col-md-6"><strong>Mã lô:</strong> <?= htmlspecialchars($lo['ma_lo']) ?></div>
      <div class="col-md-6"><strong>Người lập:</strong> QA Nguyễn Thị A</div>
    </div>
    <div class="row mb-3">
      <div class="col-md-6"><strong>Ngày kiểm tra:</strong> <?= htmlspecialchars($lo['ngay_kiem_tra']) ?></div>
      <div class="col-md-6"><strong>Trạng thái QA:</strong> <?= htmlspecialchars($lo['trang_thai_qa']) ?></div>
    </div>

    <table class="table table-bordered">
      <thead class="table-light">
        <tr><th>Mã SP</th><th>Tên sản phẩm</th><th>Số lượng đạt</th><th>Đơn vị</th></tr>
      </thead>
      <tbody>
        <tr>
          <td><?= htmlspecialchars($lo['ma_lo']) ?></td>
          <td><?= htmlspecialchars($lo['ten_san_pham']) ?></td>
          <td><?= htmlspecialchars($lo['so_luong']) ?></td>
          <td>Cái</td>
        </tr>
      </tbody>
    </table>

    <div class="d-flex justify-content-end">
  <?php if($lo['trang_thai'] === 'Chờ nhập'): ?>
    <form id="form-nhap" method="POST" action="index.php?hanh_dong=nhapKho" class="me-2">
      <input type="hidden" name="ma_lo" value="<?= htmlspecialchars($lo['ma_lo']) ?>">
      <button type="submit" class="btn btn-success" onclick="return confirm('Bạn có chắc muốn nhập kho lô <?= htmlspecialchars($lo['ma_lo']) ?>?')">Nhập kho</button>
    </form>

    <form id="form-xoa" method="POST" action="index.php?hanh_dong=xoaLo">
      <input type="hidden" name="ma_lo" value="<?= htmlspecialchars($lo['ma_lo']) ?>">
      <input type="hidden" name="redirect" value="hienThi">
      <button type="submit" class="btn btn-danger" onclick="return confirm('Bạn có chắc muốn xóa lô <?= htmlspecialchars($lo['ma_lo']) ?>?')">Xóa</button>
    </form>
  <?php endif; ?>

  <a href="index.php" class="btn btn-outline-secondary ms-2">Hủy</a>
</div>
  </div>
</div>