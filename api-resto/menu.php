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
        // Read semua menu dengan info kategori dan update stok terakhir
        $query = "SELECT 
                    menu.*, 
                    kategori.nama_kategori,
                    (SELECT tgl_update FROM update_stokharian 
                     WHERE id_menu = menu.id_menu 
                     ORDER BY tgl_update DESC LIMIT 1) as last_update,
                    (SELECT jml_porsi FROM update_stokharian 
                     WHERE id_menu = menu.id_menu 
                     ORDER BY tgl_update DESC LIMIT 1) as last_porsi
                  FROM menu 
                  LEFT JOIN kategori ON menu.id_kategori = kategori.id_kategori
                  ORDER BY menu.id_menu DESC";
        $result = mysqli_query($conn, $query);
        $menus = [];
        while ($row = mysqli_fetch_assoc($result)) {
            $menus[] = $row;
        }
        echo json_encode(["status" => "success", "data" => $menus]);
        break;

    case 'POST':
        // Create menu baru
        $nama = $data['nama_menu'];
        $harga = $data['harga'];
        $id_kategori = $data['id_kategori'];
        $status = $data['status'];
        $stok = $data['stok'];
        $foto = $data['foto'] ?? '';
        $deskripsi = $data['deskripsi'] ?? '';

        $query = "INSERT INTO menu (nama_menu, harga, id_kategori, status, stok, foto, deskripsi) 
                  VALUES ('$nama', '$harga', '$id_kategori', '$status', '$stok', '$foto', '$deskripsi')";
        
        if (mysqli_query($conn, $query)) {
            $id_menu = mysqli_insert_id($conn);
            
            // Auto insert ke update_stokharian
            $tgl_sekarang = date('Y-m-d');
            $query_update = "INSERT INTO update_stokharian (id_menu, jml_porsi, tgl_update) 
                            VALUES ('$id_menu', '$stok', '$tgl_sekarang')";
            mysqli_query($conn, $query_update);
            
            echo json_encode(["status" => "success", "message" => "Menu berhasil ditambahkan"]);
        } else {
            echo json_encode(["status" => "error", "message" => "Gagal menambahkan menu"]);
        }
        break;

    case 'PUT':
        // Update menu
        $id = $data['id_menu'];
        $nama = $data['nama_menu'];
        $harga = $data['harga'];
        $id_kategori = $data['id_kategori'];
        $status = $data['status'];
        $stok = $data['stok'];
        $foto = $data['foto'] ?? '';
        $deskripsi = $data['deskripsi'] ?? '';

        $query = "UPDATE menu SET 
                    nama_menu='$nama', 
                    harga='$harga', 
                    id_kategori='$id_kategori', 
                    status='$status', 
                    stok='$stok', 
                    foto='$foto', 
                    deskripsi='$deskripsi' 
                  WHERE id_menu='$id'";
        
        if (mysqli_query($conn, $query)) {
            echo json_encode(["status" => "success", "message" => "Menu berhasil diupdate"]);
        } else {
            echo json_encode(["status" => "error", "message" => "Gagal update menu"]);
        }
        break;

    case 'DELETE':
        // Delete menu
        $id = $data['id_menu'];
        
        // Hapus update stok terkait dulu
        mysqli_query($conn, "DELETE FROM update_stokharian WHERE id_menu='$id'");
        
        // Kemudian hapus menu
        $query = "DELETE FROM menu WHERE id_menu='$id'";
        if (mysqli_query($conn, $query)) {
            echo json_encode(["status" => "success", "message" => "Menu berhasil dihapus"]);
        } else {
            echo json_encode(["status" => "error", "message" => "Gagal menghapus menu"]);
        }
        break;
}

mysqli_close($conn);
?>