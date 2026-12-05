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
        echo "Program Studi: " . htmlspecialchars($this->programStudi) . "<br>";
    }

    public function ubahProgramStudi($programStudiBaru)
    {
        $this->programStudi = $programStudiBaru;
    }
}

// Membuat tiga object mahasiswa
$mahasiswa1 = new Mahasiswa("312510191", "Nadya Nisaqilah Putri Budiman", "Teknik Informatika");
$mahasiswa2 = new Mahasiswa("312510192", "Andi Saputra", "Sistem Informasi");
$mahasiswa3 = new Mahasiswa("312510193", "Siti Amelia", "Manajemen Informatika");

echo "<h2>Data Mahasiswa 1</h2>";
$mahasiswa1->tampilkanData();

echo "<h2>Data Mahasiswa 2</h2>";
$mahasiswa2->tampilkanData();

echo "<h2>Data Mahasiswa 3</h2>";
$mahasiswa3->tampilkanData();

// Mengubah program studi mahasiswa pertama
$mahasiswa1->ubahProgramStudi("Sistem Informasi");

echo "<h2>Data Mahasiswa 1 Setelah Perubahan</h2>";
$mahasiswa1->tampilkanData();

echo "<h2>Data Mahasiswa 2 Tetap</h2>";
$mahasiswa2->tampilkanData();
?>
