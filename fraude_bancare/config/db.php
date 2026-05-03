<?php
// config/db.php – Conexiuni la cele 3 baze de date

class DBConfig {
    // BD 1 – Operationala
    const BDO_HOST   = "localhost";
    const BDO_USER   = "root";
    const BDO_PASS   = "";
    const BDO_NAME   = "fraude_bancare";

    // BD 2 – Analitica DWH
    const DWH_HOST   = "localhost";
    const DWH_USER   = "root";
    const DWH_PASS   = "";
    const DWH_NAME   = "fraude_analitic";

    // BD 3 – Utilizatori
    const AUTH_HOST  = "localhost";
    const AUTH_USER  = "root";
    const AUTH_PASS  = "";
    const AUTH_NAME  = "fraude_utilizatori";
}

class Database {
    private $conn;

    public function __construct($host, $user, $pass, $dbname) {
        $this->conn = new mysqli($host, $user, $pass, $dbname);
        if ($this->conn->connect_error)
            die("Conexiune esuata: " . $this->conn->connect_error);
        $this->conn->set_charset("utf8mb4");
    }

    public function query($sql) {
        $r = $this->conn->query($sql);
        if (!$r) die("Eroare SQL: " . $this->conn->error);
        return $r->fetch_all(MYSQLI_ASSOC);
    }

    public function execute($sql) {
        if (!$this->conn->query($sql))
            die("Eroare SQL: " . $this->conn->error);
        return $this->conn->affected_rows;
    }

    public function escape($val) {
        return $this->conn->real_escape_string($val);
    }

    public function lastId() { return $this->conn->insert_id; }
    public function __destruct() { $this->conn->close(); }
}

// Functii globale de conexiune
function getBDO()  { return new Database(DBConfig::BDO_HOST,  DBConfig::BDO_USER,  DBConfig::BDO_PASS,  DBConfig::BDO_NAME);  }
function getDWH()  { return new Database(DBConfig::DWH_HOST,  DBConfig::DWH_USER,  DBConfig::DWH_PASS,  DBConfig::DWH_NAME);  }
function getAUTH() { return new Database(DBConfig::AUTH_HOST, DBConfig::AUTH_USER, DBConfig::AUTH_PASS, DBConfig::AUTH_NAME); }
?>
