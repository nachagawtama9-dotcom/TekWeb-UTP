<?php
class Database {
    public $db;
    private $host = "localhost";
    private $username = "root";
    private $password = "";
    private $database = "toko_actionfigure";

    public function __construct() {
        try {
            $this->db = new mysqli($this->host, $this->username, $this->password, $this->database);
            if ($this->db->connect_error) {
                echo "Gagal terkoneksi ke database.";
                exit();
                }
            $this->createTable();
            } catch (mysqli_sql_exception $e) {
                echo "Kesalahan terjadi pada database.";
                exit();
        }
    }

    public function __destruct() {
        $this->db->close();
    }

    private function createTable() {
        $sql = "CREATE TABLE IF NOT EXISTS action_figure (
            id INT(11) AUTO_INCREMENT PRIMARY KEY,
            nama VARCHAR(100) NOT NULL,
            merek VARCHAR(100) NOT NULL,
            harga DECIMAL(10,2) NOT NULL,
            stok INT(11) NOT NULL,
            status VARCHAR(20) NOT NULL
        )";
        $this->db->query($sql);
    }

    public function getAll() {
        $sql = "SELECT * FROM action_figure";
        $result = $this->db->query($sql);
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    public function getById($id) {
        $sql = "SELECT * FROM action_figure WHERE id = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->bind_param("i", $id);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }

    public function insertActionFigure($nama, $merek, $harga, $stok, $status) {
        $sql = "INSERT INTO action_figure (nama, merek, harga, stok, status) VALUES (?, ?, ?, ?, ?)";
        $stmt = $this->db->prepare($sql);
        $stmt->bind_param("ssdis", $nama, $merek, $harga, $stok, $status);
        return $stmt->execute();
    }

    public function updateActionFigure($id, $nama, $merek, $harga, $stok, $status) {
        $sql = "UPDATE action_figure SET nama=?, merek=?, harga=?, stok=?, status=? WHERE id=?";
        $stmt = $this->db->prepare($sql);
        $stmt->bind_param("ssdisi", $nama, $merek, $harga, $stok, $status, $id);
        return $stmt->execute();
    }

    public function deleteActionFigure($id) {
        $sql = "DELETE FROM action_figure WHERE id = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->bind_param("i", $id);
        return $stmt->execute();
    }
}
?>