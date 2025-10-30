<?php
require_once "./models/NhapKhoModel.php";

class NhapKhoController {
    private $model;

    public function __construct($conn) {
        $this->model = new NhapKhoModel($conn);
    }

    // ✅ Hiển thị danh sách đơn hàng cần nhập kho
    public function hienThiDanhSachDon() {
        $danh_sach_don = $this->model->layDanhSachDonDatCanNhap();

        include __DIR__ . "/../views/layout/header.php";
        include __DIR__ . "/../views/layout/sidebar.php";
        include __DIR__ . "/../views/nhapkho/nhapkho_danhsach.php";
        include __DIR__ . "/../views/layout/footer.php";
    }

    // ✅ Hiển thị chi tiết 1 đơn hàng nhập kho
    public function hienThiChiTiet($ma_don) {
        $chi_tiet = $this->model->layChiTietDon($ma_don);

        include __DIR__ . "/../views/layout/header.php";
        include __DIR__ . "/../views/layout/sidebar.php";
        include __DIR__ . "/../views/nhapkho/nhapkho_chitiet.php";
        include __DIR__ . "/../views/layout/footer.php";
    }

    // ✅ Xử lý khi người dùng nhấn nút "Nhập kho"
    public function xuLyNhapKho($ma_don) {
        $ketqua = $this->model->nhapKho($ma_don);

        $thong_bao = $ketqua 
            ? "✅ Nhập kho thành công! Dữ liệu đã được lưu." 
            : "❌ Lỗi kết nối! Vui lòng thử lại.";

        header("Location: index.php?hanh_dong=hienThiNhapKho&thong_bao=" . urlencode($thong_bao));
        exit;
    }

    // ✅ Xử lý thêm nguyên liệu mới vào danh sách
    public function themNguyenLieu() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $ma_don = trim($_POST['ma_don'] ?? '');
            $ten_nl = trim($_POST['ten_nl'] ?? '');
            $loai = trim($_POST['loai'] ?? '');
            $so_luong = intval($_POST['so_luong'] ?? 0);
            $nha_cung_cap = trim($_POST['nha_cung_cap'] ?? '');

            if (empty($ma_don) || empty($ten_nl) || $so_luong <= 0) {
                header("Location: index.php?hanh_dong=hienThiNhapKho&thong_bao=" . urlencode("❌ Dữ liệu không hợp lệ."));
                exit;
            }

            // Gọi model để thêm dữ liệu
            $ketqua = $this->model->themNguyenLieuVaoDon($ten_nl, $loai, $so_luong, $nha_cung_cap, $ma_don);

            if ($ketqua) {
                $thong_bao = "✅ Thêm nguyên liệu thành công!";
            } else {
                $thong_bao = "❌ Lỗi khi thêm nguyên liệu vào cơ sở dữ liệu!";
            }

            // 🔄 Sau khi thêm xong, quay lại danh sách nhập kho
            header("Location: index.php?hanh_dong=hienThiNhapKho&thong_bao=" . urlencode($thong_bao));
            exit;
        }
    }
    public function tuChoiNguyenLieu() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $ma_don = $_POST['ma_don'] ?? null;
            $ly_do = trim($_POST['ly_do'] ?? '');

            if (!$ma_don || empty($ly_do)) {
                header("Location: index.php?hanh_dong=hienThiNhapKho&thong_bao=" . urlencode("❌ Dữ liệu không hợp lệ. Vui lòng nhập lý do."));
                exit;
            }

            $ketqua = $this->model->tuChoiDonHang($ma_don, $ly_do);

            $thong_bao = $ketqua
                ? "✅ Đã từ chối đơn hàng #{$ma_don}!"
                : "❌ Lỗi kết nối hoặc đơn hàng không tồn tại!";

            // 🔄 Sau khi từ chối xong, quay lại danh sách nhập kho
            header("Location: index.php?hanh_dong=hienThiNhapKho&thong_bao=" . urlencode($thong_bao));
            exit;
        }
    }

    // ❌ Chức năng nhapKhoMotNguyenLieu (chỉ là stub để Router không lỗi)
    public function nhapKhoMotNguyenLieu() {
        header("Location: index.php?hanh_dong=hienThiNhapKho&thong_bao=" . urlencode("❌ Chức năng nhập kho từng nguyên liệu không khả dụng. Vui lòng sử dụng tính năng 'Nhập Kho Toàn Bộ' trong trang chi tiết đơn hàng."));
        exit;
    }
}
?>
