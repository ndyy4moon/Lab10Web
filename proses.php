<?php
function e($data)
{
    return htmlspecialchars((string)$data, ENT_QUOTES, "UTF-8");
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    echo "<h2>Hasil Data Form Mahasiswa</h2>";

    echo "Nama Lengkap: " . e($_POST["nama"] ?? "") . "<br>";
    echo "Email: " . e($_POST["email"] ?? "") . "<br>";
    echo "Tanggal Lahir: " . e($_POST["tanggal_lahir"] ?? "") . "<br>";
    echo "Jenis Kelamin: " . e($_POST["jenis_kelamin"] ?? "") . "<br>";
    echo "Agama: " . e($_POST["agama"] ?? "") . "<br>";

    echo "Hobi: ";

    $hobi = $_POST["hobi"] ?? [];

    if (is_array($hobi)) {
        echo e(implode(", ", $hobi));
    }

    echo "<br>";
    echo "Alamat: " . nl2br(e($_POST["alamat"] ?? ""));
} else {
    echo "Tidak ada data yang dikirim.";
}
?>
