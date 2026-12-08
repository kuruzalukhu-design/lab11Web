
<?php

class Mahasiswa
{
    private $nim;
    private $nama;
    private $programStudi;

    public function __construct($nim, $nama, $programStudi)
    {
        $this->nim = $nim;
        $this->nama = $nama;
        $this->programStudi = $programStudi;
    }

    public function tampilkanData()
    {
        echo "NIM: " . htmlspecialchars($this->nim) . "<br>";
        echo "Nama: " . htmlspecialchars($this->nama) . "<br>";
        echo "Program Studi: " . htmlspecialchars($this->programStudi) . "<br><br>";
    }

    public function ubahProgramStudi($programStudiBaru)
    {
        $this->programStudi = $programStudiBaru;
    }
}

$mahasiswa1 = new Mahasiswa("312510219", "Thema", "Teknik Informatika");
$mahasiswa2 = new Mahasiswa("312510220", "Andi", "Sistem Informasi");
$mahasiswa3 = new Mahasiswa("312510221", "Budi", "Manajemen");

echo "<h2>Data Mahasiswa</h2>";

$mahasiswa1->tampilkanData();
$mahasiswa2->tampilkanData();
$mahasiswa3->tampilkanData();

echo "<h2>Setelah Program Studi Diubah</h2>";

$mahasiswa1->ubahProgramStudi("Sistem Informasi");
$mahasiswa1->tampilkanData();

?>
