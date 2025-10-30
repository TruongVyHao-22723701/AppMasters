<div class="container mt-4">
    <h3 class="mb-3">📊 Thống kê tồn kho</h3>

    <form method="get" class="d-flex mb-3">
        <input type="hidden" name="hanh_dong" value="thongKeTonKho">
        <select name="filter" class="form-select w-auto me-2">
            <option value="">-- Lọc theo loại --</option>
            <option value="Vải">Vải</option>
            <option value="Phụ liệu">Phụ liệu</option>
        </select>

        <select name="sort" class="form-select w-auto me-2">
            <option value="">-- Sắp xếp --</option>
            <option value="asc">Tăng dần</option>
            <option value="desc">Giảm dần</option>
        </select>

        <button type="submit" class="btn btn-primary">Lọc / Sắp xếp</button>
    </form>

    <table class="table table-bordered table-hover">
        <thead class="table-dark">
            <tr>
                <th>Mã NL</th>
                <th>Tên nguyên liệu</th>
                <th>Loại</th>
                <th>Đơn vị</th>
                <th>Số lượng tồn</th>
            </tr>
        </thead>
        <tbody>
            <?php if (!empty($danh_sach_ton)): ?>
                <?php foreach ($danh_sach_ton as $nl): ?>
                    <tr>
                        <td><?= htmlspecialchars($nl['ma_nl']) ?></td>
                        <td><?= htmlspecialchars($nl['ten_nl']) ?></td>
                        <td><?= htmlspecialchars($nl['loai']) ?></td>
                        <td><?= htmlspecialchars($nl['don_vi']) ?></td>
                        <td><?= htmlspecialchars($nl['so_luong_ton']) ?></td>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr><td colspan="5" class="text-center text-danger">Kho không có hàng hóa nào</td></tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>
