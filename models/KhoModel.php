<?php
class KhoModel {
    private $conn;
    private $bang_lo = 'lo_hang';
    private $bang_products = 'products';
    private $bang_inventory = 'inventory';
    private $bang_phieuxuat = 'phieu_xuat';

    public function __construct($ket_noi) {
        $this->conn = $ket_noi;
    }

    public function layTatCaSanPham() {
        $sql = "SELECT * FROM {$this->bang_products} ORDER BY id ASC";
        return $this->conn->query($sql)->fetchAll();
    }

    public function laySanPhamTheoTen($ten) {
        $sql = "SELECT * FROM {$this->bang_products} WHERE ten_san_pham = :ten LIMIT 1";
        $stm = $this->conn->prepare($sql);
        $stm->execute([':ten' => $ten]);
        return $stm->fetch();
    }

    public function taoSanPhamMoi($ten) {
        $sql = "INSERT INTO {$this->bang_products} (ten_san_pham) VALUES (:ten)";
        $stm = $this->conn->prepare($sql);
        $stm->execute([':ten' => $ten]);
        return $this->conn->lastInsertId();
    }
    
    public function layTatCaLoSanPham() {
        $sql = "SELECT l.*, p.ten_san_pham FROM {$this->bang_lo} l LEFT JOIN {$this->bang_products} p ON l.product_id = p.id ORDER BY l.id DESC";
        return $this->conn->query($sql)->fetchAll();
    }

    public function layLoTheoMa($ma_lo) {
        $sql = "SELECT l.*, p.ten_san_pham FROM {$this->bang_lo} l LEFT JOIN {$this->bang_products} p ON l.product_id = p.id WHERE l.ma_lo = :ma_lo LIMIT 1";
        $stm = $this->conn->prepare($sql);
        $stm->execute([':ma_lo' => $ma_lo]);
        return $stm->fetch();
    }

    public function loTonTai($ma_lo) {
        $sql = "SELECT COUNT(*) FROM {$this->bang_lo} WHERE ma_lo = :ma_lo";
        $stm = $this->conn->prepare($sql);
        $stm->execute([':ma_lo' => $ma_lo]);
        return $stm->fetchColumn() > 0;
    }

    public function themLoMoi($dulieu) {
        $sql = "INSERT INTO {$this->bang_lo} (ma_lo, product_id, so_luong, trang_thai_qa, ngay_kiem_tra, trang_thai, ghi_chu) VALUES
                (:ma_lo, :product_id, :so_luong, :trang_thai_qa, :ngay_kiem_tra, :trang_thai, :ghi_chu)";
        $stm = $this->conn->prepare($sql);
        return $stm->execute([
            ':ma_lo' => $dulieu['ma_lo'],
            ':product_id' => $dulieu['product_id'],
            ':so_luong' => $dulieu['so_luong'],
            ':trang_thai_qa' => $dulieu['trang_thai_qa'],
            ':ngay_kiem_tra' => $dulieu['ngay_kiem_tra'],
            ':trang_thai' => $dulieu['trang_thai'],
            ':ghi_chu' => $dulieu['ghi_chu'] ?? null
        ]);
    }

    public function nhapKho($ma_lo) {
        try {
            $this->conn->beginTransaction();
            $stmt = $this->conn->prepare("SELECT * FROM {$this->bang_lo} WHERE ma_lo = :ma_lo LIMIT 1");
            $stmt->execute([':ma_lo' => $ma_lo]);
            $lo = $stmt->fetch();
            if (!$lo) {
                $this->conn->rollBack();
                return false;
            }

            // set to Chờ xuất (so it appears on Xuất kho)
            $this->conn->prepare("UPDATE {$this->bang_lo} SET trang_thai='Chờ xuất', ngay_nhap=CURDATE() WHERE ma_lo=:ma_lo")
                ->execute([':ma_lo' => $ma_lo]);

            // update inventory: insert or increase
            $this->conn->prepare("INSERT INTO {$this->bang_inventory} (product_id, so_luong_ton) VALUES (:product_id, :so_luong)
                ON DUPLICATE KEY UPDATE so_luong_ton = so_luong_ton + VALUES(so_luong_ton)")
                ->execute([':product_id' => $lo['product_id'], ':so_luong' => $lo['so_luong']]);

            $this->conn->commit();
            return true;
        } catch (Exception $e) {
            $this->conn->rollBack();
            throw $e;
        }
    }

    public function xuatKho($ma_lo, $nguoi) {
        try {
            $this->conn->beginTransaction();
            $stmt = $this->conn->prepare("SELECT * FROM {$this->bang_lo} WHERE ma_lo = :ma_lo LIMIT 1");
            $stmt->execute([':ma_lo' => $ma_lo]);
            $lo = $stmt->fetch();
            if (!$lo) {
                $this->conn->rollBack();
                return false;
            }

            $this->conn->prepare("UPDATE {$this->bang_lo} SET trang_thai='Đã xuất', ngay_xuat=CURDATE() WHERE ma_lo=:ma_lo")
                ->execute([':ma_lo' => $ma_lo]);

            // reduce inventory
            $this->conn->prepare("UPDATE {$this->bang_inventory} SET so_luong_ton = GREATEST(so_luong_ton - :q, 0) WHERE product_id = :pid")
                ->execute([':q' => $lo['so_luong'], ':pid' => $lo['product_id']]);

            // save phieu_xuat
            $this->conn->prepare("INSERT INTO {$this->bang_phieuxuat} (ma_lo, nguoi_xuat) VALUES (:ma_lo, :nguoi)")
                ->execute([':ma_lo' => $ma_lo, ':nguoi' => $nguoi]);

            $this->conn->commit();
            return true;
        } catch (Exception $e) {
            $this->conn->rollBack();
            throw $e;
        }
    }

    public function xoaLoTheoMa($ma_lo) {
        $stm = $this->conn->prepare("DELETE FROM {$this->bang_lo} WHERE ma_lo = :ma_lo");
        return $stm->execute([':ma_lo' => $ma_lo]);
    }

    public function layLoChoXuat() {
        $sql = "SELECT l.*, p.ten_san_pham FROM {$this->bang_lo} l LEFT JOIN {$this->bang_products} p ON l.product_id = p.id
                WHERE l.trang_thai IN ('Chờ xuất','Đã xuất') ORDER BY l.id DESC";
        return $this->conn->query($sql)->fetchAll();
    }
}
?>