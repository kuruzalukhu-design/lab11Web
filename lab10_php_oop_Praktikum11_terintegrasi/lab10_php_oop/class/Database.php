<?php

class Database {
    private $host = "localhost";
    private $username = "root";
    private $password = "";
    private $database = "latihan_oop";

    public $conn;

    public function __construct() {
        try {
            $this->conn = new PDO(
                "mysql:host=$this->host;dbname=$this->database",
                $this->username,
                $this->password
            );

            $this->conn->setAttribute(
                PDO::ATTR_ERRMODE,
                PDO::ERRMODE_EXCEPTION
            );

            echo "Koneksi database berhasil!";

        } catch (PDOException $e) {
            die("Koneksi gagal: " . $e->getMessage());
        }
    }
    // Mengambil semua data pengguna
public function getAllUsers() {
    $sql = "SELECT * FROM users";
    $stmt = $this->conn->prepare($sql);
    $stmt->execute();

    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

// Menambahkan data pengguna
public function insertUser($nama, $email) {
    $sql = "INSERT INTO users (nama, email) VALUES (:nama, :email)";

    $stmt = $this->conn->prepare($sql);

    return $stmt->execute([
        ':nama' => $nama,
        ':email' => $email
    ]);
}

// Menghapus data pengguna
public function deleteUser($id) {
    $sql = "DELETE FROM users WHERE id = :id";

    $stmt = $this->conn->prepare($sql);

    return $stmt->execute([
        ':id' => $id
    ]);
}
}
?>