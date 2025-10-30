<?php
// config/ketnoi.php
class KetNoi {
    private $host = 'localhost';
    private $db = 'xuongmaymac';
    private $user = 'root';
    private $pass = '';

    public function layKetNoi() {
        try {
            $conn = new PDO("mysql:host={$this->host};dbname={$this->db};charset=utf8mb4", $this->user, $this->pass);
            $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            // set default fetch mode
            $conn->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
            return $conn;
        } catch (PDOException $e) {
            echo "Lỗi kết nối DB: " . $e->getMessage();
            exit;
        }
    }
}
?>