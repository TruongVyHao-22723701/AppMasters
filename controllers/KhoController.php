<?php
require_once __DIR__ . '/../models/KhoModel.php';

class KhoController {
    private $m_kho;

    public function __construct($ket_noi) {
        $this->m_kho = new KhoModel($ket_noi);
    }

    public function hienThiDanhSachLo() {
        $danh_sach_lo = $this->m_kho->layTatCaLoSanPham();
        include __DIR__ . '/../views/layout/header.php';
        include __DIR__ . '/../views/layout/sidebar.php';
        include __DIR__ . '/../views/kho/nhapkho.php';
        include __DIR__ . '/../views/layout/footer.php';
    }
    
    public function hienThiFormThemLo() {
        $products = $this->m_kho->layTatCaSanPham();
        include __DIR__ . '/../views/layout/header.php';
        include __DIR__ . '/../views/layout/sidebar.php';
        include __DIR__ . '/../views/kho/themlo.php';
        include __DIR__ . '/../views/layout/footer.php';
    }
    
    public function xuLyThemLo() {
        $ma_lo = trim($_POST['ma_lo'] ?? '');
        $product_id = $_POST['product_id'] ?? null;
        $ten_san_pham = trim($_POST['ten_san_pham'] ?? '');
        $so_luong = intval($_POST['so_luong'] ?? 0);
        $ngay_kiem_tra = $_POST['ngay_kiem_tra'] ?: null;
        $trang_thai_qa = $_POST['trang_thai_qa'] ?? 'Chưa kiểm tra';
        $ghi_chu = trim($_POST['ghi_chu'] ?? '');
        $trang_thai = 'Chờ nhập';

        if ($ma_lo === '' || ($product_id === '' && $ten_san_pham === '')) {
            $_SESSION['thong_bao'] = 'Vui lòng nhập đầy đủ thông tin (mã lô và sản phẩm).';
            header('Location: index.php?hanh_dong=themLo');
            exit;
        }

        // if user provided product name but didn't select, create product (if not exists)
        if (empty($product_id) && $ten_san_pham !== '') {
            $existing = $this->m_kho->laySanPhamTheoTen($ten_san_pham);
            if ($existing) {
                $product_id = $existing['id'];
            } else {
                $product_id = $this->m_kho->taoSanPhamMoi($ten_san_pham);
            }
        }

        if ($this->m_kho->loTonTai($ma_lo)) {
            $_SESSION['thong_bao'] = 'Mã lô đã tồn tại.';
            header('Location: index.php?hanh_dong=themLo');
            exit;
        }

        $this->m_kho->themLoMoi([
            'ma_lo' => $ma_lo,
            'product_id' => $product_id,
            'so_luong' => $so_luong,
            'ngay_kiem_tra' => $ngay_kiem_tra,
            'trang_thai_qa' => $trang_thai_qa,
            'trang_thai' => $trang_thai,
            'ghi_chu' => $ghi_chu
        ]);

        $_SESSION['thong_bao'] = 'Đã thêm lô ' . $ma_lo;
        header('Location: index.php');
        exit;
    }

    public function layChiTietLoAjax() {
        $ma_lo = $_GET['ma_lo'] ?? '';
        $lo = $this->m_kho->layLoTheoMa($ma_lo);
        if (!$lo) {
            echo '<div class="alert alert-warning">Không tìm thấy lô</div>';
            return;
        }
        include __DIR__ . '/../views/kho/chitietnhapkho_fragment.php';
    }

    public function nhapKho() {
        if (!isset($_POST['ma_lo'])) {
            header('Location: index.php');
            exit;
        }
        $ma_lo = $_POST['ma_lo'];
        // Update to set 'Chờ xuất' so it shows in Xuất kho
        $this->m_kho->nhapKho($ma_lo);
        $_SESSION['thong_bao'] = 'Đã nhập kho lô ' . $ma_lo . ' (chuyển sang chờ xuất).';
        header('Location: index.php');
        exit;
    }

    public function xuatKho() {
        if (!isset($_POST['ma_lo'])) {
            header('Location: index.php?hanh_dong=hienThiXuatKho');
            exit;
        }
        $ma_lo = $_POST['ma_lo'];
        $nguoi = $_SESSION['nguoi_dung'] ?? 'Thủ kho';
        $this->m_kho->xuatKho($ma_lo, $nguoi);
        $_SESSION['thong_bao'] = 'Đã xuất kho lô ' . $ma_lo;
        header('Location: index.php?hanh_dong=hienThiXuatKho');
        exit;
    }

    public function xoaLo() {
        if (!isset($_POST['ma_lo'])) {
            header('Location: index.php');
            exit;
        }
        $ma_lo = $_POST['ma_lo'];
        $this->m_kho->xoaLoTheoMa($ma_lo);
        $_SESSION['thong_bao'] = 'Đã xóa lô ' . $ma_lo;
        $redirect = $_POST['redirect'] ?? null;
        if ($redirect) header('Location: index.php?hanh_dong=' . $redirect);
        else header('Location: index.php');
        exit;
    }

    public function hienThiDanhSachXuatKho() {
        $danh_sach_lo = $this->m_kho->layLoChoXuat();
        include __DIR__ . '/../views/layout/header.php';
        include __DIR__ . '/../views/layout/sidebar.php';
        include __DIR__ . '/../views/kho/xuatkho.php';
        include __DIR__ . '/../views/layout/footer.php';
    }

    public function dangNhap() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $_SESSION['nguoi_dung'] = $_POST['ten_dang_nhap'] ?? 'Thủ kho';
            header('Location: index.php');
            exit;
        }
        include __DIR__ . '/../views/auth/login.php';
    }

    public function dangXuat() {
        unset($_SESSION['nguoi_dung']);
        header('Location: index.php');
        exit;
    }
}
?>