<div class="container-fluid">
  <div class="d-flex justify-content-between align-items-center">
    <h2>Xuất kho thành phẩm</h2>
    <div class="search-box">
      <input id="tim-kiem-xuat" class="form-control" placeholder="Tìm theo mã lô hoặc sản phẩm...">
    </div>
  </div>

  <div class="row mt-3">
    <div class="col-md-12">
      <div class="card shadow-sm rounded-3">
        <div class="card-header bg-danger text-white">Danh sách lô chờ xuất / đã xuất</div>
        <div class="card-body p-0">
          <table class="table table-striped table-hover align-middle mb-0">
            <thead class="table-dark">
              <tr>
                <th>Mã lô</th>
                <th>Tên sản phẩm</th>
                <th>Số lượng</th>
                <th>Trạng thái QA</th>
                <th>Ngày kiểm tra</th>
                <th>Trạng thái</th>
                <th class="text-center">Hành động</th>
              </tr>
            </thead>
            <tbody>
              <?php foreach ($danh_sach_lo as $lo): ?>
                <?php if ($lo['trang_thai'] === 'Chờ xuất' || $lo['trang_thai'] === 'Đã xuất'): ?>
                <tr>
                  <td><?= htmlspecialchars($lo['ma_lo']) ?></td>
                  <td><?= htmlspecialchars($lo['ten_san_pham']) ?></td>
                  <td><?= htmlspecialchars($lo['so_luong']) ?></td>
                  <td><?= htmlspecialchars($lo['trang_thai_qa']) ?></td>
                  <td><?= htmlspecialchars($lo['ngay_kiem_tra']) ?></td>
                  <td>
                    <?php if ($lo['trang_thai'] === 'Đã xuất'): ?>
                      <span class="badge bg-warning text-dark">Đã xuất</span>
                    <?php else: ?>
                      <span class="badge bg-warning text-dark">Chờ xuất</span>
                    <?php endif; ?>
                  </td>
                  <td class="text-center">
                    <div class="d-flex justify-content-center gap-2">
                      <?php if ($lo['trang_thai'] === 'Chờ xuất'): ?>
                        <form method="POST" action="index.php?hanh_dong=xuatKho" style="display:inline;">
                          <input type="hidden" name="ma_lo" value="<?= htmlspecialchars($lo['ma_lo']) ?>">
                          <input type="hidden" name="redirect" value="hienThiXuatKho">
                          <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Xuất kho lô <?= htmlspecialchars($lo['ma_lo']) ?>?')">📤 Xuất kho</button>
                        </form>
                      <?php else: ?>
                        <button class="btn btn-secondary btn-sm" disabled>Đã xuất</button>
                      <?php endif; ?>

                      <!-- Nút XÓA -->
                      <form method="POST" action="index.php?hanh_dong=xoaLo" style="display:inline;">
                        <input type="hidden" name="ma_lo" value="<?= htmlspecialchars($lo['ma_lo']) ?>">
                        <input type="hidden" name="redirect" value="hienThiXuatKho">
                        <button type="submit" class="btn btn-outline-danger btn-sm" onclick="return confirm('Bạn có chắc muốn xóa lô <?= htmlspecialchars($lo['ma_lo']) ?> không?')">🗑️ Xóa</button>
                      </form>
                    </div>
                  </td>
                </tr>
                <?php endif; ?>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>
</div>