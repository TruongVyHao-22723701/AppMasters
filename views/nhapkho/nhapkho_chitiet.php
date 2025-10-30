<div class="container mt-4">
  <h3>📦 Chi tiết đơn hàng #<?= htmlspecialchars($chi_tiet[0]['ma_don']) ?></h3>

  <?php if (!empty($_GET['thong_bao'])): ?>
    <div class="alert alert-info mt-3"><?= htmlspecialchars($_GET['thong_bao']) ?></div>
  <?php endif; ?>

  <!-- Bảng danh sách nguyên liệu -->
  <table class="table table-bordered mt-3">
    <thead class="table-dark">
      <tr>
        <th>Mã nguyên liệu</th>
        <th>Tên nguyên liệu</th>
        <th>Loại</th>
        <th>Số lượng</th>
        <th>Nhà cung cấp</th>
        <th style="width: 180px;">Hành động</th>
      </tr>
    </thead>
    <tbody>
      <?php foreach($chi_tiet as $ct): ?>
        <tr>
          <td><?= $ct['ma_nl'] ?></td>
          <td><?= $ct['ten_nl'] ?></td>
          <td><?= $ct['loai'] ?></td>
          <td><?= $ct['so_luong'] ?></td>
          <td><?= $ct['nha_cung_cap'] ?></td>
          <td>
            <!-- Nút nhập kho -->
            <form method="post" action="index.php?hanh_dong=nhapKhoMotNL" class="d-inline">
              <input type="hidden" name="ma_don" value="<?= $ct['ma_don'] ?>">
              <input type="hidden" name="ma_nl" value="<?= $ct['ma_nl'] ?>">
              <button type="submit" class="btn btn-success btn-sm">Nhập Kho</button>
            </form>

            <!-- Nút từ chối -->
            <button class="btn btn-danger btn-sm" 
                    data-bs-toggle="modal" 
                    data-bs-target="#tuChoiModal" 
                    data-ma-nl="<?= $ct['ma_nl'] ?>" 
                    data-ma-don="<?= $ct['ma_don'] ?>">
              Từ Chối
            </button>
          </td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</div>

<!-- Modal nhập lý do từ chối -->
<div class="modal fade" id="tuChoiModal" tabindex="-1">
  <div class="modal-dialog">
    <form method="post" action="index.php?hanh_dong=tuChoiNguyenLieu" class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Nhập lý do từ chối</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <input type="hidden" name="ma_don" id="modalMaDon">
        <input type="hidden" name="ma_nl" id="modalMaNL">
        <div class="mb-3">
          <label class="form-label">Lý do:</label>
          <textarea name="ly_do" class="form-control" required></textarea>
        </div>
      </div>
      <div class="modal-footer">
        <button type="submit" class="btn btn-danger">Xác nhận từ chối</button>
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
    document.getElementById('modalMaNL').value = button.getAttribute('data-ma-nl');
  });
</script>
