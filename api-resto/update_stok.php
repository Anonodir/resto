<?php
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Headers: Content-Type");
header("Access-Control-Allow-Methods: GET, POST");
header("Content-Type: application/json");

$conn = mysqli_connect("localhost", "root", "", "db_resto");

if (!$conn) {
    die(json_encode(["status" => "error", "message" => "Koneksi database gagal"]));
}

$method = $_SERVER['REQUEST_METHOD'];
$data = json_decode(file_get_contents("php://input"), true);

switch ($method) {
    case 'GET':
        // Get history update stok untuk menu tertentu atau semua
        if (isset($_GET['id_menu'])) {
            $id_menu = $_GET['id_menu'];
            $query = "SELECT 
                        us.*, 
                        menu.nama_menu 
                      FROM update_stokharian us
                      JOIN menu ON us.id_menu = menu.id_menu
                      WHERE us.id_menu = '$id_menu'
                      ORDER BY us.tgl_update DESC";
        } else {
            $query = "SELECT 
                        us.*, 
                        menu.nama_menu 
                      FROM update_stokharian us
                      JOIN menu ON us.id_menu = menu.id_menu
                      ORDER BY us.tgl_update DESC
                      LIMIT 100";
        }
        
        $result = mysqli_query($conn, $query);
        $updates = [];
        while ($row = mysqli_fetch_assoc($result)) {
            $updates[] = $row;
        }
        echo json_encode(["status" => "success", "data" => $updates]);
        break;

    case 'POST':
        // Update stok harian
        $id_menu = $data['id_menu'];
        $jml_porsi = $data['jml_porsi'];
        $tgl_update = date('Y-m-d');

        // Insert ke tabel update_stokharian (History)
        $query_update = "INSERT INTO update_stokharian (id_menu, jml_porsi, tgl_update) 
                         VALUES ('$id_menu', '$jml_porsi', '$tgl_update')";
        
        if (mysqli_query($conn, $query_update)) {
            // LOGIKA BARU: Cek jika porsi 0, set status 'Habis'. Jika > 0, set 'Ada'
            $status_sql = "";
            if ($jml_porsi == 0) {
                $status_sql = ", status = 'Habis'";
            } else {
                $status_sql = ", status = 'Ada'";
            }

            // Update stok DAN status di tabel menu
            $query_menu = "UPDATE menu SET stok = '$jml_porsi' $status_sql WHERE id_menu = '$id_menu'";
            
            mysqli_query($conn, $query_menu);
            
            echo json_encode([
                "status" => "success", 
                "message" => "Stok berhasil diupdate. Status disesuaikan."
            ]);
        } else {
            echo json_encode([
                "status" => "error", 
                "message" => "Gagal update stok"
            ]);
        }
        break;
}

mysqli_close($conn);
?>