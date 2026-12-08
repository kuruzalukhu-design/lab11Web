<?php
require_once 'class/Form.php';

$form = new Form("form_test.php", "POST");

$form->addField("nama", "Nama Lengkap");
$form->addField("email", "Alamat Email", "email");

$form->addTextarea("alamat", "Alamat Lengkap");

$form->addSelect("jurusan", "Program Studi", [
    "Teknik Informatika",
    "Sistem Informasi",
    "Manajemen"
]);

$form->addRadio("gender", "Jenis Kelamin", [
    "Laki-laki",
    "Perempuan"
]);

$form->addCheckbox("hobi", "Hobi", [
    "Membaca",
    "Olahraga",
    "Gaming"
]);

echo "<h2>Formulir Pendaftaran</h2>";

$form->displayForm();
?>