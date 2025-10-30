<?php
session_start();
require_once "./config/ketnoi.php";
require_once "./controllers/KhoController.php";

// 🔹 Khởi tạo kết nối DB
$ket_noi = (new KetNoi())->layKetNoi();

// 🔹 Xác định hành động
$hanh_dong = $_GET['hanh_dong'] ?? 'hienThi';

// 🔹 Auto load controller khi cần
function taiController($ten_file, $class_name, $ket_noi) {
    $duong_dan = "./controllers/$ten_file.php";
    if (file_exists($duong_dan)) {
        require_once $duong_dan;
        return new $class_name($ket_noi);
    } else {
        die("❌ Không tìm thấy controller: $duong_dan");
    }
}

// 🔹 Mặc định controller kho
$controller = new KhoController($ket_noi);

// ==================== ROUTER ====================
switch ($hanh_dong) {
    // ---------- LÔ HÀNG ----------
    case 'themLo':
        ($_SERVER['REQUEST_METHOD'] === 'POST')
            ? $controller->xuLyThemLo()
            : $controller->hienThiFormThemLo();
        break;

    case 'xoaLo':
        $controller->xoaLo();
        break;

    case 'hienThi':
        $controller->hienThiDanhSachLo();
        break;

    case 'xemChiTiet':
        $controller->layChiTietLoAjax();
        break;

    // ---------- XUẤT KHO ----------
    case 'xuatKho':
        $controller->xuatKho();
        break;

    case 'hienThiXuatKho':
        $controller->hienThiDanhSachXuatKho();
        break;

    // ---------- ĐĂNG NHẬP / ĐĂNG XUẤT ----------
    case 'dangNhap':
        $controller->dangNhap();
        break;

    case 'dangXuat':
        $controller->dangXuat();
        break;

    // ---------- THỐNG KÊ ----------
    case 'thongKeTonKho':
        $controllerThongKe = taiController("ThongKeController", "ThongKeController", $ket_noi);
        $controllerThongKe->hienThiThongKe();
        break;

    case 'xuatBaoCao':
        $controllerThongKe = taiController("ThongKeController", "ThongKeController", $ket_noi);
        $controllerThongKe->xuatBaoCao();
        break;

    // ---------- NHẬP KHO ----------
    case 'hienThiNhapKho':
        $controllerNhapKho = taiController("NhapKhoController", "NhapKhoController", $ket_noi);
        $controllerNhapKho->hienThiDanhSachDon();
        break;

    case 'chiTietNhapKho':
        $controllerNhapKho = taiController("NhapKhoController", "NhapKhoController", $ket_noi);
        $ma_don = $_GET['ma_don'] ?? null;
        if ($ma_don) {
            $controllerNhapKho->hienThiChiTiet($ma_don);
        } else {
            die("Thiếu mã đơn hàng khi xem chi tiết nhập kho.");
        }
        break;

    case 'themNguyenLieu':
        $controllerNhapKho = taiController("NhapKhoController", "NhapKhoController", $ket_noi);
        $controllerNhapKho->themNguyenLieu();
        break;

    case 'nhapKhoMotNL':
        $controllerNhapKho = taiController("NhapKhoController", "NhapKhoController", $ket_noi);
        $controllerNhapKho->nhapKhoMotNguyenLieu();
        break;

    case 'tuChoiNguyenLieu':
        $controllerNhapKho = taiController("NhapKhoController", "NhapKhoController", $ket_noi);
        $controllerNhapKho->tuChoiNguyenLieu();
        break;

    // ---------- MẶC ĐỊNH ----------
    default:
        $controller->hienThiDanhSachLo();
        break;
}
?>
