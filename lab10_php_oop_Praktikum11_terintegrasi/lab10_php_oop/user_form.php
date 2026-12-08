<?php
require_once 'class/Form.php';
require_once 'class/Database.php';

$db = new Database();

$form = new Form("user_form.php", "POST");

$form->addField("nama", "Nama Lengkap");
$form->addField("email", "Alamat Email", "email");

echo "<h2>Form Tambah Pengguna</h2>";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nama = $_POST["nama"] ?? "";
    $email = $_POST["email"] ?? "";

    if (!empty($nama) && !empty($email)) {
        $db->insertUser($nama, $email);
        echo "<p>Data pengguna berhasil ditambahkan!</p>";
    } else {
        echo "<p>Nama dan email wajib diisi.</p>";
    }
}

$form->displayForm();
?>