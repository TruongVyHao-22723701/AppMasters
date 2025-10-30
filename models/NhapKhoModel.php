<?php
class NhapKhoModel {
    private $conn;

    public function __construct($conn) {
        $this->conn = $conn;
    }
    
    // Lấy danh sách các đơn đặt cần nhập kho
    public function layDanhSachDonDatCanNhap() {
        $sql = "SELECT ma_don, nha_cung_cap, ngay_dat, trang_thai 
                FROM don_dat_hang
                WHERE trang_thai = 'Chờ nhập kho'";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Lấy chi tiết 1 đơn đặt
    public function layChiTietDon($ma_don) {
        $sql = "SELECT d.ma_don, nl.ma_nl, nl.ten_nl, nl.loai, ddhct.so_luong, ddhct.don_gia, ddhct.ngay_nhap, d.nha_cung_cap
                FROM don_dat_hang_chi_tiet ddhct
                JOIN nguyen_lieu nl ON nl.ma_nl = ddhct.ma_nl
                JOIN don_dat_hang d ON d.ma_don = ddhct.ma_don
                WHERE d.ma_don = :ma_don";
        $stmt = $this->conn->prepare($sql);
        $stmt->bindParam(':ma_don', $ma_don);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Cập nhật kho + trạng thái đơn + lưu phiếu nhập
    public function nhapKho($ma_don) {
        try {
            $this->conn->beginTransaction();

            // Cập nhật số lượng tồn
            $sql = "UPDATE nguyen_lieu nl
                    JOIN don_dat_hang_chi_tiet ddhct ON nl.ma_nl = ddhct.ma_nl
                    SET nl.so_luong_ton = nl.so_luong_ton + ddhct.so_luong
                    WHERE ddhct.ma_don = :ma_don";
            $stmt = $this->conn->prepare($sql);
            $stmt->bindParam(':ma_don', $ma_don);
            $stmt->execute();

            // Cập nhật trạng thái đơn
            $sql2 = "UPDATE don_dat_hang SET trang_thai = 'Đã nhập kho' WHERE ma_don = :ma_don";
            $stmt2 = $this->conn->prepare($sql2);
            $stmt2->bindParam(':ma_don', $ma_don);
            $stmt2->execute();

            // Tạo phiếu nhập
            $sql3 = "INSERT INTO phieu_nhap (ma_don, ngay_nhap, nguoi_nhap) 
                     VALUES (:ma_don, NOW(), 'Thủ kho')";
            $stmt3 = $this->conn->prepare($sql3);
            $stmt3->bindParam(':ma_don', $ma_don);
            $stmt3->execute();

            $this->conn->commit();
            return true;
        } catch (Exception $e) {
            $this->conn->rollBack();
            return false;
        }
    }

    public function themNguyenLieuVaoDon($ten_nl, $loai, $so_luong, $nha_cung_cap, $ma_don = null) {
    try {
        $this->conn->beginTransaction();

        // Nếu ma_don = 'auto' hoặc rỗng -> tạo đơn mới (ma_don là INT AUTO_INCREMENT)
        if (empty($ma_don) || $ma_don === 'auto') {
            $sqlDon = "INSERT INTO don_dat_hang (nha_cung_cap, ngay_dat, trang_thai)
                       VALUES (:nha_cung_cap, NOW(), 'Chờ nhập kho')";
            $stmtDon = $this->conn->prepare($sqlDon);
            $stmtDon->bindParam(':nha_cung_cap', $nha_cung_cap);
            $stmtDon->execute();
            $ma_don = $this->conn->lastInsertId(); // lấy id mới (INT)
        } else {
            // Nếu truyền ma_don (số) nhưng chưa có trong DB -> báo lỗi
            $kiemtra = $this->conn->prepare("SELECT COUNT(*) FROM don_dat_hang WHERE ma_don = :ma_don");
            $kiemtra->bindParam(':ma_don', $ma_don);
            $kiemtra->execute();
            if ($kiemtra->fetchColumn() == 0) {
                throw new Exception("Mã đơn không tồn tại (ma_don={$ma_don})");
            }
        }

        // Thêm nguyên liệu mới vào bảng nguyen_lieu
        $sql1 = "INSERT INTO nguyen_lieu (ten_nl, loai, don_vi, so_luong_ton)
                 VALUES (:ten_nl, :loai, 'mét', 0)";
        $stmt1 = $this->conn->prepare($sql1);
        $stmt1->bindParam(':ten_nl', $ten_nl);
        $stmt1->bindParam(':loai', $loai);
        $stmt1->execute();
        $ma_nl = $this->conn->lastInsertId();

        // Thêm chi tiết vào don_dat_hang_chi_tiet (sử dụng ma_don là INT)
        $sql2 = "INSERT INTO don_dat_hang_chi_tiet (ma_don, ma_nl, so_luong, don_gia)
                 VALUES (:ma_don, :ma_nl, :so_luong, 0)";
        $stmt2 = $this->conn->prepare($sql2);
        $stmt2->bindParam(':ma_don', $ma_don);
        $stmt2->bindParam(':ma_nl', $ma_nl);
        $stmt2->bindParam(':so_luong', $so_luong);
        $stmt2->execute();

        $this->conn->commit();
        return true;
    } catch (Exception $e) {
        $this->conn->rollBack();
        // Tạm hiện lỗi để debug (bật khi cần, tắt ở production)
        echo "<pre>Lỗi SQL: " . $e->getMessage() . "</pre>";
        return false;
    }
}

 
}
?>
