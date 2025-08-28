<?php
error_reporting(0);
ini_set('display_errors', 0);
class Database {
    private $host = 'localhost';
    private $db_name = 'cloudinary_products';
    private $username = 'root'; // Change this
    private $password = ''; // Change this
    private $conn;

    public function getConnection() {
        $this->conn = null;
        try {
            $this->conn = new PDO(
                "mysql:host=" . $this->host . ";dbname=" . $this->db_name,
                $this->username,
                $this->password
            );
            $this->conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        } catch(PDOException $exception) {
            echo "Connection error: " . $exception->getMessage();
        }
        return $this->conn;
    }
}
?>