<?php
// db_connection.php – Clasa de conexiune MySQL (POO PHP)
// Plasati in: C:\xampp\htdocs\fraude_bancare\

class Database {
    private $host     = "localhost";
    private $user     = "root";
    private $password = "";
    private $dbname   = "fraude_bancare";
    private $conn;

    // Constructor – se apeleaza automat la new Database()
    public function __construct() {
        $this->connect();
    }

    // Metoda privata de conectare
    private function connect() {
        $this->conn = new mysqli(
            $this->host,
            $this->user,
            $this->password,
            $this->dbname
        );
        if ($this->conn->connect_error) {
            die("Conexiune esuata: " . $this->conn->connect_error);
        }
        $this->conn->set_charset("utf8mb4");
    }

    // Metoda publica pentru executare interogari SELECT
    public function query($sql) {
        $result = $this->conn->query($sql);
        if (!$result) {
            die("Eroare SQL: " . $this->conn->error);
        }
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    // Metoda publica pentru INSERT/UPDATE/DELETE
    public function execute($sql) {
        if (!$this->conn->query($sql)) {
            die("Eroare SQL: " . $this->conn->error);
        }
        return $this->conn->affected_rows;
    }

    // Destructor – inchide conexiunea automat
    public function __destruct() {
        if ($this->conn) {
            $this->conn->close();
        }
    }
}
?>
