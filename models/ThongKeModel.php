<?php
class ThongKeModel {
    private $conn;

    public function __construct($conn) {
        $this->conn = $conn; // Đây là đối tượng PDO
    }

    public function layDanhSachTonKho($sort = null, $filter = null) {
        $sql = "SELECT ma_nl, ten_nl, loai, don_vi, so_luong_ton FROM nguyen_lieu";

        // Xử lý điều kiện lọc (nếu có)
        if ($filter) {
            $sql .= " WHERE loai = :filter";
        }

        // Xử lý sắp xếp
        if ($sort === "asc") {
            $sql .= " ORDER BY so_luong_ton ASC";
        } elseif ($sort === "desc") {
            $sql .= " ORDER BY so_luong_ton DESC";
        }

        $stmt = $this->conn->prepare($sql);

        // Gán giá trị cho biến lọc nếu có
        if ($filter) {
            $stmt->bindParam(':filter', $filter, PDO::PARAM_STR);
        }

        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
?>
