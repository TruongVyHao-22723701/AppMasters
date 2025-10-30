<?php
require_once "./models/ThongKeModel.php";

class ThongKeController {
    private $model;

    public function __construct($ket_noi) {
        $this->model = new ThongKeModel($ket_noi);
    }

    // Hiển thị danh sách thống kê
    public function hienThiThongKe() {
        $sort = $_GET['sort'] ?? null;
        $filter = $_GET['filter'] ?? null;

        $danh_sach_ton = $this->model->layDanhSachTonKho($sort, $filter);

        // Gọi view chính (có giao diện chung)
        include "./views/layout/header.php";
        include "./views/layout/sidebar.php";
        include "./views/thongke/thongke_tonkho.php";
        include "./views/layout/footer.php";
    }

    // Xuất báo cáo (Excel)
    public function xuatBaoCao() {
        $data = $this->model->layDanhSachTonKho();

        header("Content-Type: application/vnd.ms-excel");
        header("Content-Disposition: attachment; filename=baocao_tonkho.xls");

        echo "Mã NVL\tTên NVL\tLoại\tĐơn vị\tSố lượng tồn\n";
        foreach ($data as $row) {
            echo "{$row['ma_nl']}\t{$row['ten_nl']}\t{$row['loai']}\t{$row['don_vi']}\t{$row['so_luong_ton']}\n";
        }
        exit;
    }
}
?>
