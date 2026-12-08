<?php
require_once 'class/Database.php';

$db = new Database();

// Menambahkan data pengguna
$db->insertUser("Thema", "thema@gmail.com");
$db->insertUser("Andi", "andi@gmail.com");

// Mengambil semua data pengguna
$users = $db->getAllUsers();

echo "<h2>Daftar Pengguna</h2>";

foreach ($users as $user) {
    echo "ID: " . $user['id'] . "<br>";
    echo "Nama: " . htmlspecialchars($user['nama']) . "<br>";
    echo "Email: " . htmlspecialchars($user['email']) . "<br><br>";

echo "<hr>";

echo "<h2>Menghapus Data</h2>";

$db->deleteUser(1);

echo "Data dengan ID 1 berhasil dihapus.";

echo "<hr>";

echo "<h2>Data Setelah Dihapus</h2>";

$users = $db->getAllUsers();

foreach ($users as $user) {
    echo "ID: " . $user['id'] . "<br>";
    echo "Nama: " . htmlspecialchars($user['nama']) . "<br>";
    echo "Email: " . htmlspecialchars($user['email']) . "<br><br>";
}
}
?>