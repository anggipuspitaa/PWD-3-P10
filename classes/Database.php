<?php
class Database
{
    private $host = "localhost";
    private $user = "root";
    private $pass = "";
    private $db   = "db_hewan";
    public $conn;

    public function __construct()
    {
        $this->conn = new mysqli($this->host, $this->user, $this->pass, $this->db);
        if ($this->conn->connect_error) {
            die("Koneksi gagal: " . $this->conn->connect_error);
        }
    }

    public function tampilData($table)
    {
        $hasil = $this->conn->query("SELECT * FROM $table ORDER BY id DESC");
        $rows = [];
        while ($row = $hasil->fetch_assoc()) {
            $rows[] = $row;
        }
        return $rows;
    }

    public function ambilData($table, $where)
    {
        $kolom  = array_keys($where);
        $kondisi = implode(" AND ", array_map(fn($k) => "$k = ?", $kolom));
        $stmt = $this->conn->prepare("SELECT * FROM $table WHERE $kondisi LIMIT 1");
        $this->bind($stmt, array_values($where));
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }

    public function tambahData($table, $data)
    {
        $kolom = implode(",", array_keys($data));
        $tanda = implode(",", array_fill(0, count($data), "?"));
        $stmt  = $this->conn->prepare("INSERT INTO $table ($kolom) VALUES ($tanda)");
        $this->bind($stmt, array_values($data));
        return $stmt->execute();
    }

    public function ubahData($table, $data, $where)
    {
        $set     = implode(",", array_map(fn($k) => "$k = ?", array_keys($data)));
        $kondisi = implode(" AND ", array_map(fn($k) => "$k = ?", array_keys($where)));
        $stmt = $this->conn->prepare("UPDATE $table SET $set WHERE $kondisi");
        $this->bind($stmt, array_merge(array_values($data), array_values($where)));
        return $stmt->execute();
    }

    public function hapusData($table, $where)
    {
        $kondisi = implode(" AND ", array_map(fn($k) => "$k = ?", array_keys($where)));
        $stmt = $this->conn->prepare("DELETE FROM $table WHERE $kondisi");
        $this->bind($stmt, array_values($where));
        return $stmt->execute();
    }

    private function bind($stmt, $values)
    {
        $stmt->bind_param(str_repeat("s", count($values)), ...$values);
    }
}
