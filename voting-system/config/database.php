<?php
// config/database.php
date_default_timezone_set('Asia/Karachi');

class Database {
    private $host = "localhost";
    private $db_name = "voting_db";
    private $username = "root"; // Default XAMPP username
    private $password = "";     // Default XAMPP password (empty)
    public $conn;

    public function getConnection() {
        $this->conn = null;

        try {
            $this->conn = new PDO(
                "mysql:host=" . $this->host . ";dbname=" . $this->db_name, 
                $this->username, 
                $this->password
            );
            
            // Set PDO Error Mode to Exception (Crucial for debugging)
            $this->conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            
            // Set Default Fetch Mode to Associative Array
            $this->conn->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
            
        } catch(PDOException $exception) {
            echo "Connection Error: " . $exception->getMessage();
        }

        return $this->conn;
    }
}
?>