<?php

class Database
{
    private $conn;

    public function __construct()
    {
        require __DIR__ . '/../config.php';

        $this->conn = new mysqli(
            $config["host"],
            $config["username"],
            $config["password"],
            $config["db_name"]
        );

        if ($this->conn->connect_error) {
            throw new RuntimeException("Koneksi database gagal.");
        }

        $this->conn->set_charset("utf8mb4");
    }

    public function getAllBarang()
    {
        $result = $this->conn->query(
            "SELECT * FROM data_barang ORDER BY id_barang DESC"
        );

        return $result->fetch_all(MYSQLI_ASSOC);
    }

    public function getBarangById($id)
    {
        $stmt = $this->conn->prepare(
            "SELECT * FROM data_barang WHERE id_barang = ?"
        );

        $stmt->bind_param("i", $id);
        $stmt->execute();

        return $stmt->get_result()->fetch_assoc();
    }

    public function insertBarang($data)
    {
        $stmt = $this->conn->prepare(
            "INSERT INTO data_barang
            (gambar, nama, kategori, harga_jual, harga_beli, stok)
            VALUES (?, ?, ?, ?, ?, ?)"
        );

        $stmt->bind_param(
            "sssddi",
            $data["gambar"],
            $data["nama"],
            $data["kategori"],
            $data["harga_jual"],
            $data["harga_beli"],
            $data["stok"]
        );

        return $stmt->execute();
    }

    public function updateBarang($id, $data)
    {
        $stmt = $this->conn->prepare(
            "UPDATE data_barang
            SET gambar = ?, nama = ?, kategori = ?,
                harga_jual = ?, harga_beli = ?, stok = ?
            WHERE id_barang = ?"
        );

        $stmt->bind_param(
            "sssddii",
            $data["gambar"],
            $data["nama"],
            $data["kategori"],
            $data["harga_jual"],
            $data["harga_beli"],
            $data["stok"],
            $id
        );

        return $stmt->execute();
    }

    public function deleteBarang($id)
    {
        $stmt = $this->conn->prepare(
            "DELETE FROM data_barang WHERE id_barang = ?"
        );

        $stmt->bind_param("i", $id);

        return $stmt->execute();
    }

    // Method Praktikum 11
    public function findUserByEmail($email)
    {
        $stmt = $this->conn->prepare(
            "SELECT id, nama, email, password_hash, role
             FROM users WHERE email = ? LIMIT 1"
        );

        $stmt->bind_param("s", $email);
        $stmt->execute();

        $result = $stmt->get_result();

        return $result->fetch_assoc() ?: null;
    }

    public function registerUser($nama, $email, $passwordHash)
    {
        $role = "user";

        $stmt = $this->conn->prepare(
            "INSERT INTO users (nama, email, password_hash, role)
             VALUES (?, ?, ?, ?)"
        );

        $stmt->bind_param(
            "ssss",
            $nama,
            $email,
            $passwordHash,
            $role
        );

        return $stmt->execute();
    }
    // Method Praktikum 13: Menghitung jumlah barang berdasarkan pencarian
public function countBarang($keyword = '')
{
    $keyword = "%{$keyword}%";

    $stmt = $this->conn->prepare(
        "SELECT COUNT(*) AS total
         FROM data_barang
         WHERE nama LIKE ? OR kategori LIKE ?"
    );

    $stmt->bind_param("ss", $keyword, $keyword);
    $stmt->execute();

    $result = $stmt->get_result()->fetch_assoc();

    return (int) $result['total'];
}

// Method Praktikum 13: Mengambil barang dengan pagination
public function getBarangPagination($keyword, $limit, $offset)
{
    $keyword = "%{$keyword}%";

    $stmt = $this->conn->prepare(
        "SELECT * FROM data_barang
         WHERE nama LIKE ? OR kategori LIKE ?
         ORDER BY id_barang DESC
         LIMIT ? OFFSET ?"
    );

    $stmt->bind_param(
        "ssii",
        $keyword,
        $keyword,
        $limit,
        $offset
    );

    $stmt->execute();

    return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
}

    public function close()
    {
        $this->conn->close();
    }
}

?>
