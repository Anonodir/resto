<?php
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Headers: Content-Type");
header("Access-Control-Allow-Methods: GET, POST, PUT, DELETE");
header("Content-Type: application/json");

$conn = mysqli_connect("localhost", "root", "", "db_resto");

if (!$conn) {
    die(json_encode(["status" => "error", "message" => "Koneksi database gagal"]));
}

$method = $_SERVER['REQUEST_METHOD'];
$data = json_decode(file_get_contents("php://input"), true);

switch ($method) {
    case 'GET':
        $query = "SELECT * FROM kategori ORDER BY id_kategori DESC";
        $result = mysqli_query($conn, $query);
        $kategori = [];
        while ($row = mysqli_fetch_assoc($result)) {
            $kategori[] = $row;
        }
        echo json_encode(["status" => "success", "data" => $kategori]);
        break;

    case 'POST':
        // Tambah Kategori
        $nama_kategori = $data['nama_kategori'];
        $query = "INSERT INTO kategori (nama_kategori) VALUES ('$nama_kategori')";
        
        if (mysqli_query($conn, $query)) {
            echo json_encode(["status" => "success", "message" => "Kategori berhasil ditambahkan"]);
        } else {
            echo json_encode(["status" => "error", "message" => "Gagal menambah kategori"]);
        }
        break;

    case 'PUT':
        // Edit Kategori
        $id_kategori = $data['id_kategori'];
        $nama_kategori = $data['nama_kategori'];
        
        $query = "UPDATE kategori SET nama_kategori = '$nama_kategori' WHERE id_kategori = '$id_kategori'";
        
        if (mysqli_query($conn, $query)) {
            echo json_encode(["status" => "success", "message" => "Kategori berhasil diupdate"]);
        } else {
            echo json_encode(["status" => "error", "message" => "Gagal update kategori"]);
        }
        break;

    case 'DELETE':
        // Hapus Kategori
        $id_kategori = $data['id_kategori'];
        
        // Cek apakah kategori sedang dipakai di tabel menu
        $cek_menu = mysqli_query($conn, "SELECT id_menu FROM menu WHERE id_kategori = '$id_kategori'");
        
        if (mysqli_num_rows($cek_menu) > 0) {
            echo json_encode(["status" => "error", "message" => "Kategori tidak bisa dihapus karena sedang digunakan oleh Menu"]);
        } else {
            $query = "DELETE FROM kategori WHERE id_kategori = '$id_kategori'";
            if (mysqli_query($conn, $query)) {
                echo json_encode(["status" => "success", "message" => "Kategori berhasil dihapus"]);
            } else {
                echo json_encode(["status" => "error", "message" => "Gagal menghapus kategori"]);
            }
        }
        break;
}

mysqli_close($conn);
?>