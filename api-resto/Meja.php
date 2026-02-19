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
        // Kolom bernama "no.meja" (pakai titik), harus di-backtick
        $query = "SELECT * FROM meja ORDER BY `no.meja` ASC";
        $result = mysqli_query($conn, $query);
        if (!$result) {
            echo json_encode(["status" => "error", "message" => "Query error: " . mysqli_error($conn)]);
            break;
        }
        $meja = [];
        while ($row = mysqli_fetch_assoc($result)) {
            $meja[] = $row;
        }
        echo json_encode(["status" => "success", "data" => $meja]);
        break;

    case 'POST':
        $no_meja = $data['no_meja'];
        $status = $data['status'] ?? 'Kosong';
        $kapasitas = $data['kapasitas'];
        
        $query = "INSERT INTO meja (`no.meja`, status, kapasitas) 
                  VALUES ('$no_meja', '$status', '$kapasitas')";
        
        if (mysqli_query($conn, $query)) {
            echo json_encode(["status" => "success", "message" => "Meja berhasil ditambahkan"]);
        } else {
            echo json_encode(["status" => "error", "message" => mysqli_error($conn)]);
        }
        break;

    case 'PUT':
        $id = $data['id_meja'];
        $no_meja = $data['no_meja'];
        $status = $data['status'];
        $kapasitas = $data['kapasitas'];
        
        $query = "UPDATE meja SET 
                    `no.meja`='$no_meja', 
                    status='$status', 
                    kapasitas='$kapasitas' 
                  WHERE id_meja='$id'";
        
        if (mysqli_query($conn, $query)) {
            echo json_encode(["status" => "success", "message" => "Meja berhasil diupdate"]);
        } else {
            echo json_encode(["status" => "error", "message" => mysqli_error($conn)]);
        }
        break;

    case 'DELETE':
        $id = $data['id_meja'];
        
        $query = "DELETE FROM meja WHERE id_meja='$id'";
        if (mysqli_query($conn, $query)) {
            echo json_encode(["status" => "success", "message" => "Meja berhasil dihapus"]);
        } else {
            echo json_encode(["status" => "error", "message" => mysqli_error($conn)]);
        }
        break;
}

mysqli_close($conn);
?>