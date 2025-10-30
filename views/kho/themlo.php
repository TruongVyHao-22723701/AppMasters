<div class="container">
  <h2>Thêm lô mới</h2>
  <div class="card mt-3 shadow-sm rounded-3">
    <div class="card-body">
      <form method="POST" action="index.php?hanh_dong=themLo">
        <div class="mb-3">
          <label class="form-label">Mã lô</label>
          <input name="ma_lo" class="form-control" required>
        </div>
        <div class="mb-3">
          <label class="form-label">Chọn sản phẩm (hoặc nhập mới)</label>
          <select name="product_id" class="form-select mb-2">
            <option value="">-- Chọn sản phẩm --</option>
            <?php foreach($products as $p): ?>
              <option value="<?= htmlspecialchars($p['id']) ?>"><?= htmlspecialchars($p['ten_san_pham']) ?></option>
            <?php endforeach; ?>
          </select>
          <input name="ten_san_pham" class="form-control" placeholder="Hoặc nhập tên sản phẩm mới (ví dụ: Áo mới)">
        </div>
        <div class="mb-3">
          <label class="form-label">Số lượng</label>
          <input name="so_luong" type="number" class="form-control" required>
        </div>
        <div class="mb-3">
          <label class="form-label">Ngày kiểm tra</label>
          <input name="ngay_kiem_tra" type="date" class="form-control">
        </div>
        <div class="mb-3">
          <label class="form-label">Trạng thái QA</label>
          <select name="trang_thai_qa" class="form-select">
            <option>Chưa kiểm tra</option>
            <option>Đạt</option>
            <option>Không đạt</option>
          </select>
        </div>

        <div class="mb-3">
          <label class="form-label">Ghi chú</label>
          <textarea name="ghi_chu" class="form-control" rows="3" placeholder="Ghi chú thêm về lô (tuỳ chọn)"></textarea>
        </div>

        <button class="btn btn-primary">Lưu lô mới</button>
      </form>
    </div>
  </div>
</div>